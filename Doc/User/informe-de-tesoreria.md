El informe de tesorería es un panel de solo lectura que reúne, para un ejercicio, los saldos de caja y bancos, lo pendiente de cobrar y pagar, una estimación de impuestos y el resultado del ejercicio. Se calcula al abrirlo desde la contabilidad y las facturas; no hay nada que rellenar.

## 📋 Dónde está el informe

Ve al **menú Informes** → **Contabilidad** (1) → **Tesorería** (2).

![Menú Informes, Contabilidad, Tesorería](../Assets/informe-de-tesoreria/01-menu-tesoreria.png)

## ✅ Elegir el ejercicio y leer los bloques

El selector de ejercicio está arriba a la izquierda; al cambiarlo, la página se recarga con ese ejercicio. Al abrirla se elige el primer ejercicio, por orden de empresa, cuya fecha de fin es del año en curso.

La página se divide en seis bloques:

1. **Tesorería** (1): saldo de cada subcuenta de bancos (cuenta 572) y de caja (las de la cuenta especial CAJA), con sus totales.
2. **Gastos y cobros pendientes** (2): recibos de proveedor y de cliente sin pagar con fecha dentro del ejercicio, más los saldos de las cuentas 465 (nóminas), 476 y 471 (Seguridad Social).
3. **Impuestos** (3): IRPF de los modelos 111 y 115, IVA del modelo 303, impuesto de sociedades del ejercicio actual (modelo 202) y del anterior (modelo 200), calculados con la contabilidad y el tipo de sociedades del ejercicio. Ese tipo se define en el campo **Impuesto de sociedades** (de 0 a 100) de la ficha del ejercicio; si está vacío, se usa 0. En el ejercicio actual la base es ventas menos gastos, sin restar amortizaciones; si es negativa, el impuesto es 0. En el anterior, la base sale de las cuentas 129 y 121 del ejercicio seleccionado.
4. **Resultados situación tesorería a corto plazo** (4): suma de la tesorería, los gastos y cobros pendientes y los impuestos anteriores.
5. **Reservas + resultados ejercicios** (5): reservas legal y voluntarias y resultado del ejercicio anterior.
6. **Resultados ejercicio actual** (6): ventas, gastos, amortizaciones, resultado antes de impuestos y después de impuestos.

![Los seis bloques del informe de tesorería](../Assets/informe-de-tesoreria/02-bloques.png)

Los importes negativos salen en rojo. En el bloque **Impuestos**, lo que tienes que ingresar por los modelos 111, 115, 303, 202 y 200 aparece en negativo y resta en **Resultados situación tesorería a corto plazo**. Las ventas son el neto de las facturas de venta del ejercicio y los gastos, el saldo de las subcuentas que empiezan por 6.

## ⚠️ Cosas a tener en cuenta

- Las líneas de IRPF y de IVA dependen de los plugins **Modelo111**, **Modelo115** y **Modelo303**. Si no están activados o actualizados, la línea sale a cero con un aviso bajo ella.
- Es una estimación orientativa, no un modelo presentado: contrástala con tu contabilidad.
- Con varias empresas, los recibos pendientes, las ventas totales y los saldos contables de gastos, impuestos y reservas (cuentas 6, 465, 476, 471, 473, 4709, 112, 113, 121, 129, 680 y 681) no se filtran por empresa ni por ejercicio, solo por fecha, así que pueden mezclar datos de todas. Los saldos de caja y bancos sí van por las subcuentas del ejercicio. Con una sola empresa no hay problema.
- Los gastos (cuentas 6) incluyen los asientos de regularización y de cierre: en un ejercicio ya regularizado pueden salir a 0.
- Si no existe un ejercicio que corresponda a la selección, se muestran los seis bloques con todo a 0.

## Ver también

- [Informe de resultados](informe-de-resultados.md)
- [Informe de impuestos](informe-de-impuestos.md)
- [Balance de situación](balance-de-situacion.md)
