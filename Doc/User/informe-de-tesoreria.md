El informe de tesorería es un panel de solo lectura que reúne, para un ejercicio, los saldos de caja y bancos, lo pendiente de cobrar y pagar, una estimación de impuestos y el resultado del ejercicio. Se calcula al abrirlo desde la contabilidad y las facturas; no hay nada que rellenar.

## 📋 Dónde está el informe

Ve al **menú Informes** → **Contabilidad** (1) → **Tesorería** (2).

![Menú Informes, Contabilidad, Tesorería](../Assets/informe-de-tesoreria/01-menu-tesoreria.png)

## ✅ Elegir el ejercicio y leer los bloques

El selector de ejercicio está arriba a la izquierda; al cambiarlo, la página se recarga con ese ejercicio. Al abrirla se elige el ejercicio del año en curso.

La página se divide en seis bloques:

1. **Tesorería** (1): saldo de cada subcuenta de caja y de bancos (cuenta 572), con sus totales.
2. **Gastos y cobros pendientes** (2): recibos de proveedor y de cliente sin pagar con fecha dentro del ejercicio, más los saldos de las cuentas 465 (nóminas), 476 y 471 (Seguridad Social).
3. **Impuestos** (3): IRPF de los modelos 111 y 115, IVA del modelo 303, impuesto de sociedades del ejercicio actual (modelo 202) y del anterior (modelo 200), calculados con la contabilidad y el tipo de sociedades del ejercicio.
4. **Resultados situación tesorería a corto plazo** (4): suma de la tesorería, los gastos y cobros pendientes y los impuestos anteriores.
5. **Reservas + resultados ejercicios** (5): reservas legal y voluntarias y resultado del ejercicio anterior.
6. **Resultados ejercicio actual** (6): ventas, gastos, amortizaciones, resultado antes de impuestos y después de impuestos.

![Los seis bloques del informe de tesorería](../Assets/informe-de-tesoreria/02-bloques.png)

Los importes negativos salen en rojo. Las ventas son el neto de las facturas de venta del ejercicio y los gastos, el saldo de las subcuentas que empiezan por 6.

## ⚠️ Cosas a tener en cuenta

- Las líneas de IRPF y de IVA dependen de los plugins **Modelo111**, **Modelo115** y **Modelo303**. Si no están activados o actualizados, la línea sale a cero con un aviso bajo ella.
- Es una estimación orientativa, no un modelo presentado: contrástala con tu contabilidad.
- Con varias empresas, los recibos pendientes y las ventas totales no se filtran por empresa, así que pueden mezclar datos de todas. Con una sola empresa no hay problema.
- Si no existe un ejercicio que corresponda a la selección, la página aparece vacía.

## Ver también

- [Informe de resultados](informe-de-resultados.md)
- [Informe de impuestos](informe-de-impuestos.md)
- [Balance de situación](balance-de-situacion.md)
