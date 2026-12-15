## 8. Referencia técnica: mcp-tool-control

**Fuente primaria:** copia de la página GitLab/README aportada por el usuario, recuperada en `Pasted text(8).txt`. El proyecto indica creación el 15 de agosto de 2026, ID 85444574, commit mostrado `d3d33662`, 42 commits, una rama y cero tags en el snapshot. Las expresiones «1 month ago» son relativas a la captura, probablemente octubre de 2026 por contexto; no representan estado actual ni fecha exacta de commit.

### 8.1. Qué es y qué no es

Implementación TypeScript de referencia para ejecución controlada de herramientas MCP con políticas, aprobación, contención de filesystem, errores seguros y auditoría de efectos privilegiados. Separa la capacidad model-facing de la autoridad de aprobación, que debe permanecer en un host confiable. El modelo puede proponer operaciones e identificar un plan; no puede aprobarlo por disponer de su ID.

No es un sandbox del sistema operativo, no proporciona un servicio remoto listo para producción, y no ofrece atomicidad transaccional multiarchivo. No es un gateway general para controlar todos los MCP ni un orquestador. Las herramientas incluidas operan sobre contenidos UTF-8 de archivos completos, no ejecutan comandos ni llaman APIs externas.

### 8.2. Herramientas documentadas

| Herramienta | Acceso | Comportamiento |
|---|---|---|
| `inspect-text` | read | Devuelve metadata estructural acotada, sin reproducir el texto enviado. |
| `plan-changes` | plan | Valida paths contenidos, captura estado de archivos y almacena un plan de escritura inmutable con vencimiento. |
| `apply-changes` | write | Ejecuta únicamente el plan pendiente exacto aprobado por la capacidad confiable del host. |

### 8.3. Flujo de ejecución

```text
Aplicación/modelo -> plan-changes
                    |
Servidor: valida, captura estado y almacena plan con vencimiento
                    |
Host confiable: muestra el plan exacto y aprueba/deniega
                    |
Aplicación/modelo -> apply-changes(plan_id)
                    |
Servidor: verifica plan, aprobación, estado y contención
                    |
Consume aprobación una vez, prepara y revalida archivos, aplica cambios
```

El `plan_id` es identificador determinístico de búsqueda, no un token de autoridad. La aprobación se vincula a la instancia inmutable almacenada, no solo al identificador; recrear un plan vencido con el mismo ID no transfiere una aprobación anterior.

### 8.4. Controles y configuración descritos por el README

- Node.js 20+, npm, TypeScript; `npm ci`, `npm run check` para typecheck, tests y build.
- Planes pendientes en memoria, expiración por defecto de diez minutos, máximo 100 planes y 16 MiB de payload retenido. Presupuesto de bytes no equivale a memoria total del proceso. Al superar límites se rechaza con `PLAN_STORE_FULL`; no se expulsan planes activos.
- Controlador de aprobación confiable separado del MCP; composición con `createMcpToolControl()` que devuelve `server` y `approvalController`.
- Root permitido definido por configuración confiable, no por argumentos de herramientas.
- Controles de paths absolutos, traversal, symlinks, junctions, duplicados y targets solapados; comparación case-insensitive conservadora en todas las plataformas, preservando escritura original del path.
- Hashes del estado esperado y rechazo de cambios stale; consumo único de aprobación y protección contra replay concurrente.
- Staging de temporales exclusivo, flush y revalidación antes de cada reemplazo mediante rename.
- Errores estructurados sin mensajes internos ni paths o contenido sensibles; eventos de auditoría estructurales con entrega best-effort.
- El audit sink puede fallar sin cambiar el resultado de la herramienta; no se espera ni reintenta la entrega. Por ello no equivale a una garantía de auditoría durable.
- `stdio` reserva stdout para protocolo; auditoría por stderr. El servidor standalone no permite a un caller MCP aprobar escrituras, aunque pueda inspeccionar y planificar.
- CI GitLab descrita: instalación limpia, typecheck, tests, build, auditoría de dependencias de alta severidad y detección de secretos.

### 8.5. Integración con host confiable (ejemplo documental)

```typescript
import { createMcpToolControl } from "mcp-tool-control";

const { server, approvalController } = createMcpToolControl({
  allowedRoot: "/absolute/path/to/workspace",
  maxPendingPlans: 100,
  maxPendingPlanBytes: 16 * 1024 * 1024,
  audit: (event) => auditStore.write(event),
  onInternalError: (error) => protectedErrorSink.write(error),
});

await server.connect(modelFacingTransport);
trustedReviewUi.onApprove((planId) => approvalController.approve(planId));
trustedReviewUi.onDeny((planId) => approvalController.deny(planId));
```

El ejemplo reproduce la arquitectura descrita, no afirma que el paquete esté publicado en npm ni que se haya ejecutado aquí. El host debe autenticar a quienes aprueban, proteger el controlador y no registrarlo como una herramienta MCP ni exponerlo por endpoints sin autenticación.

### 8.6. Límites y deuda explícita del snapshot

- Multiarchivo no atómico: una falla posterior puede dejar cambios anteriores aplicados.
- Planes, decisiones y consumo son en memoria y desaparecen en reinicio.
- Contención de paths y revalidación no constituyen un sandbox contra un actor local hostil que pueda competir en el filesystem.
- Comparación case-insensitive conservadora no modela todas las equivalencias Unicode del filesystem.
- Host responsable de autenticar y proteger aprobación y errores internos.
- Exposición remota exige autenticación, autorización, rate limiting y controles de despliegue adicionales.
- Los checks y tests se describen en README; no se ejecutaron durante esta reconstrucción.
- Revisión de licencia, metadata pública, verificación clean-clone y primer tag intencional todavía eran tareas de release según el snapshot.

### 8.7. Cómo usar el repositorio en contenido comercial

Primero explicar MCP con un ejemplo accesible; después mostrar la diferencia entre una llamada posible y un efecto autorizado; finalmente presentar el repositorio como una referencia técnica concreta y sus límites. El valor comercial no es afirmar que el repo resuelve toda la seguridad empresarial, sino demostrar que LRS piensa en límites de confianza y puede evaluar integraciones riesgosas. CTA para equipos que necesitan revisión, diseño o implementación.

Para orquestación, presentar una arquitectura aparte: cliente MCP, workflows explícitos, coordinación de resultados y estado, autorización por herramienta, reintentos idempotentes cuando sea posible y observabilidad. Distinguir coordinación de seguridad; una capa adicional no reemplaza controles en cada frontera. Esto es un enfoque editorial/arquitectónico propuesto, no funcionalidad documentada del repo.
