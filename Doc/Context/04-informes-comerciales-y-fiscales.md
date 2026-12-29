# Informes comerciales, fiscales y de tesorería

Un controlador por informe, casi todos de solo lectura. Cuelgan del menú `reports`; contabilidad (`ReportTreasury`, `ReportBooks`, `ListReportAccounting`) del submenú `accounting` y contactos del `crm` (`1232ca7`).

## Cómo es hoy

| Controlador | Qué muestra | Notas |
|---|---|---|
| `ReportResult` + `Lib/Informes/*ResultReport.php` | Resultado (ventas, gastos, familias, cuentas) mes a mes frente al año anterior | La página carga bloques por AJAX (`load-summary`, `load-sales`, `load-account`...). Los gastos salen de asientos con la cuenta especial `COMPRA` (`faf9531`); las ventas, de líneas de factura sin suplidos (`7fc1f1c`) |
| `ReportTaxes` | Desglose de IVA, recargo e IRPF por factura, exportable a PDF y Excel | Reproduce el cálculo del core para REBU, agencias de viajes y autorepercusión. Comprueba los totales contra la cabecera de las facturas (`MAX_TOTAL_DIFF`) |
| `ReportTreasury` | Tesorería (cajas y bancos), cobros y pagos pendientes, impuestos, resultado actual | Lee los modelos 111, 115 y 303 de los plugins Modelo111, Modelo115 y Modelo303 si están activos; las retenciones se restan (`77d8b10`) |
| `ReportBooks` | Libros de ingresos y de gastos en CSV | Gastos: partidas `6%` de asientos que no son regularización ni cierre; incluye rectificativas (`807e29e`) |
| `ReportBreakdown` | Desglose de compras y ventas por documento, producto, familia, cliente... | El más grande (~1100 líneas). Filtra por variante o familia con subconsultas `IN` para no multiplicar el neto (`1cf2c8f`). `Lib/Informes/BreakdownSubject` da el título, el nombre y el enlace del cliente (ventas) o del proveedor (compras): pueden compartir código, así que nunca se busca un proveedor entre los clientes |
| `ReportProducto` + `Model/Join/*Producto` | Ventas y compras por producto y almacén | Neto de línea con los descuentos globales `dtopor1/2` (`60d8338`) |
| `ReportTransport` | Documentos por agencia de transporte | Creado en 2022 (`a77fe14`) |
| `ReportCustomers`, `ReportSuppliers`, `ReportAgents`, `ReportContacts` | Paneles con gráficos ApexCharts hechos con `Report` en modo avanzado | Empresa obligatoria (`de4d818`, `5b3a045`), salvo en contactos. Agentes filtra por periodo y muestra una tabla con neto, documentos y variación frente a las mismas fechas del año anterior (SQL propio); los documentos sin agente van aparte y no suman. Añade comisiones y liquidaciones si está el plugin Comisiones; clientes y proveedores siguen el mismo diseño y añaden deuda, distribución y cartera; contactos cuenta altas y usa CRM si está activo |

### Impuestos: regímenes especiales

`ReportTaxes` replica `CalculatorModSpain` para que el informe cuadre con las facturas:

- REBU (bienes usados) y agencias de viajes: el IVA va sobre el margen (`2262752`, `5e043b3`).
- Compras con autorepercusión (intracomunitaria de bienes o servicios, inversión del sujeto pasivo), solo en empresas españolas: cuota y recargo a cero; la cuota autorepercutida va aparte como dato informativo (`8fe77cd`).
- Suplidos: no suman a neto ni a impuestos; salen en su columna.
- Desde octubre de 2026 se desglosa y filtra por operación y por excepción de IVA, y el PDF lleva una tabla de totales por impuesto (`38e0a1b`, `c1a787d`, `708a82e`, `8512428`).

### Paneles por periodo

Los cuatro paneles comparten `Lib/Informes/PeriodReportTrait.php` (empresa, fechas, comparación con el año anterior y `buildRanking()`) y `View/Macro/PeriodReport.html.twig` (filtro, pestañas, indicadores, tabla y gráficas). Un panel nuevo de este tipo debe reutilizarlos.

Clientes y proveedores son el mismo panel: `Lib/Informes/SubjectReportTrait.php` hace las consultas y `View/Master/SubjectReport.html.twig` las pinta. Cada controlador solo indica sus tablas (`$subject`) y cada vista, sus textos.

- La deuda (`loadDebts()`) es el total de las facturas sin pagar menos los recibos pagados, igual que `CustomerRiskTools::getInvoicesRisk()` del core; antes no se descontaban los pagos parciales.
- El país y la provincia de las compras salen del contacto del proveedor: `facturasprov` no tiene esas columnas en 2026.1, la versión mínima (se añadieron al core el 30-06-2026).

`ReportContacts` reutiliza el periodo, las macros y el mapa, pero no el ranking por importes: cuenta altas. No filtra por empresa porque `contactos` no la tiene. Las consultas de fuentes e intereses solo se ejecutan con el plugin CRM activo.

## Por qué

- Impuestos y Productos vivían en el core y pasaron al plugin en febrero de 2026 (`0fc2222`). Los paneles de clientes, proveedores, agentes y contactos se migraron a `Core\Template\Controller` el 30-04-2026 (`93784df`).
- El informe de resultados redondea el neto por línea para cuadrar al céntimo con las facturas (`60d8338`).

## Al cambiarlo

- Un cambio en el cálculo de impuestos del core (`CalculatorModSpain`) obliga a revisar `ReportTaxes` y `Test/main/ReportTaxesTest.php`.
- En SQL propio, usar `$db->var2str(false)` para los booleanos (en PostgreSQL `suplido = 0` falla: `60d8338`, `11a5bc4`) y `castInteger()` para ordenar números guardados como texto.
- Sin tests: `ReportBreakdown` (salvo `BreakdownSubject`), `ReportTransport`, `ReportProducto` y los gráficos. Con tests: agentes, clientes, proveedores, contactos (sin la parte de CRM), impuestos, tesorería, libros, resultados, balances y modelos.
