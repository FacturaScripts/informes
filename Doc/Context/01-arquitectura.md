# Arquitectura

Informes añade al menú `reports` los informes comerciales, contables y fiscales, un generador de gráficos configurables (`Report`) y pizarras (`ReportBoard`) que los agrupan. Versión actual 4.42, `min_version` 2026.1; `compatible` apunta a Modelo303, Modelo115, Modelo111 y CRM. No declara `require` en `facturascripts.ini`: los plugins de la lista se detectan en ejecución con `Plugins::isEnabled()`.

## Cómo es hoy

| Pieza | Dónde | Qué hace |
|---|---|---|
| Arranque | `Init.php` | Carga las extensiones; en `update()` migra datos antiguos, ejecuta la migración de restricciones y crea el rol `Informes` |
| Migración | `Migration/BalanceAccountRestriction.php` | Rellena `restriction` en las cuentas de doble saldo del balance pymes (ver `0003`) |
| Modelos | `Model/` | `Report*` (gráficos, pizarras, filtros), `ReportAmount/ReportBalance/ReportLedger` (parámetros de informes contables guardados), `BalanceCode/BalanceAccount` (estructura de balances), `Model/Join/*Producto` (informe de productos) |
| Tablas | `Table/*.xml` y `Extension/Table/ejercicios.xml` | Ver [02-modelo-de-datos.md](02-modelo-de-datos.md) |
| Informes contables | `Lib/Accounting/` | `BalanceSheet`, `ProfitAndLoss`, `IncomeAndExpenditure`, `BalanceAmounts` (ver [03](03-informes-contables-y-balances.md)) |
| Informes de resultados | `Lib/Informes/*ResultReport.php` | Respuestas parciales (AJAX) del informe de resultados |
| Generación de gráficos | `Lib/Informes/ReportGenerator.php`, `Lib/ReportChart/*` | Crea informes y pizarras predeterminados; pinta los gráficos con ApexCharts (ver [05](05-graficos-y-pizarras.md)) |
| Controladores | `Controller/` | Un controlador por informe (ver [04](04-informes-comerciales-y-fiscales.md)) y los de edición/listado de los modelos |
| Extensiones | `Extension/` | Pestañas de pizarras en `EditAgente`, `EditCliente`, `EditProveedor`, `EditUser`; pestaña de códigos de balance en `EditCuenta`; bloque de pizarras en `Dashboard`; columna `impsociedades` en `Ejercicio` |
| Vistas | `View/`, `XMLView/` | Plantillas Twig de los informes que no son `ListController/EditController` |
| Datos | `Data/Codpais/ESP/` y `Data/Other/` | CSV de códigos y cuentas de balance (España) y los de la migración antigua |
| Assets | `package.json` (`apexcharts`) | Librería de gráficos; `node_modules/` está en el repositorio de trabajo |
| Tests | `Test/main/` + `.github/workflows/tests.yml` | PHPUnit en MySQL y PostgreSQL, PHP 8.1 a 8.5 |

## Dos tipos de controlador

- `ExtendedController` (`ListReport`, `EditReport*`, `ReportProducto`, `ListReportAccounting`): vistas XML estándar del core.
- `Controller` a pelo con plantilla Twig (`ReportResult`, `ReportTaxes`, `ReportTreasury`, `ReportBooks`, `ReportBreakdown`, `ReportTransport`, y desde 4.x `ReportAgents/Customers/Suppliers/Contacts`, que heredan de `Core\Template\Controller` y usan `run()` + `$this->view()`).

## Qué toca del core

- Extiende `Dashboard`, `EditAgente`, `EditCliente`, `EditCuenta`, `EditProveedor`, `EditUser` y el modelo `Ejercicio` mediante `loadExtension()`.
- Usa `Dinamic\Lib\Accounting\Ledger` (el libro mayor vive en el core desde `f7356de`).
- Los informes de Impuestos y Productos se movieron del core al plugin en febrero de 2026 (`0fc2222`).

## Al cambiarlo

- Los controladores nuevos hay que añadirlos a la lista de `Init::createRoleForPlugin()` (ver [06](06-configuracion-y-permisos.md)).
- Las extensiones y varias clases importan desde `Plugins\Informes\...` en vez de `Dinamic\...`, por lo que otro plugin no puede sustituirlas (ver [08](08-puntos-delicados.md)).
