## 5. Nota 02 · Se puede reducir el abandono de usuarios con IA sin enviar más notificaciones?

**Tipo:** Aplicación / UX. **Bloque editable:** 58314. **Estado comprobado:** borrador desarrollado y revisado en la conversación. La verificación de citas posterior dejó dos cambios listos para integrar. No se registró una respuesta posterior que devuelva el bloque completo con ambos cambios.

### Tesis y caso conductor

Una persona da de alta un proveedor, tiene la constancia abierta y no sabe si el campo pide su número o el de la empresa. Un recordatorio puede traerla de vuelta a ese paso. Para que avance, puede alcanzar con una explicación fija junto al campo. Si la duda depende de lo que está dando de alta, puede preguntar con sus propias palabras. La ayuda puede explicar qué número corresponde y dónde buscarlo según el campo, el tipo de proveedor y el rol declarado.

La aportación de IA quedó definida en **interpretar preguntas en lenguaje natural y adaptar la explicación al contexto ya conocido**. La extracción directa desde un documento apareció como una posibilidad en una fase inicial. La versión que Martín impulsó centra el argumento en la conversación y en adaptar la respuesta al caso.

### Desarrollo que se acordó

- **Qué podemos medir cuando alguien deja un formulario.** Diferenciar pausa, desistimiento y fricción solucionable. Conectar inicio, reanudación y envío. Un punto de caída indica dónde mirar. Errores de campo y observación de usuarios ayudan a entender por qué.
- **Qué puede resolver un recordatorio.** Puede ayudar a quien olvidó enviar. Si falta documentación, conviene explicar dónde conseguirla. Si el campo es ambiguo, la asistencia puede aparecer donde se produce la duda. Separar retorno, finalización anticipada y aumento de finalizaciones.
- **Qué puede resolver el propio formulario.** Usar el nombre del documento, aceptar variantes válidas, dar un ejemplo, indicar qué corregir y conservar el borrador.
- **Qué cambia si podés preguntar con tus palabras.** Mantener la definición del trámite, validar fuera del modelo y tomar solo el contexto necesario para explicar el requisito.
- **Cómo sabríamos si funciona.** Primera prueba con ayuda fija frente a ayuda en lenguaje natural basada en la misma información. Segunda prueba, si hay señal inicial, con ayuda conversacional genérica frente a ayuda que usa lo declarado. Misma política de notificaciones. Asignación persistente por trámite. Resultado principal: envíos válidos por cada 100 trámites iniciados dentro de una ventana definida. Controles: reintentos, devoluciones o correcciones posteriores.
- **Cierre comercial elegido.** Medición por paso, mejoras de formulario, asistencia contextual con IA y evaluación. El calendario de venta vincula esta nota con una auditoría paga sobre un formulario concreto.

### Revisiones que conviene conservar

- Abrir con `"Qué me están pidiendo acá?"`. El usuario aportó «en tu app», una escena más hablada y «Pero a quién?» como entrada de la IA.
- Explicar lenguaje natural con una pregunta real en palabras de la persona. No dejarlo como término técnico sin ejemplo.
- Usar cierres de problema y solución en prosa natural, sin flechas. El usuario pidió el subtítulo «Qué podemos medir cuando alguien deja un formulario».
- Al final del blog y del recorte de LinkedIn, priorizar problemas y servicios reconocibles. En la nota se discutieron errores de formato, dudas que se repiten, borradores que se pierden y ausencia de medición.
- La última edición directa del usuario ajustó el cierre a «Si tenés un trámite con un formulario, podemos revisar el recorrido y definir una primera intervención que se pueda medir».

### Evidencia verificada y ajustes de publicación

