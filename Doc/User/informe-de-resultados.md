El informe de resultados es un panel de solo lectura que compara, mes a mes, las ventas, las compras, los gastos y el resultado de un ejercicio con el anterior. Se calcula al abrirlo; no hay que rellenar nada.

## 📋 Dónde está el informe

Ve al **menú Informes** → **Resultados** (1).

![Menú Informes con la opción Resultados](../Assets/informe-de-resultados/01-menu-resultados.png)

## ✅ Resultado anual

Arriba a la izquierda, el selector de ejercicio (1) indica qué ejercicio se muestra (lista los de todas las empresas, agrupados por empresa, y tiene botones para recargar y para marcar el informe como página de inicio); al abrir la página se elige el de la empresa del usuario que termina en el año en curso o, si no hay, el más reciente. Al cambiarlo se recalcula todo.

Debajo hay un gráfico de líneas (2) con **Ventas**, **Compras**, **Gastos** y **Resultado** por mes, y una tabla resumen (3) con los mismos datos y el total del ejercicio. En cada celda, la cifra pequeña de abajo (**Anterior**) es la del mismo periodo del ejercicio anterior (el siguiente de la misma empresa por fecha de inicio, que puede no ser el contiguo).

![Resultado anual: selector, gráfico y tabla resumen](../Assets/informe-de-resultados/02-resumen.png)

Cómo se calcula cada fila:

- **Ventas** y **Compras**: neto de las líneas de factura, sin impuestos ni suplidos y con los descuentos globales aplicados. No se excluyen anuladas ni rectificativas.
- **Gastos**: partidas contables de las subcuentas que empiezan por la cuenta de compras (la cuenta especial COMPRA), debe menos haber. Solo se excluyen los asientos de regularización; los de apertura y cierre sí entran.
- **Resultado**: ventas menos el mayor importe entre compras y gastos de ese mes. Compras y gastos no se suman.

⚠️ Un gasto que exista solo en la contabilidad o solo en las facturas de proveedor puede hacer que el resultado no sea el que esperas. Compáralo con tu contabilidad.

## 📊 Detalle de ventas, compras y gastos

Debajo del resumen hay tres bloques plegados: **Ventas**, **Compras** y **Gastos**. Pulsa la cabecera (1) para desplegar la tabla del bloque, con el porcentaje, el total y los importes de cada mes; la fila **Todos** suma el conjunto.

- En **Ventas** y **Compras** las filas son familias. Pulsa una familia (2) para ver los productos que la componen.
- En **Gastos** las filas son cuentas de tres dígitos. Pulsa una cuenta para ver sus subcuentas.

![Bloque de ventas desplegado, por familia](../Assets/informe-de-resultados/03-ventas.png)

## 🧡 Gráficos de tarta

Al final de la página hay cuatro gráficos circulares (dónuts) de la facturación de venta del ejercicio, cada uno con su tabla de porcentajes y totales: ventas por **familia** (1), por **serie** (2), por **forma de pago** (3) y por **agente** (4). El de familias usa el neto de las líneas; los otros tres, el neto de las facturas. Pasa el ratón por un sector para ver su importe.

![Gráficos de ventas por familia, serie, forma de pago y agente](../Assets/informe-de-resultados/04-tartas.png)

⚠️ Los gráficos usan la librería ApexCharts que carga el propio plugin. Si en tu instalación no se dibujan, avisa a quien la administra: las tablas sí se muestran.

## Ver también

- [Informe de tesorería](informe-de-tesoreria.md)
- [Desglose de compras y ventas](desglose-de-compras-y-ventas.md)
- [Informe de productos](informe-de-productos.md)
