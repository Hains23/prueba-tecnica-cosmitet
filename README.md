# PRUEBA TÉCNICA COSMITET - Aplicación SIIFA

Esta aplicación permite ver facturas y crear un seguimiento o glosa de forma sencilla desde una interfaz web.

## ¿Cómo funciona la aplicación?

1. Cuando abres la aplicación, el sistema inicia la sesión y prepara todo lo necesario para trabajar.
2. Luego intenta entrar a la API de SIIFA para obtener un token de acceso.
3. Con ese token, consulta las facturas disponibles.
4. Muestra una pantalla donde puedes elegir una factura y crear un seguimiento o glosa.
5. Si envías el formulario, la aplicación envía esa información a la API y muestra el resultado.

## Estructura del proyecto

- [webservice/SIIFA/index.php](webservice/SIIFA/index.php): es el punto de entrada de la aplicación.
- [webservice/SIIFA/controller/SIIFAController.php](webservice/SIIFA/controller/SIIFAController.php): organiza la lógica principal.
- [webservice/SIIFA/models/SIIFA.php](webservice/SIIFA/models/SIIFA.php): se encarga de conversar con la API.
- [webservice/SIIFA/views/SIIFAView.php](webservice/SIIFA/views/SIIFAView.php): muestra la pantalla al usuario.

## ¿Cómo ejecutarla?

1. Abre la carpeta del proyecto en un servidor local con PHP.
2. Entra a la siguiente URL:
   - http://localhost:8000/index.php
3. Si todo está bien, verás la pantalla para trabajar con las facturas y las glosas.

## Nota importante

La aplicación ya estaba presentando un problema de carga porque una ruta estaba mal escrita. Ese detalle ya fue corregido, así que ahora el flujo puede iniciarse correctamente desde el punto de entrada.

## Verificación realizada

Se validó que los archivos PHP no tienen errores de sintaxis y se corrigió el problema de carga del script. Sin embargo, el funcionamiento completo también depende de que la API de SIIFA responda correctamente con las credenciales configuradas.