| Fuente | Resultado útil | Cuidado editorial |
|---|---|---|
| Stothart, Mitchum y Yehnert, 2015 | En laboratorio, recibir notificaciones afectó el desempeño en una tarea de atención aunque no hubiera interacción con el teléfono. | No estimar abandono de formularios a partir de ese experimento. [PubMed](https://pubmed.ncbi.nlm.nih.gov/26121498/) |
| Baymard Institute | El 17% figura para un checkout largo o complicado en el desglose que deja afuera el grupo que solo miraba o no estaba listo para comprar. | Limitar la afirmación al desglose de la encuesta de compradores en EE. UU. El enlace metodológico detallado requirió acceso al momento de verificarlo. [Informe público](https://baymard.com/blog/cart-abandonment-rate) |
| Seckler et al., CHI 2014 | 65 participantes. Dos formularios pasan de 113 a 85 y de 105 a 70 segundos. Los tres requieren menos intentos. La diferencia de tiempo en el tercero no fue significativa. | Citar como mejora de desempeño en un ensayo de UX, con tablas 3 y 6. [Trabajo completo](https://research.google.com/pubs/archive/42513.pdf) |
| Bettinger et al., 2012 | La asistencia humana más información y precarga subió 15,7 puntos porcentuales la tasa FAFSA de estudiantes dependientes frente a un control de 39,9%. El estudio no detectó una mejora medible para información personalizada sola. | Sirve para el mecanismo de asistencia. La intervención incluía ayuda humana y software. [J-PAL](https://www.povertyactionlab.org/evaluation/role-application-assistance-and-information-college-decisions-results-hr-block-fafsa) · [Trabajo original](https://academic.oup.com/qje/article-abstract/127/3/1205/1921970) |
| Bird et al., 2021 y Page et al., 2023 | Dos campañas FAFSA a gran escala no detectaron mejoras en recepción de ayuda ni matrícula. En otro ensayo de renovación, el adelanto en presentaciones se disipó tras la campaña. | Material de apoyo para distinguir rapidez de envío y finalizaciones adicionales. [Bird](https://www.sciencedirect.com/science/article/pii/S0167268120304819) · [Page](https://eric.ed.gov/?id=EJ1375510) |
| GOV.UK Service Manual | Define completadas sobre iniciadas y pide vincular inicio y finalización cuando alguien guarda y vuelve. | «Envíos válidos en una ventana» y «correcciones posteriores» son métricas propuestas por nosotros para este piloto. [Manual](https://www.gov.uk/service-manual/measuring-success/measuring-completion-rate) |
| Aiuti et al., CHItaly 2025 y Amershi et al., CHI 2019 | El primero documenta un prototipo de extracción con revisión humana. El segundo presenta pautas de interacción, control y corrección. | Antecedentes de diseño, no estimaciones del efecto sobre abandono. [Aiuti](https://doi.org/10.1145/3750069.3755963) · [Amershi](https://www.microsoft.com/en-us/research/publication/guidelines-for-human-ai-interaction/) |

**Cambios factuales a integrar.** Ajustar la oración del 17% a la base descrita por Baymard. Atribuir a GOV.UK la definición general y el vínculo entre sesiones, y presentar la ventana, el envío válido y las correcciones como decisiones propias del experimento. El efecto adicional de la IA queda como hipótesis del A/B.

## 6. Nota 03 · Tu dashboard muestra qué pasó. La IA puede explicar por qué?

**Tipo:** Aplicación / Datos. **Bloques:** 73416 para apertura/LinkedIn, 73417 para blog. **Estado comprobado:** borrador y revisión con cambios explícitos. Se sugirió enlazar el artículo desde LinkedIn. No hay URL pública confirmada en este intercambio.

### Ejemplo y razonamiento

El equipo cambia el checkout y al día siguiente ve que la conversión bajó del 4% al 3,2%. Se pregunta si el despliegue tuvo algo que ver. La tasa desde celular queda en 2% y la tasa desde computadora en 6%. La proporción de sesiones desde celular sube de 50% a 70%. Eso alcanza para explicar aritméticamente el promedio del ejemplo. La causa del cambio de tráfico y el efecto del checkout requieren evidencia adicional.

En el primer período hipotético hay 10.000 sesiones. Desde celular llegan 5.000, de las cuales 100 terminan en compra. Desde computadora llegan 5.000, de las cuales 300 terminan en compra. Total: 400 de 10.000. En el segundo período entran 7.000 desde celular, con 140 conversiones, y 3.000 desde computadora, con 180 conversiones. Total: 320 de 10.000. Conversión significa que una sesión registra al menos una compra confirmada. Dos compras en la misma sesión cuentan como una sesión convertida.

### Qué aporta cada apartado

- **Cómo usar un dashboard.** Define qué se cuenta y muestra por período, paso, dispositivo y canal. Canal significa cómo llegó la visita, por ejemplo anuncios de búsqueda, búsqueda orgánica o una campaña de email. En la exploración de *funnels* de GA4, el caso de cambio de dispositivo depende de cómo ese informe atribuye el desglose. Mantener ese detalle como ejemplo de GA4.
- **Qué le podemos preguntar a la IA.** Preparar consultas para verificar tasas, composición, errores de pago o compras ausentes del registro. Cada hipótesis debe venir con datos o una consulta que permita comprobarla.
- **Cómo integrar esa ayuda en el trabajo del equipo.** Se creó una sección propia a pedido del usuario. La ayuda puede cruzar dispositivo con canal, usar la definición acordada, acceder en modo lectura a fuentes autorizadas y devolver período, filtros, resultado y consulta. Si el rango es ambiguo, pedir aclaración o mostrar el rango aplicado.
- **Cómo bajó del 4% al 3,2%.** Explicar la cuenta en prosa. Evitar tabla y repetir solo el dato que permite seguir al próximo paso.
- **Quién verifica la explicación y quién decide.** Analítica reproduce consultas y revisa granularidad y relaciones de tablas. Ingeniería compara eventos con pedidos confirmados y revisa instrumentación. Producto decide qué investigar, revertir o probar. Ejemplo de error: una unión entre pedidos y sus líneas puede contar un pedido varias veces.
- **Entonces, qué sabemos? IA en la toma de decisiones.** La comparación por segmentos explica el promedio. Una campaña u otro cambio puede explicar la composición. Un A/B aleatorizado, cuando sea viable, estima el efecto del checkout.
- **Cómo medimos si la ayuda sirve.** En los datos, revisar completitud, consistencia y actualidad. En la asistencia, medir tiempo hasta explicación revisada, resultados reproducibles y correcciones. Incluir preguntas con evidencia insuficiente.
- **Cierre.** Acordar definiciones de métricas, desglosar el dashboard e integrar o evaluar asistencia. La propuesta comercial posterior elige la auditoría paga sobre una métrica o una fuente específica.

### Cambios de voz pedidos

- «Números de móvil y escritorio se mantuvieron» era ambiguo. La versión revisada aclara que se mantuvieron las **tasas por dispositivo**, mientras los volúmenes cambiaron.
- «Cada explicación empieza con una planilla distinta» no se entendía. Se reemplazó con el problema reconocible de ver una caída y no saber dónde buscar.
- Reemplazar «denominador» por el total de sesiones que entra en la cuenta. Explicar canal. Usar *funnel*. Quitar la tabla y la explicación repetida.
- En el párrafo de Spider 2.0 se pidió explicar el agente y la empresa. La revisión identifica a los autores como creadores del programa y a **OpenAI** como fabricante del modelo **o1-preview**.
- En el cierre de calidad de datos se pidió explicar qué se toma de la fuente. La revisión nombra los tres criterios de GOV.UK y explica cómo se aplican al ejemplo.

### Fuentes

- [Google Analytics, Funnel exploration](https://support.google.com/analytics/answer/9327974). Documenta el desglose de pasos y la regla de atribución por dispositivo en ese informe.
- [Data Formulator 2, Microsoft Research / CHI 2025](https://www.microsoft.com/en-us/research/publication/data-formulator-2-iteratively-creating-rich-visualizations-with-ai/). Prototipo evaluado con ocho participantes. Sustenta la interacción en lenguaje natural para explorar datos.
- [Pitfalls in Metric Interpretation, Microsoft Research / KDD 2017](https://www.microsoft.com/en-us/research/wp-content/uploads/2020/08/2017-08-KDDMetricInterpretationPitfalls.pdf). Agregación, segmentación y riesgo de buscar cortes hasta obtener resultados significativos.
- [Spider 2.0, trabajo completo](https://hub.hku.hk/bitstream/10722/370650/1/content.pdf). Sección 4 y tabla 6: **21,36%** para Spider-Agent con o1-preview en la evaluación principal. El agente puede examinar estructura, generar SQL y ejecutarlo para revisar resultados. La cifra pertenece a esa configuración y a esas tareas. [Presentación de o1-preview](https://openai.com/index/introducing-openai-o1-preview/).
- [Kohavi et al., Practical Guide to Controlled Experiments on the Web](https://ai.stanford.edu/~ronnyk/GuideControlledExperiments.pdf). Diseño de experimentos aleatorizados y estimación de efectos.
- [Government Data Quality Framework, GOV.UK](https://www.gov.uk/government/publications/the-government-data-quality-framework/the-government-data-quality-framework). Completitud, consistencia y actualidad como criterios de revisión. El cotejo con el sistema de pedidos es la aplicación propuesta.
- [NIST, Generative Artificial Intelligence Profile](https://nvlpubs.nist.gov/nistpubs/ai/NIST.AI.600-1.pdf). Fuente reunida durante el esqueleto sobre explicaciones convincentes pero incorrectas. Quedó como material auxiliar.

## 7. Nota 05 · Testing con IA: cómo reducir esfuerzo sin perder control

**Tipo:** Ingeniería / QA. **Bloque:** 73505. **Estado comprobado:** borrador inicial, reescritura para diferenciarlo de la nota 02 y revisión sobre una selección. En esta nota quedó confirmado usar un texto único con el recorte de LinkedIn antes del primer H3.

### Evolución del caso

El primer borrador reutilizaba el alta de proveedores y la constancia. Martín pidió que la nota no se pareciera a la de notificaciones. El segundo borrador pasó a compras internas y a una regresión que un pipeline verde puede ocultar.

**Caso de borde:** antes, una compra de $100.000 necesitaba aprobación. La nueva regla exige aprobar solo montos superiores a $100.000. $99.999 y $100.001 se comportan igual antes y después. **El único importe cuyo resultado cambia es $100.000.** Si las pruebas solo cubren los valores de arriba y abajo, pueden pasar aunque la implementación siga comparando con `>=` en lugar de `>`. Es un caso hipotético, expresado con montos en pesos.

### Desarrollo y decisiones

- **Costo de pruebas de formularios complejos.** Repetir login, carga y envío en cada caso aumenta el mantenimiento. Los cambios de una pantalla común pueden romper varias pruebas que protegen reglas distintas.
- **Generación asistida.** Primero pedir que proponga casos partiendo del requisito aprobado. Después ubicar pruebas existentes. Finalmente preparar cambios para revisión. La IA puede encontrar preguntas abiertas, por ejemplo qué sucede si el importe cambia después de enviar. El equipo decide la respuesta.
- **Integración y niveles.** Probar importes cerca de la regla. Probar permisos y estado a través de la API. Reservar la automatización del navegador para un recorrido visible, por ejemplo enviar, localizar y aprobar desde roles distintos.
- **Resultado verificable.** Para $100.000 se espera "Registrada". Para $100.001, "Pendiente de aprobación". Un mensaje genérico de recepción puede aparecer en ambos casos. La prueba comprueba el estado que distingue el comportamiento correcto.
- **Fallos y falsos positivos.** Un reintento que pasa después de un fallo indica inestabilidad en Playwright. Revisar trazas y datos compartidos. Para probar la capacidad de detección, introducir de forma controlada el error conocido y verificar que falle el caso del importe exacto.
- **Medición.** Comparar trabajo con y sin asistencia, incluyendo preparación, revisión, corrección, estabilidad en integración continua y mantenimiento en el siguiente cambio. Contar reglas importantes cubiertas junto a las métricas de código ejecutado.
- **Cierre editorial.** «Por dónde empezar», con un recorrido que aún se prueba manualmente. El calendario comercial lo usa como evidencia de calidad de una implementación.

### Correcciones editoriales específicas

Abrir explicando el importe exacto para público que puede no conocer *edge case*. Evitar «mantener la suite» y describir el trabajo de escribir, actualizar y revisar pruebas. Explicar primero qué hace una herramienta de automatización del navegador. **Playwright es una opción** y conserva los enlaces de documentación. Separar en oraciones las tres tareas que podría hacer la IA. Dar sentido práctico a los resultados de Meta y explicar cómo medir tiempo de trabajo en el proyecto propio. Acortar «Qué significa que una prueba falle o pase». Quitar el listado de venta más explícito. El usuario aprobó expresamente este cierre intermedio: «Si cuesta saber qué actualizar después de un cambio, podemos usar la IA para preparar un borrador vinculado al requisito y revisar los casos antes de incorporarlos».

### Fuentes

- [Alshahwan et al., Automated Unit Test Improvement using Large Language Models at Meta](https://arxiv.org/html/2402.09171v1). Evaluación sobre 86 componentes Kotlin de Instagram, 31 de Stories y 55 de Reels. En el detalle, el 75% de las clases de prueba tuvo al menos un caso que compiló, el 57% al menos uno que compiló y pasó de forma estable y el 25% al menos uno que, además, sumó cobertura de líneas. El borrador usa 57% y 25%. Los porcentajes corresponden a clases de pruebas y ese estudio es de pruebas unitarias.
- [Playwright, introducción](https://playwright.dev/docs/intro) · [Aserciones](https://playwright.dev/docs/test-assertions) · [Buenas prácticas](https://playwright.dev/docs/best-practices) · [CI](https://playwright.dev/docs/ci) · [Reintentos](https://playwright.dev/docs/test-retries).
- [Schäfer et al., TestPilot](https://arxiv.org/abs/2302.06527). Antecedente de generación de pruebas unitarias JavaScript explorado en la búsqueda. El borrador final se apoya en Meta y la documentación oficial de Playwright.

## 8. Nota 06 · MCP: cómo conectar herramientas de IA de forma segura

**Tipo:** Ingeniería / Open source. **Bloque:** 73506. **Estado comprobado:** borrador revisado con el repositorio y el relato de origen en la apertura. El orden comercial la ubica tercera.

### Cambio decisivo de enfoque

La primera apertura preguntaba en qué momento una propuesta se convierte en un cambio. Martín pidió entrar por una consecuencia más grave y concreta para la empresa. El ejemplo pasó a un asistente de IA del backoffice que prepara un archivo de pedidos atrasados para un proveedor. Los domicilios de clientes o las notas internas pueden salir de la empresa si el sistema entrega campos de más o no aplica controles al envío.

Después pidió que el centro de la nota fuera la herramienta propia. **LeftRight Systems creó mcp-tool-control porque observó el problema en varias empresas y lo publicó para uso gratuito.** La actividad principal para el lector es ir al repositorio, probar el flujo y revisar o adaptar el código según su licencia. El enlace aparece al comienzo y al cierre. El starter kit comercial fue una idea adicional, sin entrega confirmada en el hilo.

### Arquitectura explicada en el borrador

- **MCP:** Model Context Protocol. El host es la aplicación donde se usa el asistente. Su cliente establece la comunicación con el servidor. El servidor puede ofrecer herramientas, recursos y plantillas reutilizables. En el caso se ejemplificó con buscar pedidos, leer una política de intercambio de datos y usar una plantilla de informe.
- **Control de lectura:** limitar qué pedidos ve la persona y qué campos llegan al contexto del asistente. El paso de aprobación no resuelve la exposición que ya ocurrió en una lectura.
- **Control de escritura o envío:** aplicar identidad, permisos, destino y política de datos. Una aprobación solo habilita las operaciones que la política permite.
- **Plan, aprobación y ejecución:** registrar la operación concreta, verificar la aprobación por un canal controlado por el host y revalidar el estado al ejecutar. Un identificador de plan sirve para referirse a la propuesta. La aprobación se registra de forma independiente.
- **Ejemplo implementado:** archivos locales. Una modificación concurrente entre revisión y ejecución deja el plan fuera de fecha y lleva a generar otro.
- **Herramientas del paquete:** `inspect-text` devuelve metadatos del texto. `plan-changes` valida rutas y guarda un plan temporal vinculado al estado esperado. `apply-changes` verifica la aprobación del plan exacto y el estado antes de escribir. La aprobación se puede usar una vez.
- **Entradas del paquete y alcance:** el servidor básico permite consultar estructura y proponer cambios. El host de referencia recibe aprobación humana en la terminal fuera del canal MCP. Los planes quedan en memoria y vencen. Un servicio remoto multiusuario necesita sus propios controles de identidad, registro y permisos. El aislamiento del proceso depende del entorno.
- **CTA:** probar el repositorio. La adaptación o revisión de una integración existente queda como oferta secundaria.

### Cambios que pidió Martín

Nombrar qué tipo de asistente es y dónde lo usa el lector. Reemplazar la pregunta abstracta sobre el momento del cambio por un problema de privacidad de empresa. Explicar open source y TypeScript con enlaces. Dar ejemplos de herramientas, recursos y plantillas. Recortar redundancia. Contar que el proyecto lo hizo el equipo, que responde a una necesidad observada y que se comparte gratis.

El caso de correo ilustra la arquitectura. El proyecto descrito implementa controles sobre escrituras de archivos locales. Conservar esa distinción al promocionarlo y verificar qué versión se cita antes de una publicación futura.

### Fuentes y límites de verificación

- [Repositorio público indicado por Martín](https://gitlab.com/martinrosbier/mcp-tool-control). El índice web no pudo abrirlo directamente durante la revisión anterior. El enlace se mantuvo como destino elegido por el autor.
- [Documentación del paquete publicado, indexada por Socket](https://socket.dev/npm/package/mcp-tool-control). La búsqueda recuperó la descripción pública del paquete, incluyendo las tres herramientas, aprobación fuera de MCP, plan de uso único y host de referencia. En ese momento el índice mostró 1.3.1. No se volvió a confirmar como versión actual para esta referencia.
- [Arquitectura de MCP](https://modelcontextprotocol.io/docs/learn/architecture) · [Herramientas](https://modelcontextprotocol.io/specification/2025-11-25/server/tools) · [Autorización](https://modelcontextprotocol.io/specification/2025-11-25/basic/authorization).
- [Open Source Initiative, definición](https://opensource.org/osd) · [TypeScript, sitio oficial](https://www.typescriptlang.org/).
