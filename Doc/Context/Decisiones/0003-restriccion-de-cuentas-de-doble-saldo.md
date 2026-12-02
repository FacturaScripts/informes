# 0003. Restricción de saldo en las cuentas de doble saldo mediante una migración

- Fecha: 2026-08-10
- Commits: `46acb30`
- Estado: vigente

## Contexto

Cuentas como la 551, 5523, 5524 y 5525 pueden tener saldo deudor o acreedor y deben ir al activo o al pasivo según el signo. El CSV de datos no se reimporta al actualizar, así que las instalaciones existentes no recibían la restricción. Un primer intento en `Init::update()` fallaba porque la columna aún no existía.

## Decisión

`BalanceAccount::$restriction` (`debe` o `haber`) y la clase `Migration/BalanceAccountRestriction` (`balance_account_restriction_4.24`), que instancia los modelos antes del `UPDATE`. `BalanceSheet`, `ProfitAndLoss` e `IncomeAndExpenditure` aplican la restricción al sumar.

## Consecuencias

- Solo se rellenan las filas con `restriction` vacío del subtipo `pymes` y esos códigos concretos.
- Una nueva cuenta de doble saldo requiere CSV y migración nueva.
