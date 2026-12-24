# Puntos delicados

Fallos, trampas y deuda detectados leyendo el historial y el código. Cada punto lleva ruta:línea (números de línea del código actual), gravedad (alta, media o baja) y si está confirmado o es una deducción. No se han corregido: están para que se decida.

## Fallos y riesgos en el código

| # | Gravedad | Dónde | Qué pasa |
|---|---|---|---|
| 1 | Alta (por verificar) | `View/Master/htmlChart.html.twig:1`, `View/ReportBoard.html.twig:1`, `View/ReportResult.html.twig:281` (y otras 5 vistas); `package.json`; `.gitignore`; `.github/workflows/release.yml:133-144` | ApexCharts se carga desde `Plugins/Informes/node_modules/apexcharts/...`, pero `node_modules/` está en `.gitignore` y `package.json` no tiene script `build`. El workflow de release solo ejecuta `npm install` si existe ese script, así que el zip de GitHub saldría sin la librería y los gráficos no se pintarían. Por el código; no se ha comprobado el zip publicado |
| 2 | Media | `Lib/ReportChart/Chart.php:131-133` y `:201-203` | `DOES_NOT_HAVE_A_VALUE` evalúa `IS NULL` pero etiqueta esas filas como `has-a-value` (y las que sí tienen valor como `does-not-have-a-value`): las etiquetas salen invertidas respecto a `HAS_A_VALUE` (`:126`, `:196`). Se repite en las dos variantes de SQL |
| 3 | Media | `Lib/ReportChart/Chart.php:122-190` y `:192-260` | El SQL se arma concatenando `table`, `xcolumn`, `ycolumn` y los joins sin validarlos contra el esquema; `Report::test()` (`Model/Report.php:312`) solo quita HTML. La interfaz limita las columnas con un `select`, pero una petición manipulada de un usuario con permiso sobre `EditReport` podría inyectar SQL. Solo los valores de filtros están escapados (`Where`) |
| 4 | Media | `Lib/ReportChart/Chart.php:127`, `:132` | Las traducciones (`has-a-value`...) se insertan entre comillas simples en el SQL. Una traducción con apóstrofo (p. ej. en francés o catalán) rompe la consulta |
| 5 | Media | `Lib/Informes/ReportGenerator.php:295-326` (`generateBoard`) | Guarda la pizarra y luego añade las líneas; si falta un informe devuelve `false` sin deshacer. En la siguiente ejecución la pizarra ya existe (`:301`) y se omite, de modo que queda incompleta para siempre |
| 6 | Media | `Model/Report.php:143` y llamadas en `Lib/Informes/SubjectReportTrait.php` | `activateAdvancedReport(true)` es un flag estático que nunca se vuelve a `false`: tras cargar un panel, el resto de la petición admite `IN`/`NOT IN` y SQL crudo en cualquier `Report` |
| 7 | Media | `Init.php:132` | El rol `Informes` no incluye `ReportAgents` (ni se ha revisado al crear nuevos controladores): quien tenga solo ese rol no accede al informe de agentes |
| 8 | Media | `Controller/ReportTreasury.php:273-340` (`getCobrosPendientes`, `getGastosPendientes`, `getVentasTotales`) | No filtran por `idempresa`: en instalaciones con varias empresas mezclan los datos. Además `loadTreasury()` (`:442-490`) recorre ejercicios ordenados por empresa y se detiene al cambiar de empresa, y compara `idempresa` con `!==` (`:459`), que falla si un lado llega como texto |
| 9 | Media | `Controller/ReportBooks.php:192` y `:217`, `:284-285` | El CSV escribe los textos entre comillas sin duplicar las comillas internas (`Tools::fixHtml` las decodifica) y sin neutralizar valores que empiecen por `=`, `+`, `-` o `@`: rompe columnas y permite inyección de fórmulas al abrirlo en Excel. La cabecera `Gasto` (`:192`) no se traduce |
| 10 | Baja | `Init.php:199-200`, `:253-255` | `migrateOldBalances()` borra `balance_accounts` y `balance_codes` antes de copiar, y borra las tablas antiguas después del `commit`, fuera de la transacción. Si una tabla antigua sobrevive a un fallo, el siguiente `update()` vuelve a borrar los balances (también los editados) |
| 11 | Baja | `Controller/EditReport.php:77`, `:68-84` | Copiar un informe pone el sufijo ` (copy)` sin traducir, y no copia `tag` ni `compared` |
| 12 | Baja | `Controller/ReportBooks.php:126-130` | `idempresa` se toma de la petición sin comprobar que el usuario pueda usar esa empresa; las fechas no se validan antes de `strtotime()` |
| 13 | Baja | `Model/BalanceCode.php:68` (docblock corregido) | El docblock decía que `nature` es `A` o `P`; en los datos también hay `PG` e `IG` (ver [02](02-modelo-de-datos.md)) |
| 14 | Baja | `Table/reports.xml`, `Lib/Informes/ReportGenerator.php:331-` | `reports.name` es `varchar(100)` y los informes generados concatenan el nombre del cliente o agente; si no cabe, `save()` falla y el generador lo ignora sin avisar (el contador no sube) |
| 15 | Baja | `Extension/Controller/EditUser.php:25-26`, `EditAgente.php`, `EditCliente.php`, `EditProveedor.php`; `Controller/ReportAgents.php:26` | Importan `Plugins\Informes\Model\...` y `Lib\...` en vez de `Dinamic\...`, así que otro plugin que sustituya esas clases no afecta a estos usos |
| 16 | Baja | `Lib/ReportChart/Chart.php:28` | El docblock de la clase abstracta dice «Description of AreaChart» |
| 17 | Baja | `Lib/ReportChart/Chart.php:122-260` | Los métodos MySQL y PostgreSQL duplican casi 70 líneas cada uno: un cambio se olvida con facilidad en una de las dos ramas |
| 18 | Baja | `Lib/Informes/ResultReport.php:76-80` | Si `codejercicio` no existe, `Ejercicio::load()` falla y `fechafin` es nulo: el año calculado es 1970 y el informe sale vacío sin aviso |
| 19 | Media (por verificar) | `Controller/ReportTreasury.php:195` (`cuadroImpuestos`) | El total del modelo 200 sale en positivo cuando hay que pagar, porque `sociedades_ant` no se cambia de signo, y suma en la situación a corto plazo. El resto de impuestos (111, 115, 303 y 202) van en negativo desde `77d8b10`. Deducido del código |
| 20 | Baja | `View/ReportContacts.html.twig:21`, `View/Macro/PeriodReport.html.twig:213` | Las cabeceras `sticky-top` de las tablas tienen un `z-index` (1020) mayor que el de los desplegables (1000): tapan parte del menú abierto. Confirmado en el informe de contactos con CRM, donde oculta una opción del menú **Informes** |

