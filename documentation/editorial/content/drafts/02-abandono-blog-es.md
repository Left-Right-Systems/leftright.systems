---
title: "Se puede reducir el abandono de usuarios con IA sin enviar más notificaciones?"
language: "es-AR"
status: "draft-recovered"
source: "../../source/Left-Right-Systems-Estrategia-editorial.md"
---

# **02  Se puede reducir el abandono de usuarios con IA sin enviar más notificaciones?**

"Qué me están pidiendo acá?"

Estás dando de alta a un proveedor en tu app. Tenés la constancia abierta, pero no sabés si el campo pide tu número o el de la empresa. Dejás el trámite para después. Un recordatorio puede traerte de vuelta al mismo campo, con la misma duda.

Si mucha gente se queda en ese paso, podemos averiguar qué la frena y corregirlo. A veces alcanza con explicar mejor el campo, aceptar el formato que trae la constancia o guardar el borrador para que sea fácil retomar. Si las dudas varían según el caso, podemos integrar una ayuda con IA que entienda preguntas escritas con tus propias palabras y responda usando lo que ya cargaste.

Después probamos qué aporta cada cambio. La explicación permite avanzar? Adaptar la respuesta al caso ayuda más? Lo medimos con pruebas A/B, mirando cuántas personas terminan el trámite correctamente con las mismas notificaciones.

\#UXDesign \#DiseñoDeProducto \#IAAplicada \#ProductDesign \#UserExperience

## **Qué podemos medir cuando alguien deja un formulario**

Supongamos que muchas personas llegan a ese campo y pocas pasan al siguiente. Ya sabemos dónde mirar. Ahora hay que ver qué pasa ahí. Tal vez les falta la constancia. Tal vez tienen la constancia y el nombre del campo no les dice qué dato buscar. O puede ser que hayan encontrado el número correcto y la app lo rechace porque tiene guiones. Podés ver la misma caída en el gráfico por cualquiera de esos motivos.

También está quien abre el formulario para ver qué le van a pedir y vuelve otro día con todo listo. Si la app guarda el borrador, esa pausa puede ser parte del trámite. Por eso conviene mirar qué pasa con el alta a lo largo de varios días. Alguien puede cerrar la app el lunes y terminar el miércoles.

