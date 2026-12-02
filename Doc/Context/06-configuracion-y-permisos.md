# Configuración, rol y arranque

El plugin no tiene ajustes propios (`Settings`). Lo que configura al instalarse o actualizarse está en `Init.php`.

## Cómo es hoy

- `Init::init()` carga las extensiones (ver [01](01-arquitectura.md)).
- `Init::update()` se ejecuta en cada actualización y, en este orden:
  1. instancia `Ejercicio` para que se cree la columna `impsociedades`;
  2. `migrateOldBalances()`: si existe la tabla antigua `balances`, borra `balance_accounts` y `balance_codes`, copia los datos antiguos como subtipos `normal` y `abbreviated`, añade los pymes desde `Data/Other/balance_pymes.csv` y elimina las tablas antiguas;
  3. `migrateOldReports()`: renombra `reportsamounts`, `reportsbalance` y `reportsledger` a `reports_amounts`, `reports_balance` y `reports_ledger`;
  4. `Migrations::runPluginMigration(BalanceAccountRestriction)`;
  5. `createRoleForPlugin()`.
- Rol `Informes` (`Init::ROLE_NAME`): se crea con permiso de acceso, modificación y borrado a una lista fija de controladores (`Init.php`, `createRoleForPlugin()`). No se asigna a ningún usuario: lo hace el administrador. Se añadió en marzo de 2026 (`3918876`) comprobando antes que existan las tablas.
- `Init::uninstall()` está vacío: no se borran tablas ni el rol.

## Por qué

- La migración de balances existe porque los balances vivían en el core en tablas `balances*` (`d53537b`).
- La migración de restricciones es una clase `Migration` y no código en `update()` porque, al ejecutarse al arranque, las tablas aún no se habían comprobado y la columna no existía (`46acb30`).

## Al cambiarlo

- Un controlador nuevo debe añadirse a la lista del rol; hoy falta `ReportAgents` (ver [08](08-puntos-delicados.md)).
- `update()` corre en cada actualización: las migraciones deben ser idempotentes.
