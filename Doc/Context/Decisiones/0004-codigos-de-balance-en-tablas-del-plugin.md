# 0004. Códigos de balance en tablas del plugin con tres subtipos

- Fecha: 2022-10-11 a 2022-10-13
- Commits: `d53537b`, `8de3e29`, `2f964f9`, `7aa7029`
- Estado: vigente

## Contexto

Los balances vivían en el core (`balances`, `balancescuentas`, `balancescuentasabreviadas`) y solo admitían dos tipos.

## Decisión

Se trasladan al plugin como `balance_codes` y `balance_accounts`, con `subtype` (`normal`, `abbreviated`, `pymes`) y niveles de 1 a 4. Los datos de España se cargan desde `Data/Codpais/ESP`. `Init::update()` migra y elimina las tablas antiguas.

## Consecuencias

- Los informes dependen de que existan códigos para la naturaleza y el subtipo elegidos; si no, devuelven vacío con aviso (`8cd0224`).
- Un país nuevo necesita su propio CSV de códigos.
