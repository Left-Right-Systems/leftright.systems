---
title: "Tu dashboard muestra qué pasó. ¿La IA puede explicar por qué?"
language: "es-AR"
status: "draft-recovered"
source: "../../source/Left-Right-Systems-Estrategia-editorial.md"
---

# **03  Tu dashboard muestra qué pasó. ¿La IA puede explicar por qué?**

# La conversión bajó del 4% al 3,2%. Ayer tocamos el checkout. Tuvo algo que ver?

# En este ejemplo, de cada 100 visitas desde el celular compraron 2, y de cada 100 desde la computadora compraron 6\. Esas proporciones se mantuvieron. Lo que cambió fue que una parte mayor de las visitas llegó desde el celular. Por eso bajó el porcentaje general de visitas que terminó en compra.

# La IA puede ayudarnos a plantear preguntas y preparar las consultas. El equipo verifica que las compras estén bien registradas y decide qué investigar. Si quiere saber si el cambio en el checkout afectó las compras, puede diseñar una prueba para medirlo.

# Si tu dashboard muestra una caída y cuesta saber dónde buscar, podemos revisar cómo se calcula la conversión, preparar los datos para comparar períodos e integrar una ayuda con IA que muestre de dónde sale cada respuesta.

\#DataAnalytics \#CalidadDeDatos \#IAAplicada \#DataQuality \#BusinessIntelligence

**Cómo usar un dashboard**

La caída del 4% al 3,2% nos da un punto de partida. Antes de buscar una explicación, conviene ver qué estamos contando. En este ejemplo, una sesión cuenta como convertida si registra al menos una compra confirmada. Si durante la misma sesión se hacen dos compras, esa sesión cuenta una sola vez. Para calcular el porcentaje, tomamos todas las sesiones incluidas en el informe, hayan terminado en compra o no.

Después podemos mirar en qué paso del *funnel* la gente deja de avanzar o separar los resultados por dispositivo y canal. Un canal agrupa las visitas según cómo llegaron al sitio. Por ejemplo, desde anuncios de búsqueda, resultados de búsqueda sin pagar o enlaces en correos de una campaña.

