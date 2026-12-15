---
title: "Testing con IA: cómo reducir esfuerzo sin perder control"
language: "es-AR"
status: "draft-recovered"
source: "../../source/Left-Right-Systems-Estrategia-editorial.md"
---

# **05  Testing con IA: cómo reducir esfuerzo sin perder control**

Hasta ayer, una solicitud de compra de \$100.000 necesitaba aprobación. Con la nueva regla, solo la necesitan las que superan ese monto. Una solicitud de \$99.999 sigue registrándose directamente y una de \$100.001 sigue necesitando aprobación. **El único importe que cambia de comportamiento es \$100.000.** Si las pruebas solo cubren los valores de arriba y de abajo, pueden pasar todas aunque el sistema siga aplicando la regla anterior.

La IA puede señalar ese caso y preparar un borrador de la prueba. El equipo confirma qué debe pasar con el importe exacto y deja ese criterio escrito en el código. A partir de ahí, la prueba compara el estado de la solicitud con el resultado esperado cada vez que cambia la aplicación.

Si cada cambio de reglas obliga a revisar decenas de pruebas, podemos identificar cuáles protegen el proceso y medir cuánto trabajo lleva escribirlas, revisarlas y actualizarlas cuando cambia el formulario.

\#TestAutomation \#SoftwareTesting \#Playwright

### **Qué encarece probar un formulario complejo**

En este ejemplo, una persona prepara una solicitud de compra y la envía desde un backoffice. Según el importe, la solicitud queda registrada directamente o pasa a "Pendiente de aprobación". A partir de ahí, también importa quién intenta aprobarla. La persona que la creó puede consultar el estado. Para aprobarla, hace falta el permiso correspondiente.

Si probamos todas las combinaciones desde el navegador, cada prueba tiene que iniciar sesión, cargar los datos y enviar la solicitud. Algunas también tienen que entrar con otra cuenta. Si cambiamos un campo obligatorio, hay que actualizar todos los casos que pasan por esa pantalla, incluso si lo único que queríamos comprobar era el estado de una solicitud por \$100.000. Y si todas las pruebas fallan al cargar los datos iniciales, todavía queda por saber qué reglas funcionan.

Si muchas pruebas repiten el mismo recorrido, podemos comprobar los importes y permisos cerca de la lógica que los aplica. Las pruebas en el navegador quedan para los recorridos donde importa ver qué puede hacer cada persona y qué le muestra la aplicación.

### **Qué trabajo podemos darle a la IA**

Podemos empezar pasándole el cambio de requisito y pidiéndole que proponga casos para revisar. Para el umbral de \$100.000, nos interesa cubrir tres importes: \$99.999, \$100.000 y \$100.001.

Una vez que acordamos esos casos, podemos pedirle que revise las pruebas existentes. Tal vez encuentre una que todavía espera una aprobación para el importe exacto. Con ese diagnóstico, puede preparar un borrador del cambio para que el equipo lo revise junto al resto del código.

La revisión también sirve para encontrar preguntas que el requisito dejó abiertas. Si alguien edita una solicitud después de enviarla y el nuevo importe supera el umbral, tiene que pasar a aprobación? La IA puede plantear la pregunta. El criterio tiene que acordarlo el equipo que conoce el proceso de compras.

