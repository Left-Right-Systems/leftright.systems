## 9. Cuestionario de contacto del artículo 09

### 9.1 Objetivo

El usuario pidió ver un cuestionario que al final mande un email al equipo. El formulario propuesto recoge información sobre **un proceso de trabajo**, su variabilidad y la mejora buscada. El cliente potencial puede explicar el problema con un ejemplo. El equipo recibe los datos suficientes para formular una primera hipótesis y responder en el hilo del email.

En términos del artículo, el cuestionario traslada la matriz al caso del visitante. La variabilidad ayuda a orientar la conversación. Las herramientas y aprobaciones ayudan a ubicar la dificultad. El hilo no definió una clasificación automática ni un resultado publicado para el visitante.

### 9.2 Copy y campos propuestos

**Título del formulario:** «¿Qué proceso querés automatizar?»

**Bajada:** «Contanos cómo lo resuelve hoy tu equipo y en qué parte se complica. Con esa información podemos evaluar qué cambio tendría sentido probar».

| Campo | Pregunta | Control y opciones |
|---|---|---|
| Proceso | **1. ¿Qué tarea querés mejorar?** | Texto breve. Ejemplo «Investigar reclamos por pedidos incompletos». |
| Flujo actual | **2. ¿Cómo resuelve hoy tu equipo un caso típico?** | Texto libre. Ayuda «Contanos qué dispara la tarea, qué consulta el equipo y cómo se cierra el caso. Si podés, usá un ejemplo sin datos de clientes». |
| Variabilidad | **3. ¿Cuánto cambia el recorrido de un caso a otro?** | Selección única. «Casi siempre seguimos los mismos pasos» / «Los pasos son parecidos, pero primero hay que interpretar lo que llega» / «Decidimos el siguiente paso según lo que encontramos» / «Depende del caso». |
| Prioridad | **4. ¿Qué te gustaría mejorar primero?** | Selección única. «Resolver más rápido» / «Reducir trabajo manual» / «Evitar errores» / «Atender más casos» / «Otro». |
| Sistemas y aprobaciones | **5. ¿Con qué herramientas trabajan y qué decisiones requieren aprobación?** | Texto opcional. Ejemplo «Usamos el CRM y el sistema de inventario. Los reenvíos los aprueba soporte». |
| Contacto | **6. ¿A qué email te podemos responder?** | Email obligatorio. Nombre y empresa opcionales. |

**Botón:** «Enviar para revisión».  
**Confirmación:** «Recibimos tu consulta. Vamos a revisar el caso y te responderemos al email que dejaste».

En la propuesta original solo quedaron explicitados el email obligatorio y los campos opcionales. Para una implementación, marcar 1 a 4 como obligatorios es una decisión razonable de producto que el hilo todavía no cerró. También falta decidir si «Otro» abre un campo de texto o conserva la opción como está.

### 9.3 CTA para el final del blog

> **¿Tenés un proceso que cuesta automatizar porque cada caso sigue un recorrido distinto?** Contanos cómo lo resuelve hoy tu equipo y qué te gustaría mejorar.
>
> **Contanos tu caso**

Este CTA se propuso después de redactar el blog. Al integrar el formulario, puede ocupar el lugar del párrafo final de la versión de §8.2. Se preservan aquí ambos cierres para edición posterior. El CTA original de LinkedIn funciona como pregunta de discusión. La decisión de enlazar desde ese post al blog o al formulario sigue abierta.

### 9.4 Email interno de ejemplo

> **Asunto** · Nueva consulta de automatización — Reclamos por pedidos incompletos  
> **Responder a** · email de la persona que completó el formulario
>
> **Proceso** · Investigar reclamos por pedidos incompletos.  
> **Cómo lo resuelven hoy** · Soporte busca la orden, revisa los envíos y, si queda una duda, consulta a depósito.  
> **Variabilidad** · El siguiente paso depende de lo que encuentran.  
> **Prioridad** · Reducir trabajo manual.  
> **Herramientas y aprobaciones** · CRM e inventario. Soporte aprueba los reenvíos.  
> **Origen** · Artículo 09, «¿Tu empresa necesita agentes de IA o automatizaciones convencionales?».

La propuesta usa una dirección del sitio en **From**, el buzón interno del equipo en **To** y el email del visitante en **Reply-To**. La persona que recibe la consulta puede responder directamente desde su cliente de correo. El mensaje de confirmación descrito en el hilo es el que ve el visitante al enviar el formulario. Un email de acuse para el visitante sería una decisión adicional.

### 9.5 Flujo técnico propuesto y puntos de implementación

La conversación dejó dos decisiones técnicas de partida. Enviar desde una dirección del sitio y guardar la consulta antes de enviar el aviso. Lo siguiente traduce esa idea a un flujo verificable para una futura implementación.

1. El visitante abre el formulario desde el artículo. El sitio conoce el origen mediante el contexto o un identificador del artículo.
2. El visitante completa los campos. El servidor valida el email, la longitud de los campos y las opciones admitidas antes de aceptar la consulta.
3. El servidor guarda el envío con un identificador, fecha de recepción, origen y datos del formulario.
4. El sistema intenta enviar la notificación interna. El email muestra la información capturada y permite responder al visitante mediante Reply-To.
5. Si la consulta quedó guardada, la interfaz puede confirmar recepción. Si falla el aviso, el registro debe seguir disponible para un nuevo intento o una revisión manual. Si falla el guardado, la interfaz debe mostrar el fallo y permitir volver a intentar.
6. El equipo lee el caso y responde. La decisión sobre reglas, workflow con IA o agente se forma durante la revisión del proceso.

**Datos de operación a resolver:** buzón interno, dirección de envío, proveedor de correo, almacenamiento, límites de los campos, manejo de duplicados, seguimiento de avisos fallidos y responsable del seguimiento comercial. El hilo no determina un stack ni un proveedor. Tampoco fija plazo de respuesta o política de retención del formulario.

### 9.6 Señales para el equipo al revisar una consulta

Esta tabla documenta una posible lectura interna de las respuestas. Funciona como apoyo a la revisión, especialmente cuando el cliente potencial no conoce todavía los términos del artículo.

| Respuesta o señal recibida | Qué verificar en el primer intercambio |
|---|---|
| «Casi siempre seguimos los mismos pasos» | Si existe una regla estable, si los datos de entrada están disponibles y cuándo se deriva una excepción. |
| «Primero hay que interpretar lo que llega» | Qué contenido llega en texto libre, qué habría que extraer y qué puede validarse con datos conocidos. |
| «Decidimos el siguiente paso según lo que encontramos» | Qué caminos aparecen en una muestra real, cuánto trabajo representan y qué herramientas consultaría un agente. |
| «Depende del caso» | Pedir un ejemplo ordinario y otro difícil para ver si varía la entrada, el recorrido, la decisión o las tres cosas. |
| Hay reembolsos, reenvíos u otras decisiones sensibles | Quién autoriza, qué podría hacer una integración con acceso de lectura y qué requeriría una aprobación explícita. |
| El objetivo es reducir demoras | Distinguir tiempo activo de tiempo de espera y acordar cómo medir una respuesta que realmente da por resuelto el caso. |
