# 0001. ApexCharts en lugar de Chart.js

- Fecha: 2026-02-12
- Commits: `98f3a19`, `d8feb7a`, `231dd93`, `6de6b1c`, `92dcee6`, `d3efa3d`
- Estado: vigente

## Contexto

Los gráficos usaban Chart.js (cargado desde `node_modules/chart.js`, `57d554e`). El historial no explica el motivo del cambio.

## Decisión

Cada tipo de gráfico (`Lib/ReportChart/*`) genera ahora un bloque JavaScript de ApexCharts. La librería es una dependencia npm (`package.json`) cargada desde `Plugins/Informes/node_modules/`.

## Consecuencias

- Hay que ejecutar `npm install` en el plugin para tener los gráficos en desarrollo; ver el punto 1 de [08](../08-puntos-delicados.md) sobre el empaquetado.
- Los datos con `xcol` nulo se descartan antes de pintar (`93784df`).