En una encuesta de Baymard, el 17% de los compradores online estadounidenses dijo haber abandonado un pedido porque el checkout era demasiado largo o complicado. Para entender qué pasa en nuestro formulario, miraríamos qué errores se repiten en ese campo y veríamos a algunas personas intentar completarlo con la constancia a mano. Ahí podemos ver, por ejemplo, si todas buscan el dato en el mismo lugar. [Baymard Institute](https://baymard.com/blog/cart-abandonment-rate)

Si no sabemos en qué paso se interrumpe el trámite, podemos medir cuántas personas llegan a cada paso y cuántas avanzan. Si vemos la caída pero desconocemos la causa, podemos revisar los errores y observar cómo intentan resolver el campo. Si las pausas aparecen como abandonos, podemos vincular el inicio del trámite con la reanudación y el envío.

## **Qué puede resolver un recordatorio**

Si ya cargaste todo y te olvidaste de enviar el formulario, que te avisen puede servir. Si te falta la constancia, quizás te sirva más saber dónde conseguirla y poder volver cuando la tengas. Y si la tenés abierta pero no entendés qué dato pide el campo, el mensaje te devuelve al punto donde te trabaste.

El aviso también llega en un momento en el que probablemente estés haciendo otra cosa. En un experimento, Stothart y sus colegas vieron que recibir una notificación en el teléfono afectaba el desempeño en una tarea que exigía atención, incluso cuando los participantes no tocaban el dispositivo. Si probamos un recordatorio, vale la pena mirar cuánta gente vuelve y cuánta termina. También podemos ver si el aviso adelantó el envío de personas que de todos modos iban a completar el trámite. [Stothart, Mitchum y Yehnert, 2015](https://pubmed.ncbi.nlm.nih.gov/26121498/)

Para un envío olvidado, podemos probar un aviso que lleve directo al borrador. Para una constancia pendiente, podemos indicar dónde conseguirla antes de que la persona llegue al campo. Para una duda sobre qué dato ingresar, podemos ofrecer la explicación en ese mismo paso.

## **Qué puede resolver el propio formulario**

Volvamos al campo. Podemos ponerle el mismo nombre que tiene el dato en la constancia? Podemos mostrar un ejemplo al lado? Si aceptamos el mismo número con o sin guiones, la persona se ahorra un intento. Y si falta el documento, guardar lo que ya cargó y mostrarle dónde quedó resuelve parte del trabajo de volver.

En un experimento controlado con 65 participantes, Seckler y sus colegas compararon tres formularios con sus versiones rediseñadas. En dos de ellos, el tiempo medio para completar la tarea bajó de 113 a 85 segundos y de 105 a 70 segundos. En el tercero, la diferencia de tiempo no fue estadísticamente significativa. En los tres hicieron falta menos intentos de envío. [Seckler et al., CHI 2014, tablas 3 y 6](https://research.google.com/pubs/archive/42513.pdf)

Hay otro dato que sirve para pensar qué pasa cuando ayudamos a alguien a completar un trámite. En un ensayo aleatorizado sobre la solicitud de ayuda estudiantil FAFSA, un grupo recibió información personalizada y otro recibió esa información más ayuda para completar el formulario, incluida la precarga de datos fiscales. Entre los estudiantes dependientes que recibieron ayuda, la tasa de presentación fue **15,7 puntos porcentuales mayor** que en el grupo de control. En el grupo que recibió solo información personalizada, el estudio no encontró una mejora medible. [Bettinger et al., 2012, resumen del ensayo en J-PAL](https://www.povertyactionlab.org/evaluation/role-application-assistance-and-information-college-decisions-results-hr-block-fafsa)

Si el nombre del campo es ambiguo, podemos usar el del documento y mostrar un ejemplo. Si se rechazan variantes válidas del mismo número, podemos ajustar la validación. Si al volver cuesta saber qué falta, podemos guardar el borrador e indicar el próximo paso.

## **Qué cambia si podés preguntar con tus palabras**

Con el campo mejor explicado, todavía puede quedar una duda. "Ya puse mi número al principio. Me están pidiendo el mismo de nuevo?". Para responder, sirve saber qué está dando de alta la persona y qué le pidió el formulario antes.

Si el alta es para una empresa y la persona ya cargó sus datos como representante, la ayuda podría decirle "El número que cargaste antes es el tuyo. Acá va el número fiscal de la empresa. Buscalo en la constancia emitida a nombre de la empresa". Si se está dando de alta a sí misma como proveedor, la respuesta cambia. Si todavía no sabemos a quién está registrando, podemos preguntárselo.

La IA puede interpretar la duda y explicar la regla que corresponde a ese caso. El dato que se pide, los formatos que se aceptan y las condiciones para enviar el formulario salen de las reglas del trámite. Para explicar este campo, alcanza con saber qué tipo de proveedor se está registrando y qué le pidieron a la persona en el paso anterior. Con eso se puede responder sin pedirle que pegue su número fiscal ni que suba la constancia al chat.

Si la duda que vemos siempre es "mi número o el de la empresa?", también podemos mostrar una explicación distinta según el tipo de alta. Eso se resuelve con una regla. Tiene más sentido probar una ayuda conversacional cuando aparecen varias preguntas sobre el mismo paso y la persona tiene que buscar entre distintas instrucciones para encontrar la que le sirve.

Si la duda es recurrente, podemos dejar una explicación junto al campo. Si hay varias preguntas posibles, podemos ofrecer ayuda en lenguaje natural. Si la respuesta depende de lo que la persona ya cargó, podemos usar ese dato para precisar la explicación o pedir una aclaración cuando falte.

## **Cómo sabríamos si funciona**

En la primera prueba A/B, compararíamos el formulario mejorado con dos formas de acceder a la misma información. En una versión, la persona ve instrucciones y ejemplos junto al campo. En la otra, puede hacer una pregunta y recibir una explicación basada en esas mismas instrucciones. Así probamos si poder formular la duda con sus palabras le permite avanzar.

Si encontramos una mejora, haríamos una segunda prueba. En ambas versiones la persona puede preguntar. Una respuesta se basa en el campo y las reglas del trámite. La otra usa además lo que la persona ya declaró, como el tipo de proveedor y su rol. Así podemos medir qué aporta adaptar la respuesta.

En cada prueba mantendríamos las mismas notificaciones. Asignaríamos una versión por trámite, de modo que si la persona guarda y vuelve se encuentre con la misma ayuda. Miraríamos **cuántos envíos válidos hay por cada 100 trámites iniciados** dentro de un plazo acorde al proceso. También revisaríamos los reintentos y las correcciones después del envío. Si llegan más formularios pero el equipo tiene que devolver más altas por errores, vale la pena revisar qué está explicando la ayuda. [GOV.UK Service Manual, *Measuring completion rate*](https://www.gov.uk/service-manual/measuring-success/measuring-completion-rate)

Si queremos saber qué aporta poder preguntar, podemos comparar las dos formas de ofrecer la ayuda. Si queremos saber qué aporta adaptar la respuesta, podemos comparar las dos versiones conversacionales. Si suben los envíos y también las devoluciones por errores, podemos revisar las respuestas que recibieron esas personas antes de ampliar la prueba.

## **Cómo podemos ayudarte con tu formulario**

* **Ves que la gente deja el trámite y no sabés dónde ni por qué.** Configuramos la medición por paso y revisamos los errores y los intentos de retomar para ubicar qué conviene corregir primero.  
* **La gente se traba con los mismos campos o pierde el avance al volver.** Mejoramos las instrucciones, las validaciones y la forma de guardar y retomar el trámite.  
* **Las dudas dependen de cada caso y la ayuda fija queda corta.** Integramos asistencia con IA dentro del formulario y probamos con un A/B si responder según lo que la persona ya cargó mejora la tasa de envíos válidos.

Si tenés un trámite con un formulario, podemos revisar el recorrido y definir una primera intervención que se pueda medir.

#
