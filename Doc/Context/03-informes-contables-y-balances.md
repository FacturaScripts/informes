# Informes contables y balances

Mayor, sumas y saldos, balance de situación, pérdidas y ganancias e ingresos y gastos. Se guardan como parámetros (`ReportLedger`, `ReportAmount`, `ReportBalance`) y se imprimen o exportan desde su `EditReport*` con el `ExportManager` del core.

## Cómo es hoy

- Listado y botón «Generar»: `Controller/ListReportAccounting.php` (menú `reports`, submenú `accounting`).
- Edición y exportación: `Controller/EditReportLedger.php` (usa `Dinamic\Lib\Accounting\Ledger`, del core), `EditReportAmount.php` (usa `BalanceAmounts`) y `EditReportBalance.php` (elige `BalanceSheet`, `ProfitAndLoss` o `IncomeAndExpenditure` según `type`). Si el informe sale vacío avisan con `no-data`.
- `Lib/Accounting/BalanceAmounts.php`: sumas y saldos por niveles (hasta la longitud de subcuenta del ejercicio, `25a262d`), con opciones de excluir apertura, regularización y cierre, y columna de apertura (`055c2bc`, `8ce6930`). Indexa importes, cuentas y subcuentas en memoria (`1a6a49c`).
- `Lib/Accounting/BalanceSheet.php`, `ProfitAndLoss.php` e `IncomeAndExpenditure.php`: recorren los `BalanceCode` de la naturaleza y el subtipo pedidos (`A`/`P`, `PG`, `IG`), suman las cuentas de `balance_accounts` en el ejercicio y en el anterior (comparativo) y devuelven filas por niveles. Si no hay códigos para ese subtipo avisan con `no-balance-codes-found` y devuelven vacío.
- `EditReportBalance` tiene un botón «buscar problemas» (cuentas sin código de balance o mal asignadas) que solo se muestra con el modo debug (`fc2c8ae`) y una pestaña informativa que recuerda pulsar el botón de generar (`ab625a2`).
- Los códigos y cuentas de España se cargan desde `Data/Codpais/ESP/*.csv`; `Data/Other/` solo sirve a la migración de las tablas antiguas.

## Por qué

- Se pasó de dos tipos (normal y abreviado) a tres, con pymes, en octubre de 2022 (`8de3e29`).
- Las cuentas de doble saldo (551, 5523, 5524, 5525) llevan `restriction` para que solo computen deudoras en el activo o acreedoras en el pasivo. Se añadió con una migración en agosto de 2026 porque el CSV no se reimporta al actualizar (`46acb30`; ver [Decisiones/0003](Decisiones/0003-restriccion-de-cuentas-de-doble-saldo.md)).
- La comprobación de cuadre de `BalanceAmounts` se quitó dos veces: en 2023 (`c96092a`) y en 2026 (`c01381f`). Comparaba el total jerárquico con sus subcuentas a partir de la misma consulta y abortaba con falsos errores (issue 5381). No debe volver sin una fuente de verdad distinta.
- Los códigos de balance se ordenan en PHP con comparación natural: el `ORDER BY` con cast a entero fallaba en PostgreSQL porque los niveles llevan letras, y el PDF salía en blanco (`8cd0224`).
- En 2023 se probó otra forma de calcular el saldo de una cuenta y sus hijas y se restauró la anterior (`505de73`, `429fa13`); en 2026 se reescribió y optimizó (`d1ac61f`, `22b94b0`).

## Al cambiarlo

- Probar en MySQL y en PostgreSQL. Los tests de `Test/main/` (`BalanceSheetTest`, `ProfitAndLossTest`, `IncomeAndExpenditureTest`, `BalanceAmountsTest`) cubren los tres balances y las sumas.
- Los tres balances comparten lógica casi duplicada (restricción de cuentas, saldos por subcuenta): un arreglo suele tocar los tres (`a7da94b`, `e0845e3`).
- Una naturaleza nueva exige códigos en el CSV y una clase que la calcule.
