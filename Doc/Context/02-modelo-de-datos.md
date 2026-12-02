# Modelo de datos

Tres familias de tablas: gráficos/pizarras, parámetros de informes contables y estructura de balances. Más una columna añadida a `ejercicios`.

## Cómo es hoy

### Gráficos y pizarras

| Tabla / modelo | Contenido |
|---|---|
| `reports` / `Report` | Un gráfico: `table`, `xcolumn` + `xoperation`, `ycolumn` + `yoperation`, `type` (`area`, `bar`, `doughnut`, `map`, `pie`, `treemap`), `tag` (identifica los generados automáticamente, p. ej. `r-facturascli-total-months`) y `compared` (id de otro `Report` con el que se compara; sin FK) |
| `reports_filters` / `ReportFilter` | Filtros de un `Report` (`table_column`, `operator`, `value`). `value` admite valores dinámicos como `{today}` o `{-1 year}` (`ReportFilter::getDynamicValues()`). FK con borrado en cascada |
| `reports_boards` / `ReportBoard` | Pizarra: `name`, `tag` (`b-...`), `featured` |
| `reports_boards_lines` / `ReportBoardLine` | Relación pizarra-informe con `sort`, `columns` (6 por defecto) y `height` (250). Único `(idreport, idreportboard)` |
| `reports_boards_users` / `ReportBoardUser` | Pizarras asignadas a un usuario (`user_nick`); se muestran en el `Dashboard`. Único `(id_report_board, user_nick)` |

`xoperation` conocidas (`Chart::getSqlMySQL/PostgreSQL`): `HAS_A_VALUE`, `DOES_NOT_HAVE_A_VALUE`, `HOUR`, `DAY`, `WEEK`, `MONTH`, `MONTHS` (año-mes), `YEAR` y las `UNIXTIME_*`. `yoperation`: `SUM`, `AVERAGE`, `MAXIMUM`, `MINIMUM`, `COUNT`, `COUNT_DISTINCT`; vacía equivale a `COUNT(*)` si no hay `ycolumn`, y a `SUM` si la hay.

### Parámetros de informes contables guardados

`reports_amounts` (sumas y saldos), `reports_balance` (situación, pérdidas y ganancias, ingresos y gastos; `type` y `subtype`) y `reports_ledger` (mayor). Todos con `idcompany` (FK a `empresas`, cascada), fechas y `channel`. `reports_amounts` añade niveles, rango de subcuentas y las casillas `ignoreclosure`, `ignoreregularization`, `ignore_opening` y `show_balance_opening`; `reports_ledger` añade rango de subcuentas y de asientos y `groupingtype`. El botón «Generar» de `ListReportAccounting` crea, por cada ejercicio y si no existen, un mayor, unas sumas y saldos (sin cierre ni regularización) y los tres balances.

### Estructura de balances

| Tabla / modelo | Contenido |
|---|---|
| `balance_codes` / `BalanceCode` | Una fila por línea del balance: `codbalance`, hasta 4 niveles (`level1..4` con su `description1..4`), `nature` y `subtype`. Único `(codbalance, subtype)`. `calculation` (`positive`/`negative`) fuerza el signo; si está vacío manda la naturaleza |
| `balance_accounts` / `BalanceAccount` | Cuentas (`codcuenta`) que suman en cada código; `restriction` (`debe`/`haber`) limita a saldo deudor o acreedor |

- `nature`: `A` (activo) y `P` (pasivo) para el balance de situación; `PG` (pérdidas y ganancias) e `IG` (ingresos y gastos) para los otros dos. Lo confirman los CSV de `Data/Codpais/ESP/balance_codes.csv` y el filtro de `ListReportAccounting`.
- `subtype`: `normal`, `abbreviated` y `pymes` (`ReportBalance::SUBTYPE_*`). `ReportBalance::clear()` propone `abbreviated` para persona física y `pymes` para el resto (`0bc9ae8`).

### Otras

- `ejercicios.impsociedades` (float, 0-100): tipo del impuesto de sociedades, usado por la tesorería. Se valida en `Extension/Model/Ejercicio::test()`.
- Tablas antiguas `balances`, `balancescuentas`, `balancescuentasabreviadas` y `reportsamounts/reportsbalance/reportsledger`: las migra `Init::update()` (ver [07](07-evolucion.md)).

## Por qué

- Los códigos de balance salieron del core al plugin en octubre de 2022 (`d53537b`) y se reorganizaron para admitir más de dos tipos (`8de3e29`, `2f964f9`).
- `restriction` y `calculation` se añadieron para las cuentas de doble saldo y el cálculo en positivo/negativo (`b40f4c2`, `46acb30`).

## Al cambiarlo

- Cualquier columna nueva de un modelo va en su `Table/*.xml`; las instalaciones existentes la reciben al instanciar el modelo (ver el orden en `Migration/BalanceAccountRestriction.php`).
- `reports.name` es `varchar(100)`; los informes generados componen el nombre con el del cliente/agente (ver [08](08-puntos-delicados.md)).
