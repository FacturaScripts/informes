# Gráficos y pizarras

Un `Report` describe un gráfico (tabla, eje X con operación, eje Y con operación, filtros y tipo) y se pinta con ApexCharts. Una pizarra (`ReportBoard`) agrupa gráficos ordenados.

## Cómo es hoy

- **SQL**: `Lib/ReportChart/Chart.php` (`getSqlMySQL()` y `getSqlPostgreSQL()`, casi idénticos salvo las funciones de fecha). Genera `SELECT <x> as xcol, <y> as ycol FROM <tabla> [JOIN] [WHERE] GROUP BY xcol ORDER BY xcol`. Los valores de los filtros pasan por `Where`; tabla y columnas se concatenan tal cual.
- **Comparativa**: `getDataSources()` ejecuta también el informe indicado en `compared` y calcula una serie `difference` (valor menos comparado).
- **Tipos**: `AreaChart` (también `TYPE_LINE`), `BarChart` (extiende Area), `PieChart`, `DoughnutChart`, `TreemapChart` y `MapChart` (Google Charts GeoChart). `Report::getChart()` resuelve la clase por `ucfirst($type) . 'Chart'` en `Dinamic\Lib\ReportChart`.
- **Formato**: `BarChart::render()` admite `format` (`money` o `integer`: formatea eje, etiquetas y tooltip como `Tools::money()` o `Tools::number()`, con `Chart::getValueFormatter()`) y `title` para sustituir el nombre del informe.
- **Modo avanzado** (`Report::activateAdvancedReport(true)`, estático): habilita `addCustomJoin()`, `addCustomSql()` y los operadores `IN`/`NOT IN`. Lo usan los paneles de clientes, proveedores y contactos. Los filtros de `addCustomFilter()` no se guardan en base de datos.
- **Edición**: `Controller/EditReport.php` (pestañas de gráfico, filtros y relacionados; botón copiar) y `View/Master/htmlChart.html.twig`. Las tablas se ofrecen con alias traducidos (`loadAliasTables()`, ampliable con `EditReport::addAliasTable()`). Desde noviembre de 2026 hay una tabla de datos con saldo acumulado solo cuando tiene sentido (`Report::canShowBalance()`, `c554ace`).
- **Generación automática**: `Lib/Informes/ReportGenerator.php`. `generate()` crea informes por tabla (altas, total por fecha, almacén, serie, estado y país) y las pizarras anuales y mensuales de ventas y compras. `generateForAgent/Customer/Supplier/User()` crean los de una ficha concreta, y `EditAgente`, `EditCliente`, `EditProveedor` y `EditUser` redirigen a esa pizarra. Cada informe y cada pizarra se identifican por `tag`, así que repetir la acción no duplica.
- **Asistente de pizarras**: `ListReport` (`custom-board-assistant` y `process-custom-board`) crea una pizarra (hora, semana, mes y año) de cualquier tabla y columna de fecha, dentro de una transacción.
- **Pizarras por usuario**: `Extension/Controller/EditUser` las asigna y `Dashboard` las lista en la portada (`2111f8f`).

## Por qué

- Empezó como gráficos del informe de resultados con Chart.js (`57d554e`); en 2022 llegaron las pizarras (`33fd234`) y los tipos barras y tarta; en febrero de 2024 filtros, donut, treemap y mapa; en febrero de 2026 se cambió Chart.js por ApexCharts (`98f3a19`, `d8feb7a`...). Ver [07](07-evolucion.md).
- El modo avanzado se creó para los informes de clientes y se extendió a proveedores, agentes y contactos (`03d80b2`, `b372bdb`, `da13a8f`).
- `ReportFilter::getDynamicValues()` evita fechas fijas en gráficos guardados (`0e816a5`).

## Al cambiarlo

- Una operación nueva de X o Y se añade en los dos métodos de `Chart` y en la vista XML.
- El flag avanzado es global a la petición y no se desactiva (ver [08](08-puntos-delicados.md)).
- El nombre del informe llega al JavaScript de ApexCharts; solo está protegido por `Tools::noHtml()` en `Report::test()`.
- ApexCharts se carga desde `Plugins/Informes/node_modules/` (ver [08](08-puntos-delicados.md)).
