El informe de impuestos saca el listado de facturas de compra o de venta de un periodo con su desglose de base imponible, IVA, recargo de equivalencia e IRPF. Es útil para pasar al gestor las facturas del trimestre. Se descarga en PDF, CSV o Excel; no se muestra en pantalla.

## 📋 Dónde está el informe

Ve al **menú Informes** → **Impuestos** (1).

![Menú Informes con la opción Impuestos](../Assets/informe-de-impuestos/01-menu-impuestos.png)

## ✅ Elegir los filtros

Rellena los filtros de la parte superior:

1. **Serie** (1): todas o una concreta.
2. **Operación** (2): todas, solo las facturas **Sin operación** o un tipo de operación concreto (por ejemplo, intracomunitaria).
3. **Divisa** (3): el informe solo incluye facturas de la divisa elegida; por defecto, la predeterminada.
4. **País** (4): solo filtra las facturas de **venta**, según el país de la factura. En compras se ignora.
5. **Fecha** (5): decide qué fecha se usa para el rango, la **Fecha creación** (la de la factura) o la **Fecha devengo** (si la factura no la tiene, se usa la de creación).
6. **Desde** (6) y **Hasta** (7): el rango de fechas. Al abrir la página se propone un trimestre natural; por ejemplo, de febrero a abril propone el primero y en enero propone el último del año anterior. Revísalo siempre.
7. **Formato** (8): **PDF**, **CSV** o **Excel**.

Si tienes más de una empresa, aparece además el selector **Empresa**; con una sola no se muestra.

![Filtros del informe de impuestos](../Assets/informe-de-impuestos/02-filtros.png)

## 🧾 Elegir las columnas

En **Columnas** (1) marca lo que quieres ver en el listado: serie, código, número 2 (en ventas) o número de proveedor (en compras), subcuenta, fecha, nombre, CIF/NIF, neto, excepción de IVA, porcentajes e importes de impuesto, cuota autorepercutida, recargo, IRPF, suplidos, total y operación.

Vienen desmarcadas **Ciudad**, **Provincia**, **Código postal**, **País** y **Forma de pago**; actívalas si las necesitas. En ventas la ciudad, la provincia y el código postal son los de la factura; en compras, los del proveedor.

Para generar el informe pulsa **Compras** (2) o **Ventas** (3).

![Columnas y botones Compras y Ventas](../Assets/informe-de-impuestos/03-columnas.png)

⚠️ Los botones solo generan el archivo con el formato elegido. Si no hay facturas en el rango, el programa avisa de que no hay datos y no descarga nada.

## 📊 Qué contiene el archivo

- Una tabla con los datos del informe: tipo, divisa, fecha usada, rango y, si filtraste, la operación.
- El listado de líneas: una fila por factura y tipo de impuesto. Si una factura tiene varios tipos de IVA, el código y los datos de la factura solo se escriben en la primera fila. Solo entran las líneas con importe o IVA distinto de 0, con los descuentos globales aplicados; no se filtra por estado ni por anuladas, y las rectificativas entran en negativo. La columna **Total** es la de cada fila de impuesto (neto, IVA y recargo menos IRPF y suplidos), no el total de la factura.
- Las tablas de totales. En **PDF** hay una por IVA, una por recargo y otra por IRPF (cuando hay importes), el resumen y, si se usan, una leyenda con las excepciones de IVA. En **CSV** y **Excel** los totales van en una sola tabla.

Los **suplidos** se suman aparte: no entran en la base ni en los impuestos.

### 🔁 Compras con autorepercusión

En las compras intracomunitarias o con inversión del sujeto pasivo de una empresa española, la cuota de IVA va a cero (igual que en la factura) y el importe se muestra en la columna **Cuota autorepercutida**.

### 🧾 Régimen de margen

Si la empresa está en el régimen de bienes usados (solo en los productos de segunda mano) o en el de agencias de viajes (en todas las líneas), las ventas calculan el IVA sobre el margen (precio menos coste), no sobre el importe de la línea.

## ⚠️ Diferencias con las facturas

Antes de generar el archivo, el informe compara el neto, el IVA y el recargo que ha calculado con los totales de las facturas del rango (se tolera una diferencia de 0,05). Si no cuadran, **no se descarga nada** y salen avisos como «Diferencia encontrada al calcular el neto de la facturas …», con el código de las facturas afectadas. Abre cada una y pulsa **Guardar** para recalcularla; normalmente basta con eso.

## Ver también

- [Informe de tesorería](informe-de-tesoreria.md)
- [Libros de autónomos](libros-de-autonomos.md)
- [Informe de resultados](informe-de-resultados.md)
