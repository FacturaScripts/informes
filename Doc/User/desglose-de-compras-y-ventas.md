El informe de desgloses muestra las ventas o las compras de un periodo repartidas por cliente (o proveedor), producto y mes, con las unidades, el neto y la lista de documentos. Sirve para ver qué compra cada cliente, o qué se compra a cada proveedor, mes a mes. Se puede ver en pantalla o descargar en Excel o PDF.

## 📋 Dónde está el informe

Ve al **menú Informes** (1) → **Desgloses** (2).

![Menú Informes con la opción Desgloses](../Assets/desglose-de-compras-y-ventas/01-menu-desgloses.png)

## ✅ Obtener un desglose de ventas

1. Indica el periodo en **Desde** (1) y **Hasta**. Por defecto salen el 1 de enero y el 31 de diciembre del año en curso.
2. Elige la **Empresa**. El informe solo incluye documentos de la empresa seleccionada.
3. Si quieres acotar el resultado, usa los filtros comunes: **Almacén**, **Serie**, **Forma de pago**, **Divisa**, **Agente**, **Producto/Variante** y **Familia**. Para quitar un producto o variante ya elegido, pulsa la **×** que hay a su lado.
4. Deja activa la pestaña **Ventas** (2). Aquí puedes filtrar además por **País**, **Provincia**, **Importe mínimo**, **Cliente**, **Dirección de facturación** y **Dirección de envío**.
5. En **Tipo** (3) elige **Facturas** o **Albaranes**.
6. En **Formato** (4) elige **Pantalla**, **Excel** o **PDF**.
7. Pulsa **Mostrar** (5).

![Formulario del informe de desgloses con las marcas de cada paso](../Assets/desglose-de-compras-y-ventas/02-formulario.png)

## 📊 Leer el resultado en pantalla

Debajo del formulario aparecen tres pestañas.

- **Unidades** (1): por cada cliente, sus productos con las unidades de cada mes del año y el total.
- **Neto** (2): el neto de cada cliente mes a mes, con el total.
- **Facturas** (3): la lista de documentos con su código, el cliente, la fecha y el total. Si en **Tipo** elegiste **Albaranes**, esta pestaña se llama **Albaranes**.

![Pestañas Unidades, Neto y Facturas del resultado](../Assets/desglose-de-compras-y-ventas/03-unidades.png)

En las tablas, el cliente y el producto son enlaces a su ficha. Cada fila corresponde a un año, así que si el periodo abarca varios años, el mismo cliente aparece una vez por año.

![Pestaña Neto con el importe de cada cliente por mes](../Assets/desglose-de-compras-y-ventas/04-neto.png)

Si no hay documentos que cumplan los filtros, la pestaña muestra el aviso **Sin datos**.

## 🛒 Obtener un desglose de compras

Pulsa la pestaña **Compras** (1), situada encima de las opciones de ventas. En ella puedes filtrar por **Proveedor** e **Importe mínimo**; los filtros comunes de arriba siguen valiendo. Elige **Tipo** y **Formato** y pulsa **Mostrar**, igual que en ventas.

![Formulario con la pestaña Compras marcada](../Assets/desglose-de-compras-y-ventas/05-compras.png)

El resultado se agrupa por proveedor, producto y mes, con las mismas pestañas.

![Pestaña Unidades del desglose de compras](../Assets/desglose-de-compras-y-ventas/06-resultado-compras.png)

⚠️ En las tablas de compras la primera columna se sigue titulando **Cliente**, aunque contiene el nombre del proveedor. Además, en la pestaña de documentos de compras la columna del nombre sale vacía.

## 📤 Descargar en Excel o PDF

Con **Formato** en **Excel** o **PDF**, al pulsar **Mostrar** se genera el archivo con los datos del informe y una tabla con los filtros aplicados.

## Ver también

- [Informe de productos](informe-de-productos.md)
- [Informe de clientes](informe-de-clientes.md)
