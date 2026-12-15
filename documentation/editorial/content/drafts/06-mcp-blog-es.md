---
title: "MCP: cómo conectar herramientas de IA de forma segura"
language: "es-AR"
status: "draft-recovered-pending-license-validation"
source: "../../source/Left-Right-Systems-Estrategia-editorial.md"
---

# **03  MCP: cómo conectar herramientas de IA de forma segura**

Vimos el mismo problema en varias empresas. Conectar un asistente de IA a las herramientas del negocio era posible. Lo que quedaba por resolver era qué datos podía usar, qué cambios podía proponer y quién tenía que aprobarlos.

Imaginá que le pedís al asistente del backoffice un archivo con los pedidos atrasados para enviárselo a un proveedor. Qué pasa si incluye domicilios de clientes o notas internas que la empresa prohíbe compartir? La aplicación tiene que controlar qué información sale, incluso si alguien aprueba el envío.

Por eso hicimos **`mcp-tool-control` y lo publicamos para que cualquier equipo pueda usarlo gratis**. El proyecto muestra cómo separar lo que el asistente propone, lo que una persona autorizada aprueba y lo que el servidor ejecuta. El ejemplo funciona con archivos locales y el código está disponible para revisar, probar y adaptar. [Ver `mcp-tool-control` en GitLab](https://gitlab.com/martinrosbier/mcp-tool-control)

\#ModelContextProtocol \#OpenSource \#SeguridadDeIA \#AISecurity

### **Qué conecta MCP**

MCP, o *Model Context Protocol*, define cómo se conecta una aplicación de IA con servidores que le ofrecen herramientas, datos de contexto y plantillas reutilizables. El *host* es la aplicación donde usás el asistente. El cliente MCP es la parte de esa aplicación que se comunica con el servidor.

En el backoffice, una **herramienta** podría buscar pedidos atrasados o preparar un archivo. Un **recurso** podría ser un documento con la política de intercambio de datos. Una **plantilla** podría servir para preparar el informe semanal con un formato acordado. La aplicación descubre qué ofrece el servidor y le pide la operación que necesita. El servidor aplica los controles de acceso cuando recibe la solicitud. [MCP, arquitectura](https://modelcontextprotocol.io/docs/learn/architecture) · [MCP, especificación de herramientas](https://modelcontextprotocol.io/specification/2025-11-25/server/tools)

Si ya tenés una API, podés exponer por MCP las operaciones puntuales que necesita el asistente y hacer que cada llamada respete los permisos de la aplicación.

### **Qué puede leer el asistente y qué puede compartir**

Para preparar el informe de atrasos, probablemente alcance con el número de pedido, la fecha prevista y el estado. Si la herramienta devuelve también el domicilio y las notas internas, esos datos ya entraron al contexto del asistente antes de que alguien revise el correo. El primer control está en la consulta. Qué pedidos puede ver esa persona y qué campos necesita para el informe?

El envío tiene sus propias reglas. Si la política permite compartir el archivo con ese proveedor, la aplicación puede mostrar el contenido y el destinatario para que una persona autorizada revise la operación. Si el archivo contiene datos que la empresa prohíbe compartir, el sistema tiene que bloquear el envío. En una conexión MCP por HTTP, el protocolo contempla la autorización en el transporte. Las reglas de la empresa sobre datos y destinatarios se implementan en la integración. [MCP, autorización](https://modelcontextprotocol.io/specification/2025-11-25/basic/authorization)

Si una herramienta devuelve más información de la necesaria, podés acotar los campos en la consulta. Si esa información va a salir de la empresa, podés aplicar controles adicionales antes del envío.

### **Cómo se aprueba un cambio concreto**

Para una operación que requiere aprobación, podemos guardar un plan. En el ejemplo del correo, ese plan identificaría el archivo exacto y su destinatario. La aplicación muestra ambos a la persona autorizada y registra su decisión por un canal que controla. Cuando el asistente pide ejecutar el plan, el servidor comprueba que la aprobación corresponde a esa propuesta.

En un cambio de archivo, también importa si alguien lo editó entre la revisión y la escritura. Si aprobaste cambiar un valor de 30 a 60 y otra persona modificó el archivo mientras tanto, el servidor puede rechazar el plan y pedir uno nuevo. El identificador que recibe el asistente sirve para encontrar la propuesta. La aprobación se registra por separado.

Si hoy la confirmación depende de que el asistente se acuerde de preguntar, podés llevarla a la aplicación y hacer que el servidor compruebe si la operación está aprobada antes de ejecutarla. Ese es el problema que quisimos resolver en el proyecto.

### **Qué vas a encontrar en `mcp-tool-control`**

Lo publicamos como **código abierto** para que puedas revisar cómo está hecho, usarlo y adaptarlo bajo los términos de su licencia. Está escrito en **TypeScript**, un lenguaje que agrega tipos a JavaScript y permite detectar ciertos errores antes de ejecutar el programa. [Repositorio público](https://gitlab.com/martinrosbier/mcp-tool-control) · [Qué significa código abierto](https://opensource.org/osd) · [TypeScript](https://www.typescriptlang.org/)

El proyecto usa archivos locales para mostrar el flujo con tres herramientas:

* **`inspect-text`** devuelve información sobre la estructura del texto recibido sin repetir su contenido.  
* **`plan-changes`** comprueba que los archivos estén dentro de la carpeta permitida y guarda un plan temporal con los cambios y el estado de esos archivos.  
* **`apply-changes`** verifica que ese plan exacto haya sido aprobado y que los archivos sigan en el estado esperado antes de escribir. La aprobación se puede usar una sola vez.

El servidor básico permite inspeccionar texto y preparar planes. Para probar el flujo completo, el paquete incluye un host de ejemplo que recibe la aprobación humana directamente en la terminal, por fuera del canal MCP. Podés probar qué pasa cuando falta la aprobación, cuando el archivo cambia después de revisarlo o cuando se intenta reutilizar una aprobación. [Documentación del paquete publicado](https://socket.dev/npm/package/mcp-tool-control)

### **Cómo llevarlo a tu integración**

El ejemplo trabaja sobre una carpeta permitida y guarda planes temporales en memoria. Si querés aplicar el mismo esquema a un backoffice o a un servicio de correo, vas a tener que definir qué puede consultar cada usuario, quién puede aprobar y qué registro queda de cada operación. En el caso del proveedor, también importa qué datos pueden salir de la empresa y a qué destinatarios. [Documentación del paquete publicado](https://socket.dev/npm/package/mcp-tool-control) · [MCP, autorización](https://modelcontextprotocol.io/specification/2025-11-25/basic/authorization)

Dejamos el proyecto disponible para que puedas empezar por una operación y probar el flujo con algo concreto. Si estás armando una integración, podés usarlo como punto de partida. Si ya tenés una en funcionamiento, podemos revisar juntos qué datos entrega, dónde se aprueba cada cambio y qué comprueba el servidor antes de ejecutarlo. [Ver el código y probar `mcp-tool-control`](https://gitlab.com/martinrosbier/mcp-tool-control)

#
