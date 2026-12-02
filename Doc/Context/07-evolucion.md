# Evolución

524 commits no merge, del 28-12-2021 al 26-11-2026. Resumen por etapas, leído del historial.

| Etapa | Fechas | Qué pasó |
|---|---|---|
| 1. Informe de resultados y tesorería | dic 2021 - ene 2022 | Plugin nuevo: resumen de ventas y gastos, informe de tesorería, desglose de compras y ventas (`ReportBreakdown`), gráficos con Chart.js. Columna `impsociedades` en ejercicios (`19d1f30`). Versión 1 en enero de 2022 |
| 2. Traslado desde el core | jun - oct 2022 | Los informes del core pasan al plugin (`9354a99`, `0370e13`); pizarras `ReportBoard` (`33fd234`); gráfico de barras; balances trasladados (`d53537b`), reorganizados con subtipo pymes (`8de3e29`) y con tests; informe de transportistas |
| 3. Mantenimiento contable | 2023 | Arreglos de balances (saldo de la 129, desgloses de cuentas), tipo Pie, rediseño de tablas, `Tools` en lugar de `ToolBox`; refactor de JavaScript y `SummaryResultReport` en diciembre |
| 4. Informes gráficos avanzados | 2024 | Tarea 2918 (cálculo de balances en positivo/negativo), filtros de gráficos (`d71dd82`), copia de informes, donut, treemap y mapa, valores dinámicos en filtros, tabla de diferencias (`e549f55`); versión 3.2 para core 2024.5 |
| 5. Generación automática | ene 2025 | Se elimina el informe de clientes (`394c5c0`); `ReportGenerator` crea gráficos y pizarras por agente, usuario, cliente, proveedor, almacén y serie (`46039d6`, `1d68a0a`). Tests en GitHub Actions (`c60e409`) |
| 6. Core 2025 y tests | ago - dic 2025 | Soporte core 2025 (`e3df115`), tests de los modelos de gráficos, `ReportBooks` con libros de ingresos y gastos (`a1e83a3`) |
| 7. Gran actualización 2026 | ene - nov 2026 | ApexCharts sustituye a Chart.js (`98f3a19`); Impuestos y Productos vuelven al plugin desde el core (`0fc2222`); informes de clientes, contactos, proveedores y agentes (feb-abr); rol `Informes`; controladores a `Core\Template\Controller` (`93784df`); versión 4 (`5ffb993`); rendimiento y correcciones en balances, resultados y desglose (jul); REBU, agencias de viajes y autorepercusión en impuestos (jul-sep); desglose por operación y excepción de IVA (oct); menú agrupado en submenús (`1232ca7`); versión 4.42 |

## Partes abandonadas o sustituidas

- Informe de clientes antiguo: eliminado en 2025 (`394c5c0`) y reescrito en 2026 con `Report` en modo avanzado (`9709f79`, `03d80b2`).
- Chart.js: sustituido por ApexCharts (`98f3a19`).
- Comprobación de cuadre de asientos y de `BalanceAmounts`: añadida y quitada dos veces (`2e4337a`/`c96092a`, y `c01381f`).
- Restauración del cálculo anterior del balance de situación en 2023 (`429fa13`).
- Asistente de pizarras con tablas y columnas propias: se rehízo y endureció en marzo de 2026 (`126c5de`, `c33298b`, `608fa40`).
- `Init::migrateOldBalances()` conserva un `//$this->copyOldBalances($db)` comentado: restos de una versión anterior.

## Lo que el historial no explica

- Por qué `Init::createRoleForPlugin()` no incluye `ReportAgents` (el rol es anterior al controlador: `3918876` frente a `da13a8f`).
- Los commits «Pequeñas correcciones» de 2022-2023 no detallan qué arreglan.
