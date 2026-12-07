Los libros de autónomos generan en CSV el libro de ingresos (facturas emitidas) o el libro de gastos (gastos contabilizados) de un rango de fechas. Se descarga un archivo que puedes abrir con Excel o entregar al gestor.

Antes de generarlos, comprueba que todas las facturas del periodo están registradas y que los gastos están contabilizados en sus subcuentas de gasto.

## 📋 Dónde están los libros

Ve al **menú Informes** → **Contabilidad** (1) → **Libros** (2).

![Menú Informes, Contabilidad, Libros](../Assets/libros-de-autonomos/01-menu-libros.png)

## ✅ Generar un libro

1. Elige la **Empresa** (1).
2. Indica **Desde** (2) y **Hasta** (3). Por defecto son el 1 de enero y el 31 de diciembre del año en curso. Si pones la fecha de inicio posterior a la final, el programa las intercambia y avisa.
3. Marca el tipo: **Libro de ingresos** (4) o **Libro de gastos** (5).
4. Pulsa **Generar** (6). El navegador descarga el archivo CSV.

![Formulario de los libros](../Assets/libros-de-autonomos/02-formulario.png)

Si no hay datos en el rango, el programa avisa y no descarga nada. El archivo se llama `libro_ingresos_` o `libro_gastos_` seguido de la fecha y la hora, usa `;` como separador, la coma como decimal y UTF-8 sin BOM, por lo que en Excel los acentos pueden verse mal: impórtalo indicando la codificación UTF-8.

## 📖 Libro de ingresos

Recoge todas las facturas de venta de la empresa en el rango, por fecha de la factura. No se filtra por serie, divisa, estado ni anuladas. Cada fila trae la fecha, el número, el código de la factura (**Documento**), el NIF, el cliente, las observaciones de la factura (como concepto), la base imponible, el IVA, el recargo y el total. Al final hay una línea de totales.

## 📉 Libro de gastos

Se construye con los asientos, no con las facturas de proveedor: incluye cualquier partida en subcuentas que empiecen por 6, aunque no venga de una factura. Si el asiento es el de una factura de proveedor, se usan el número del proveedor, su nombre y su NIF, y los importes de la factura (repartidos entre las partidas del asiento). Si no, se usan el documento y el concepto de la partida, y el IVA o el recargo solo salen si la partida los tiene informados.

No incluye los asientos de regularización ni de cierre. Cada fila muestra la fecha, el número de asiento, el documento, la subcuenta, el concepto, el NIF, la base imponible, el IVA, el recargo y el gasto; al final hay una línea de totales.

El **Gasto** de una fila es la base imponible más el IVA y el recargo. En una factura de proveedor es el total de la factura (con IVA y recargo) repartido entre las partidas de gasto en proporción a su base. En una partida sin factura puede salir 0 si no tiene IVA ni recargo informados. Las partidas al haber (por ejemplo, rectificativas) salen como gasto negativo.

⚠️ El libro de gastos incluye todo lo contabilizado en cuentas 6, sea deducible o no: revísalo antes de presentarlo. Además, en el CSV los textos van entre comillas sin protección: un concepto con comillas dentro, o que empiece por `=`, `+`, `-` o `@`, puede descolocar las columnas o interpretarse como fórmula al abrirlo en Excel.

## Ver también

- [Informe de impuestos](informe-de-impuestos.md)
- [Informe de tesorería](informe-de-tesoreria.md)
- [Libro diario y mayor](libro-diario-y-mayor.md)
