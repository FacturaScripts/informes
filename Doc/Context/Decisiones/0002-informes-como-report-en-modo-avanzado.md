# 0002. Paneles de clientes, proveedores, agentes y contactos con Report en modo avanzado

- Fecha: 2026-02-23
- Commits: `03d80b2`, `ad56a28`, `b372bdb`, `da13a8f`, `93784df`
- Estado: vigente

## Contexto

El informe de clientes antiguo se eliminó en enero de 2025 (`394c5c0`). En 2026 se quisieron paneles con muchos gráficos que necesitan joins y SQL propio.

## Decisión

Los paneles construyen objetos `Report` en memoria y activan `Report::activateAdvancedReport(true)`, que permite `addCustomJoin()`, `addCustomSql()` y filtros `IN`/`NOT IN` sin guardarlos en base de datos. Los controladores heredan de `Core\Template\Controller`.

## Consecuencias

- El flag es estático y global a la petición (ver [08](../08-puntos-delicados.md), punto 6).
- Cualquier SQL propio debe escapar con `var2str()` y filtrar por empresa.
