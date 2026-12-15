---
title: "Primero entender el problema, después elegir la tecnología"
language: "es-AR"
status: "draft-recovered"
source: "../../source/Left-Right-Systems-Estrategia-editorial.md"
---

# **02  Primero entender el problema, después elegir la tecnología**

Durante años probamos decenas de sistemas operativos. Distintas distribuciones de Linux, Windows, macOS, entornos minimalistas y configuraciones que ya exigían bastante más trabajo. Lo hacíamos por curiosidad. Queríamos ver cómo estaba pensado cada sistema y qué se volvía más fácil o más difícil al usarlo.

Con el tiempo, esa curiosidad se volvió una forma de elegir. Una herramienta podía resolver muy bien el problema para el que había sido diseñada y exigir demasiado trabajo en otro contexto. Para decidir si convenía usarla, hacía falta entender qué queríamos hacer y con qué restricciones.

En LeftRight Systems trabajamos con esa misma lógica. Cuando una empresa quiere incorporar inteligencia artificial, empezamos por revisar cómo funciona el proceso que quiere mejorar, qué datos tiene a mano el equipo y qué decisiones requieren intervención humana. Eso nos permite evaluar qué conviene integrar, qué habría que construir y qué se puede resolver con las herramientas que ya existen.

## **Una respuesta que tarda demasiado**

Pensemos en un equipo comercial que quiere un agente de IA para responder consultas más rápido. Un cliente escribe para preguntar si sigue vigente el precio que le cotizaron la semana anterior y si todavía hay stock. La persona que recibe el correo abre el CRM para buscar la cotización, verifica la disponibilidad en una planilla y le escribe a su responsable para confirmar si puede mantener el descuento. Después espera. Cuando llega la confirmación, responde.

Si nos muestran solo el correo, es fácil imaginar un asistente que redacte la respuesta. Cuando recorremos el proceso completo, aparecen tres trabajos distintos. Hay que encontrar información, tomar una decisión comercial y comunicarla. Para elegir dónde intervenir, revisaríamos algunas consultas recientes con el equipo. ¿Cuánto tiempo lleva reunir los datos? ¿Cuánto queda pendiente la aprobación? ¿Qué tienen en común las consultas que se resuelven en el momento?

La diferencia importa. Si el equipo pasa buena parte del día buscando datos en distintos sistemas, reunirlos puede ahorrar trabajo. Si el cliente espera porque el descuento sigue pendiente de aprobación, el tiempo de respuesta depende de cómo se toma esa decisión.

## **Qué conviene implementar**

Si el equipo ya tiene una política clara para mantener precios y descuentos, una automatización tradicional puede aplicar esa regla en el CRM y derivar las excepciones a quien corresponda. Si cada excepción requiere evaluar el margen o el acuerdo con el cliente, la mejora puede estar en cómo se pide la aprobación. Quien decide podría recibir la cotización, el descuento y su motivo juntos, sin tener que reconstruir el caso desde varios mensajes.

También puede tener sentido integrar una solución existente. Si la cotización está en el CRM y el stock en el sistema de inventario, mostrar ambos en el mismo lugar puede ahorrar varias consultas por pedido. Y si, con los datos disponibles, el equipo todavía dedica mucho tiempo a interpretar correos y redactar respuestas, podemos probar un asistente que trabaje dentro de ese flujo. Por ejemplo, podría preparar un borrador para un correo que combina una consulta por precio, una entrega parcial y un cambio en la fecha de entrega. El equipo revisaría el borrador y decidiría qué enviar.

Construir algo a medida tiene sentido cuando las herramientas disponibles quedan cortas frente a un requisito concreto. En este caso, podría ser necesario consultar condiciones propias de cada cliente, respetar los permisos del CRM y dejar registro de qué datos se usaron para preparar una respuesta. Esos requisitos inciden tanto en el desarrollo como en quién va a mantener el sistema una vez que esté en producción.

## **Cómo saber si el cambio funcionó**

Empezaríamos por un tipo de consulta que se repita, como los pedidos para confirmar una cotización. Si el objetivo es que el cliente reciba antes una respuesta, mediríamos cuánto tiempo transcurre desde que llega la consulta hasta que se resuelve. Si el objetivo es liberar tiempo del equipo, miraríamos cuánto trabajo manual requiere cada caso.

La prueba depende del cambio elegido. Si ajustamos el circuito de aprobación, revisaríamos cuánto tiempo quedan pendientes las solicitudes y con qué frecuencia hay que pedir información adicional. Si probamos un asistente, verificaríamos cuántos borradores se pueden usar con cambios menores y si el precio, la vigencia y la disponibilidad coinciden con los datos de origen. Esa revisión, junto con el costo de mantener la solución, nos permite decidir si conviene extenderla a otras consultas.

Si hay un proceso en tu operación que sigue acumulando demoras a pesar de las herramientas que ya usa el equipo, [contanos el caso por email](mailto:info@leftright.systems?subject=Workshop%20de%20oportunidades). Podemos empezar por un caso reciente, recorrer cómo se resolvió y ver qué cambio conviene evaluar primero.

# \#InteligenciaArtificial \#ConsultoriaIA \#Tecnologia \#Sistemas \#ImplementacionIA