Cada informe tiene sus propias reglas. En la exploración de *funnels* de GA4, si alguien inicia el recorrido desde el celular y completa los demás pasos desde una computadora, el desglose por dispositivo atribuye ese recorrido al celular. Importa tenerlo presente antes de interpretar una caída como un problema del checkout en el celular. [Google Analytics, *Funnel exploration*](https://support.google.com/analytics/answer/9327974)

Si dos informes dan cifras distintas, podemos revisar qué cuenta cada uno y acordar cómo medir la conversión. Si coinciden en la caída, podemos abrir el dato por paso, canal y dispositivo para ubicar dónde seguir.

## **Qué le podemos preguntar a la IA**

# Supongamos que ya acordamos cómo medir la conversión. Podemos preguntar "Bajó la conversión en el celular o aumentó la proporción de visitas desde ese dispositivo?". Para responder, necesitamos comparar cuántas sesiones hubo en cada dispositivo y cuántas terminaron en compra en cada período.

# A partir de ahí pueden aparecer otras preguntas. Si el checkout genera dudas, podemos revisar si aumentaron los errores al pagar. Si sospechamos que cambió la medición, podemos buscar pedidos confirmados que no aparecen en analítica. La IA puede ayudarnos a convertir cada duda en una comparación concreta.

# *Data Formulator 2*, presentado en CHI 2025, es un ejemplo de cómo combinar lenguaje natural y controles gráficos para explorar datos. El estudio documenta cómo ocho participantes usaron la herramienta para transformar datos y probar distintas visualizaciones. [Microsoft Research, *Data Formulator 2*](https://www.microsoft.com/en-us/research/publication/data-formulator-2-iteratively-creating-rich-visualizations-with-ai/)

# Si el equipo tiene varias explicaciones posibles para la caída, podemos preparar una consulta para cada una y revisar qué datos harían falta para comprobarla.

## **Cómo integrar esa ayuda en el trabajo del equipo**

# Un dashboard suele estar armado para responder preguntas que el equipo ya conoce. Qué pasa cuando alguien quiere saber si la caída se concentra en las visitas desde anuncios de búsqueda en el celular? Tal vez el tablero muestre ambos desgloses por separado. Para cruzarlos, alguien tiene que preparar otra consulta o pedirle a analítica que la arme.

# Podemos integrar una ayuda que reciba esa pregunta tal como la haría el equipo. La herramienta usa la definición de conversión que ya acordamos y prepara una consulta de solo lectura sobre las fuentes habilitadas. Si "la semana pasada" puede referirse a fechas distintas, puede mostrar qué período está usando o pedir que lo aclaremos.

# La respuesta puede incluir el resultado, las fechas, los filtros y la consulta utilizada. Así, si el equipo quiere comprobar el número o repetir el análisis con otro canal, tiene a mano lo que necesita.

# Si cada pregunta nueva termina en un pedido de informe, podemos incorporar esa ayuda para las consultas más habituales y comprobar si le ahorra tiempo al equipo, incluida la revisión.

## **Cómo bajó del 4% al 3,2%**

# Tomemos dos períodos hipotéticos con 10.000 sesiones cada uno. En el primero hubo 5.000 sesiones desde el celular y 5.000 desde la computadora. Terminaron en compra 100 desde el celular y 300 desde la computadora. En total fueron 400 de 10.000, es decir, un 4%.

# En el segundo período hubo 7.000 sesiones desde el celular y 3.000 desde la computadora. Terminaron en compra 140 y 180, respectivamente. En total fueron 320 de 10.000, un 3,2%.

# En ambos períodos, el 2% de las sesiones desde el celular terminó en compra y el 6% de las sesiones desde la computadora también. El porcentaje general bajó porque el celular, que tenía la tasa más baja, pasó de representar la mitad de las visitas a representar el 70%.

# Si una caída del total lleva al equipo a sospechar del checkout, podemos revisar cuántas visitas llegaron desde cada dispositivo y qué porcentaje compró. En este caso, eso lleva a una pregunta más concreta: qué cambió en el origen de las visitas?

## **Quién verifica la explicación y quién decide**

# Una consulta puede ejecutarse y devolver cifras razonables aunque esté contando mal. Si vinculamos cada pedido con sus productos y después contamos las filas, un pedido de tres productos puede aparecer tres veces. La IA puede dar una explicación convincente basada en ese resultado.

# En *Spider 2.0*, presentado en ICLR 2025, los autores del estudio desarrollaron **Spider-Agent**. Es un programa que permite a un modelo consultar la estructura de una base de datos, escribir SQL, ejecutarlo y revisar el resultado para seguir trabajando. En una de las pruebas, el programa usó **o1-preview, un modelo de OpenAI**, y resolvió el **21,36%** de las tareas de la evaluación principal. La cifra corresponde a esa combinación de programa y modelo, en ese conjunto de tareas. [Lei et al., *Spider 2.0*, sección 4 y tabla 6](https://hub.hku.hk/bitstream/10722/370650/1/content.pdf) · [OpenAI, presentación de o1-preview](https://openai.com/index/introducing-openai-o1-preview/)

# En nuestro ejemplo, analítica puede reproducir la consulta y verificar qué se contó. Ingeniería puede cotejar los eventos de compra con los pedidos confirmados. Con esos datos, producto decide si investigar una campaña, revisar el checkout o preparar un experimento.

# Si cuesta comprobar una respuesta, podemos hacer que la herramienta muestre la consulta y las fuentes que usó. El equipo puede revisar la cuenta antes de tomar una decisión.

## **Entonces, qué sabemos? IA en la toma de decisiones**

# La comparación por dispositivo explica cómo se llegó al 3,2%. Para saber por qué aumentó la proporción de visitas desde el celular, habría que investigar qué cambió en esos días. Por ejemplo, si empezó una campaña que atrajo más visitas desde ese dispositivo.

# Si queremos medir el efecto del checkout nuevo sobre las compras, podemos diseñar una prueba A/B cuando sea viable. Asignamos al azar una versión a cada persona elegible, procuramos que vea la misma cuando vuelve y definimos de antemano qué vamos a medir y durante cuánto tiempo. Así podemos estimar el efecto del cambio en las condiciones de la prueba. [Kohavi et al., *Practical Guide to Controlled Experiments on the Web*](https://ai.stanford.edu/~ronnyk/GuideControlledExperiments.pdf)

# Si el equipo tiene que decidir si revierte el despliegue, podemos revisar qué más cambió en esos días y definir qué evidencia falta para tomar esa decisión.

## **Cómo medimos si la ayuda sirve**

# De la guía de calidad de datos de GOV.UK tomamos tres preguntas. Tenemos todos los registros que esperamos? Los datos coinciden entre fuentes cuando representan lo mismo? Están actualizados para el período que queremos analizar? La guía llama a estos criterios completitud, consistencia y actualidad. [GOV.UK, *The Government Data Quality Framework*](https://www.gov.uk/government/publications/the-government-data-quality-framework/the-government-data-quality-framework)

# Aplicado al checkout, si todavía faltan eventos de compra del último día, esperamos a que termine la carga antes de comparar. Si cambió lo que se registra como compra, revisamos si la misma definición se puede aplicar a ambos períodos. Y si analítica muestra menos compras que el sistema de pedidos, cotejamos los registros para entender cuáles faltan y por qué.

# Después probamos la ayuda con preguntas que el equipo ya investigó. Medimos cuánto tarda en llegar a una explicación revisada, cuántos resultados puede reproducir y cuántas respuestas tiene que corregir. También incluimos preguntas para las que faltan datos, para ver si la ayuda identifica qué información necesita.

# Si la métrica cambia según la fuente, podemos corregir el registro y acordar una definición. Si verificar las respuestas lleva tanto como hacer el análisis, podemos revisar qué preguntas están generando ese trabajo y ajustar la ayuda antes de ampliarla.

## **Cómo podemos ayudarte**

* # **La misma métrica da distinto según quién la calcula.** Revisamos cómo se registran los datos y acordamos qué cuenta como conversión.

* # **El dashboard muestra una caída y cuesta ubicar qué cambió.** Preparamos los desgloses y las consultas para investigar por paso, dispositivo o canal.

* # **Cada pregunta nueva requiere un informe.** Integramos asistencia en lenguaje natural sobre tus datos y evaluamos si el equipo llega antes a una explicación que pueda comprobar.

# Si hay una métrica que tu equipo todavía no puede explicar, podemos revisar el último cambio y definir qué conviene medir o construir primero.

# 

#
