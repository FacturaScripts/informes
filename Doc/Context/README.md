# Informes: contexto del equipo

Esta carpeta guarda **por qué el código es como es**: las decisiones que no se ven leyendo una sola clase, para que
todo el equipo y los agentes trabajen con el mismo contexto. Lee este índice y abre solo el tema o la decisión que
necesites.

Se puede dividir en tantos archivos y subcarpetas como haga falta; este índice dice qué hay en cada uno y se actualiza
en el mismo trabajo que cambia el código.

## Temas

- [`01-arquitectura.md`](01-arquitectura.md): piezas del plugin, tipos de controlador, extensiones y qué toca del core.
- [`02-modelo-de-datos.md`](02-modelo-de-datos.md): tablas de gráficos, pizarras, informes contables y códigos de balance.
- [`03-informes-contables-y-balances.md`](03-informes-contables-y-balances.md): mayor, sumas y saldos y los tres balances; por qué son así.
- [`04-informes-comerciales-y-fiscales.md`](04-informes-comerciales-y-fiscales.md): resultados, impuestos (REBU, autorepercusión), tesorería, libros, desglose, productos y paneles.
- [`05-graficos-y-pizarras.md`](05-graficos-y-pizarras.md): `Report`, SQL de los gráficos, modo avanzado, generador automático y asistente.
- [`06-configuracion-y-permisos.md`](06-configuracion-y-permisos.md): `Init.php`, migraciones y rol `Informes`.
- [`07-evolucion.md`](07-evolucion.md): etapas del código según el historial y partes abandonadas.
- [`08-puntos-delicados.md`](08-puntos-delicados.md): fallos y trampas detectados, con ruta:línea y gravedad.

## Decisiones

- [`0001-apexcharts-en-lugar-de-chartjs.md`](Decisiones/0001-apexcharts-en-lugar-de-chartjs.md): por qué los gráficos usan ApexCharts.
- [`0002-informes-como-report-en-modo-avanzado.md`](Decisiones/0002-informes-como-report-en-modo-avanzado.md): paneles con `Report` en modo avanzado.
- [`0003-restriccion-de-cuentas-de-doble-saldo.md`](Decisiones/0003-restriccion-de-cuentas-de-doble-saldo.md): restricción deudor/acreedor y su migración.
- [`0004-codigos-de-balance-en-tablas-del-plugin.md`](Decisiones/0004-codigos-de-balance-en-tablas-del-plugin.md): balances trasladados del core con tres subtipos.
