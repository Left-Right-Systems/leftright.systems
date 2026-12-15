## 7. Backlog consolidado de noviembre (12 publicaciones)

Los cuatro temas asignados a Dani por el usuario son #07, #10, #11 y #12. Los demás responsables están por definir. En el archivo final todas las ideas figuran pendientes, incluso donde existen borradores previos. «Pendiente» no significa que nunca se escribió texto, sino que no hay aprobación editorial ni publicación confirmada.

### 01. Por qué empezamos LeftRight Systems

**Tipo:** Presentación / cultura. **Responsable:** por definir. **Formato:** LinkedIn.

**Descripción:** origen del equipo, experiencia en software, arquitectura e integración; partir de sistemas y procesos reales, no poner IA porque sí. Incluir ejemplos reales del deck y misión.

**Esqueleto:** experiencia del grupo; motivo compartido; ejemplos verificables; qué hacemos distinto; diagnóstico e implementación; misión; invitación a seguir los contenidos.

**Pendiente:** deck, experiencias autorizadas y relato de origen real. No convertir ejemplos de propuestas SOH en resultados.

### 02. ¿Se puede reducir el abandono de usuarios con IA sin enviar más notificaciones?

**Tipo:** Aplicación / UX. **Responsable:** por definir. **Formato:** Blog + LinkedIn.

**Descripción:** atención y foco del usuario, no solo volumen de recordatorios. Identificar fricción y ofrecer ayuda contextual dentro del proceso.

**Esqueleto:** atención y pérdida de foco; causas de abandono; costos de interrupciones; guía contextual; estado del formulario y validaciones; save/resume y mejoras UX como alternativas; experimento con igual cantidad de notificaciones; medición de finalización, abandono, latencia, efectos negativos y soporte.

**Decisión técnica:** evitar un asistente genérico sin contexto. Reglas y UX convencional cuando alcanzan; IA para explicar o adaptar ayuda cuando aporta algo. No inferir automáticamente intención o causa de abandono de señales parciales. No exponer datos sensibles sin necesidad.

**CTA candidato:** revisar un proceso de alta fricción o una integración existente; diseñar un experimento medible.

**Estado actual:** el concepto se publicó en español con otro título:
[`Se puede reducir el abandono de usuarios con IA sin enviar más notificaciones?`](./published/01-abandono-es.md).
Hay además un borrador LinkedIn recuperado y un borrador de blog más amplio
en la fuente editorial consolidada; ambos deben revisarse antes de reemplazar
la versión publicada.

### 03. Tu dashboard muestra qué pasó. ¿La IA puede explicar por qué?

**Tipo:** Aplicación / datos. **Responsable:** por definir. **Formato:** Blog + LinkedIn.

**Descripción:** complementar visualización con exploración, patrones e hipótesis; la IA como herramienta del analista, no sustituto de interpretación y decisión. Human in the loop explícito.

**Esqueleto:** indicadores descriptivos; preguntas no previstas; calidad y definiciones de métricas; ejemplo de caída de conversión; cambios de composición de tráfico; consultas acotadas y permisos; hipótesis y validación humana; correlación versus causalidad; decisión y seguimiento.

**Decisión técnica:** capa semántica, herramientas de solo lectura o consultas controladas, registros de consultas y resultados, incertidumbre y reproducibilidad. El sistema puede proponer explicaciones candidatas, no demostrar causas por correlación.

**Distinción #11:** acá la supervisión se centra en análisis, interpretación y decisión; #11 aborda autoridad para producir efectos reales.

### 04. Primero entender el problema, después elegir la tecnología

**Tipo:** Cultura / metodología. **Responsable:** por definir. **Formato:** LinkedIn.

**Descripción:** anécdota de haber probado muchos sistemas operativos (distros Linux, Windows, macOS, enfoques minimalistas y complejos según material relacionado); curiosidad como insumo para criterio, no como justificación de complejidad.

**Esqueleto:** anécdota real; comparar enfoques; aprender límites; pasar de curiosidad a criterio; descubrir necesidad y restricciones; elegir integración, desarrollo o solución convencional; no usar IA cuando no hace falta.

**Pendiente:** precisar la anécdota, quién la vivió y su redacción final. El material posterior del proyecto puede contener un borrador más desarrollado; no se sustituye aquí la versión acordada en noviembre.

### 05. Testing con IA: cómo reducir esfuerzo sin perder control

**Tipo:** Ingeniería / QA. **Responsable:** por definir. **Formato:** Blog + LinkedIn.

**Descripción:** usar IA para proponer escenarios, ampliar cobertura y mantener pruebas; mantener determinísticos los resultados esperados y criterios de aceptación.

**Esqueleto:** formularios complejos; condiciones y validaciones; generación asistida; Playwright y CI/CD; reglas explícitas; falsos positivos; datos sintéticos; regresiones; medición de tiempo, cobertura y defectos reales.

**Ejemplo:** formularios con campos condicionales y valores límite. En conversación relacionada posterior aparece el caso $100.000/$100.001; no es un resultado medido.

**CTA candidato:** revisión de suites o código de testing generado por IA; piloto de cobertura sobre un flujo crítico.

### 06. MCP: cómo conectar herramientas de IA de forma segura