## Errores que se repiten en el historial

- PostgreSQL: booleanos (`suplido = 0`), `ORDER BY` con cast, agrupaciones por columna TEXT, `HOUR`. Corregidos en `60d8338`, `11a5bc4`, `8cd0224`, `c51931b`, `6cee143`. Probar siempre en las dos bases.
- Neto inflado por `JOIN` con líneas (`1cf2c8f`); el cuadre con las facturas se arregló varias veces (`2262752`, `5e043b3`, `8fe77cd`, `6cbf994`, `60aa0a1`).
- Falsos errores de cuadre en balances (`c96092a`, `c01381f`).
- Migración de restricciones que fallaba por orden de creación de columnas (`46acb30`).

## Compatibilidad y rendimiento

- `min_version = 2026.1`: usa `Core\Template\Controller`, `Where`, `Tools::trans()` y `Migrations`; no es retrocompatible con core anteriores.
- Los tests corren con PHP 8.1 a 8.5 y MySQL/PostgreSQL; un código que use funciones de PHP 8.2+ rompe la matriz.
- Se optimizó con memoización y agregación SQL en `ReportBreakdown` y `ResultReport` (`cd84eb7`, `8753254`, `52f9bfc`, `53ab6fd`). `ResultReport::$buildDataCache` es estático y vive solo durante la petición.
- Los informes de resultados y desglose no tienen tests de controlador; el de desglose es el más grande (~1100 líneas) y el más expuesto a regresiones.
