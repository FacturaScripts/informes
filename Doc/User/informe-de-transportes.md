El informe de transporte genera el listado de productos y cantidades que hay que cargar para los albaranes o facturas de clientes de un día. Se puede acotar por almacén y por transportista, y se descarga en PDF, CSV o Excel.

## 📋 Dónde está el informe

Ve al **menú Informes** (1) → **Transporte** (2).

![Menú Informes con la opción Transporte](../Assets/informe-de-transportes/01-menu-transporte.png)

## ✅ Generar el listado

1. En **Documento** (1) elige **Albaranes de clientes** o **Facturas de clientes**.
2. En **Fecha** (2) indica el día. Solo se incluyen los documentos con exactamente esa fecha; por defecto es la de hoy.
3. Si quieres, elige un **Almacén** (3) para ver solo sus documentos.
4. Si quieres, elige un **Transportista** (4) para ver solo los documentos asignados a esa agencia.
5. En **Formato** (5) elige **PDF**, **CSV** o **XLS**.
6. Pulsa **Mostrar** (6).

![Formulario del informe de transporte con las marcas de cada paso](../Assets/informe-de-transportes/02-formulario.png)

Se genera un archivo con una fila por producto y las columnas `cantidad` (total), `codigo` (de los documentos en los que aparece, separados por comas), `descripcion` y `referencia`, en ese orden y con esos nombres, sin traducir. Las líneas sin referencia se agrupan en una sola fila con la referencia vacía. Entran todos los documentos de esa fecha exacta, sin importar su estado ni la empresa. El archivo se llama «Transportistas AlbaranCliente» (o FacturaCliente) más la fecha. El PDF lleva primero una tabla con el nombre del informe y la fecha; en CSV y XLS esa información va al final.

Si no hay documentos con esos filtros, o hay documentos pero sin líneas, el programa muestra el aviso **Sin datos** y no genera ningún archivo.

## Ver también

- [Desglose de compras y ventas](desglose-de-compras-y-ventas.md)