**Tipo:** Ingeniería / open source (según nomenclatura editorial). **Responsable:** por definir. **Formato:** Blog + LinkedIn.

**Descripción:** explicar Model Context Protocol, aplicaciones de IA y herramientas externas; conectar una herramienta no equivale a autorizar sus efectos. Introducir `mcp-tool-control` como referencia TypeScript de planificación, aprobación externa y ejecución controlada.

**Esqueleto:** qué es MCP; lectura frente a operaciones con efectos; permisos; ejemplo de modificación de archivos; planificación y revisión; aprobación fuera del límite accesible al modelo; ejecución controlada; limitaciones; revisión de integraciones peligrosas; referencia al repositorio y CTA doble.

**Advertencia:** el README dice que la revisión de licencia y metadata pública estaban pendientes; validar licencia antes de afirmar formalmente que es open source bajo una licencia específica. No venderlo como producto de seguridad certificado ni decir que soporta APIs externas, ejecución de comandos o despliegue remoto listo para producción.

### 07. Qué hace falta para llevar una solución de IA a producción

**Tipo:** Ingeniería / calidad. **Responsable:** Dani. **Formato:** Blog + LinkedIn.

**Descripción:** diferencia entre una prueba de concepto y una solución aceptable para una organización. Criterios de aceptación funcionales y no funcionales, calidad de código, normas internas de seguridad y estándares técnicos.

**Esqueleto:** qué valida una demo; criterios de aceptabilidad; revisión de código; integración y permisos; normas internas; testing; observabilidad; fallos y recuperación; responsabilidades, despliegue y checklist.

**CTA candidato:** revisión de readiness y brechas de calidad/seguridad de una solución ya existente.

### 08. Orquestación MCP: cómo coordinar múltiples herramientas y servidores

**Tipo:** Arquitectura / integraciones. **Responsable:** por definir. **Formato:** Blog + LinkedIn.

**Descripción:** distinguir conectar servidores de coordinar procesos con dependencias, estados, errores y autorizaciones. Decidir cuándo un cliente es suficiente y cuándo un workflow o componente adicional está justificado.

**Esqueleto:** cliente/servidor simple; varios servidores; descubrimiento versus coordinación; secuencias y resultados; estados y dependencias; fallos parciales, reintentos y timeouts; identidad y permisos; observabilidad; costo y complejidad; alternativas de arquitectura.

**Límite:** no atribuir estas capacidades al repositorio `mcp-tool-control`, que es un ejemplo de control de operaciones de archivo, no un orquestador multi-servidor.

### 09. ¿Tu empresa necesita agentes de IA o automatizaciones convencionales?

**Tipo:** Arquitectura / criterio técnico. **Responsable:** por definir. **Formato:** Blog + LinkedIn.

**Descripción:** elegir el menor nivel de autonomía que cumpla requisitos; reglas, workflows con IA y agentes con selección dinámica de herramientas.

**Esqueleto:** problema; reglas; IA dentro de workflows; agentes; previsibilidad, costo, trazabilidad, control, riesgo y mantenimiento; ejemplos y matriz de decisión.

**Contexto posterior relacionado:** se exploró un cuestionario final que enviara un email para facilitar diagnóstico; no estaba incluido como compromiso en el archivo de noviembre.

### 10. La mejor tecnología se construye con quienes conocen el problema

**Tipo:** Cultura / colaboración. **Responsable:** Dani. **Formato:** LinkedIn.

**Descripción:** colaboración con quienes conocen, operan y mantienen los sistemas. Aprovechar conocimiento situado del equipo del cliente y transferir conocimiento sin crear dependencia innecesaria.

**Esqueleto:** conocimiento de negocio y usuarios; riesgos de diseño aislado; discovery conjunto; validación durante desarrollo; colaboración técnica y operativa; documentación y transferencia; autonomía del equipo.

### 11. IA in the Loop: ¿dónde quedan el control y la decisión?

**Tipo:** Ingeniería / gobernanza. **Responsable:** Dani. **Formato:** Blog + LinkedIn.

**Descripción:** nuevo artículo pedido por el usuario. Determinar dónde interviene la IA, quién conserva autoridad, qué decisiones puede automatizar un sistema y qué requiere validación o aprobación humana.

**Esqueleto:** IA como paso de un proceso; diferenciar AI in the loop de human in the loop sin tratarlos como estándares formales universales; límites de autonomía; proponer versus autorizar y ejecutar; escalamiento; trazabilidad; ejemplo de cambio propuesto y aprobación externa.

**Diferenciación:** #03 es analítica e hipótesis, #06 es MCP y control de herramientas, #11 es gobernanza transversal de autoridad y responsabilidad. Evitar duplicar los tres.

### 12. Cómo decidimos qué construir y qué integrar

**Tipo:** Cultura / arquitectura. **Responsable:** Dani. **Formato:** LinkedIn (blog opcional).

**Descripción:** criterios build vs. buy; integrar productos maduros o desarrollar capacidades propias de acuerdo con necesidades específicas, costo total, seguridad, diferenciación, mantenibilidad y dependencia.

**Esqueleto:** evitar construir por defecto; criterios para integrar; criterios para desarrollar; costos visibles y ocultos; políticas internas; lock-in, portabilidad y evolución; evaluación comparativa y trade-offs.