En un estudio de Meta sobre **86 componentes Kotlin de Instagram**, el **57%** de las clases de prueba obtuvo al menos un caso nuevo que compiló y pasó de forma estable. El **25%** obtuvo al menos un caso que, además, aumentó la cobertura de líneas. Eran pruebas unitarias. Si queremos saber si la IA ahorra trabajo al escribir pruebas de navegador para nuestro formulario, podemos comparar cuánto tarda el equipo en dejar un caso listo con y sin asistencia. En ambos casos contamos el tiempo de revisión y corrección, además del tiempo de escritura. [Alshahwan et al., *Automated Unit Test Improvement using Large Language Models at Meta*](https://arxiv.org/html/2402.09171v1)

Si cuesta saber qué actualizar después de un cambio, podemos usar la IA para preparar un borrador vinculado al requisito y revisar los casos antes de incorporarlos.

### **Qué comprobamos en cada tipo de prueba**

En una prueba de la regla de negocio, podemos verificar qué estado corresponde a los tres importes. En una prueba de la API, podemos crear una solicitud pendiente e intentar aprobarla con una cuenta que carece del permiso. Esperamos que el servidor rechace la operación y que el estado siga igual. En una prueba de navegador, podemos comprobar el recorrido completo. Una persona envía una solicitud por encima del umbral y otra, con el permiso correspondiente, la encuentra y la aprueba.

Para automatizar ese último recorrido usamos una herramienta que abre un navegador, interactúa con la aplicación y comprueba qué aparece en pantalla. **Playwright es una de las opciones**. Por ejemplo, puede completar el formulario, hacer clic en "Enviar" y verificar que la solicitud aparezca como "Pendiente de aprobación". [Playwright, documentación](https://playwright.dev/docs/intro)

Si varios fallos muestran el mismo síntoma y cuesta saber dónde buscar, podemos separar las pruebas por lo que comprueban. Un problema con el importe exacto apunta a la regla. Una aprobación sin permiso apunta al servidor. Una solicitud que queda pendiente pero nunca aparece para quien debe aprobarla apunta al recorrido en la aplicación.

### **Cómo hacemos que el resultado esperado se pueda verificar**

El equipo puede acordar que una solicitud válida de \$100.000 quede en "Registrada" y que una de \$100.001 quede en "Pendiente de aprobación". Un mensaje que diga "Solicitud recibida" puede aparecer en los dos casos. Si la prueba solo busca ese mensaje, queda sin comprobar qué pasó con la aprobación.

En el navegador podemos esperar hasta que aparezca el estado exacto. Cada prueba usa su propia solicitud para que otra ejecución pueda correr en paralelo sin modificarla. Después, la integración continua ejecuta las pruebas cuando se propone un cambio de código. El borrador puede haberlo escrito la IA. Cada ejecución se resuelve comparando lo que hizo la aplicación con el resultado que aprobó el equipo. [Playwright, aserciones](https://playwright.dev/docs/test-assertions) · [Playwright, buenas prácticas](https://playwright.dev/docs/best-practices) · [Playwright, integración continua](https://playwright.dev/docs/ci)

Si una prueba pasa con cualquiera de los dos estados, podemos cambiar la comprobación para que solo pase cuando la solicitud queda en el estado acordado.

### **Qué significa que una prueba falle o pase**

Si una prueba falla y pasa al repetirla, herramientas como Playwright la marcan como intermitente. El reporte de ejecución ayuda a ver si falló la aplicación o si, por ejemplo, dos pruebas usaron la misma solicitud. [Playwright, reintentos](https://playwright.dev/docs/test-retries)

También podemos comprobar que una prueba en verde detecte el error que queremos evitar. Si cambiamos temporalmente la regla de "más de \$100.000" a "desde \$100.000", la prueba del importe exacto tiene que fallar. Si sigue pasando, podemos revisar qué resultado está comprobando.

### **Cómo medimos cobertura y mantenimiento**

Empezaría por las reglas que queremos proteger. Tenemos una prueba para el importe exacto? Para cada permiso de aprobación? Para verificar en qué estado queda una solicitud después de un intento rechazado? Esa lista permite ver qué casos agrega la IA. El porcentaje de líneas ejecutadas sirve como otra señal, pero una prueba puede ejecutar la línea que compara dos importes sin probar el valor exacto del límite.

Para medir el esfuerzo, compararía cambios de alcance similar con y sin asistencia. Contaría el tiempo de preparar el caso, escribir o generar el borrador, revisarlo, corregirlo y dejarlo estable en integración continua. Cuando llegue el próximo cambio de reglas, miraría cuántas pruebas hay que actualizar y cuánto trabajo lleva. Así podemos ver si el ahorro de la primera versión se sostiene cuando cambia el formulario.

Si la herramienta genera muchas pruebas y cuesta saber cuáles aportan, podemos revisar cuántas reglas antes descubiertas quedaron probadas, cuántos borradores hubo que corregir y cuánto costó actualizarlos después.

### **Por dónde empezar**

Si hay un proceso que el equipo todavía revisa a mano cada vez que cambia una regla, podemos empezar por ahí. Elegimos un recorrido, acordamos qué resultado tiene que comprobar cada prueba y vemos qué parte del trabajo conviene automatizar. Con ese primer cambio ya podemos medir cuánto lleva preparar las pruebas y si detectan la regresión que queríamos evitar.
