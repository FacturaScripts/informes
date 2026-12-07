El informe de productos muestra, para cada producto, las unidades vendidas o compradas, el precio medio, el coste y el beneficio por unidad, y el stock. Cada pestaña toma los datos de un tipo de documento: albaranes y facturas, de compra y de venta. El informe es de solo lectura.

## 📋 Dónde está el informe

Ve al **menú Informes** (1) → **Productos** (2).

![Menú Informes con la opción Productos](../Assets/informe-de-productos/01-menu-productos.png)

## ✅ Elegir qué documentos se analizan

La pantalla tiene una pestaña por tipo de documento: **Albaranes de proveedores**, **Facturas de proveedores**, **Albaranes de clientes** y **Facturas de clientes**.

1. Pulsa la pestaña del tipo de documento (1).
2. Si buscas un producto, escribe en **Buscar** (2) su referencia o su descripción.
3. Para acotar más, pulsa **Filtros** (3).
4. Cambia el orden desde el botón de orden (por ejemplo **Cant. vendida**) o pulsando las cabeceras de las columnas (4) que llevan flechas.

![Informe de productos con la pestaña, el buscador, los filtros y las columnas marcados](../Assets/informe-de-productos/02-facturas-de-clientes.png)

## 📊 Qué muestra cada columna

En las pestañas de ventas:

- **Referencia**, **Descripción**, **Fabricante** y **Familia** del producto.
- **Stock**: existencias del producto en el almacén del documento. Hay una fila por producto y almacén, así que un mismo producto puede repetirse. La columna **Almacén** se oculta si hay dos almacenes o menos.
- **Cant. vendida**: unidades vendidas.
- **Precio venta unit.**: precio medio de venta por unidad, con los descuentos globales del documento aplicados.
- **Precio de coste**: coste de la variante en su ficha.
- **Beneficio unit.**: precio medio de venta menos ese coste.

Por defecto, el listado se ordena de mayor a menor cantidad. Las dos pestañas de compras (albaranes y facturas de proveedores) muestran **Cant. comprada**, **Precio compra unit.**, **Precio** (el de la variante), **Precio de coste** y **Stock**; en la de facturas de proveedores solo se puede ordenar por cantidad. Las líneas sin referencia, o con un producto que ya no existe, salen como una fila con el aviso «Referencia vacía o producto no encontrado».

No se filtra por estado ni por anuladas, y los albaranes y las facturas pueden repetir las mismas cifras entre sí.

## 🔎 Los filtros

Al pulsar **Filtros** (1) se despliegan los filtros del informe: el periodo (**Fecha** con **>=** y **<=**), **Usuario**, **Agente** (solo en ventas), **Series**, **Operación**, **Divisa**, **Fabricante**, **Familia** y, en las ventas, **Cliente**, **Dirección de facturación** y **Dirección de envío**. En compras, el filtro de cliente es **Proveedor**. Algunos filtros (usuario, agente, serie, divisa, empresa o almacén) solo aparecen si hay más de una opción que elegir.

![Filtros desplegados en el informe de productos](../Assets/informe-de-productos/03-filtros.png)

⚠️ Las filas no se pueden abrir, editar ni borrar: el informe solo sirve para consultar.

## Ver también

- [Desglose de compras y ventas](desglose-de-compras-y-ventas.md)
