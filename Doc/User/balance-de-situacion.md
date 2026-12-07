El balance de situación muestra qué tiene la empresa (activo) y de dónde procede (patrimonio neto y pasivo) en un periodo, normalmente un ejercicio. El plugin Informes lo calcula a partir de la contabilidad y de los [códigos de balances](codigos-de-balances.md), que dicen qué cuentas suma cada apartado. Necesita el [plugin Informes](https://facturascripts.com/plugins/informes).

## 📋 Dónde está

Abre el **menú Informes** → **Contabilidad** → **Informes contables** y entra en la pestaña **Balances**. Esa pestaña guarda los tres tipos de balance (situación, pérdidas y ganancias e ingresos y gastos); el filtro **Tipo** de la lista permite quedarte con uno.

![Pestaña Balances con los botones Nuevo y Generar marcados](../Assets/balance-de-situacion/01-listado.png)

- **Nuevo** (1): abre un balance en blanco.
- **Generar** (2): pide confirmación y permiso de modificación, y crea los tres balances de cada ejercicio que no los tenga (por ejemplo «Balance de Situación 2026»), con las fechas del ejercicio y el comparativo activado. El mismo botón está también en las pestañas **Diario** y **Sumas y saldos**.

## ⚙️ Rellenar el balance

Guarda los datos con **Guardar**:

- **Nombre** (1).
- **Tipo** (2): elige **Balance de Situación**.
- **Subtipo** (3): **Abreviado**, **Normal** o **PYMEs**. Por defecto es PYMEs, o Abreviado si la empresa es persona física.
- **Desde** (4) y **Hasta** (5): el periodo.
- **Comparativo** (6): añade las cifras del mismo periodo un año antes, si existe un ejercicio que lo contenga; si no existe, la columna no sale. Viene marcado por defecto.

Con varias empresas aparece también el campo **Empresa**. El campo **Canal** está oculto: si lo rellenas, solo cuentan los asientos de ese canal.

![Ficha del balance de situación con sus campos y el botón Imprimir marcados](../Assets/balance-de-situacion/02-ficha.png)

## 🖨️ Imprimir

Pulsa **Imprimir** (7) y se genera el balance en PDF con las filas por niveles. El desplegable del botón ofrece otros formatos. Hasta que lo pulses, la pestaña **Imprimir** solo recuerda que hay que usar el botón.

## 🧮 Qué cuenta el balance

- Usa el ejercicio que contiene la fecha **Desde**. Si el periodo cruza dos ejercicios, solo suma el primero.
- Deja fuera los asientos de regularización y de cierre. El asiento de apertura sí entra.
- La cuenta 129 (resultado del ejercicio) toma el resultado del asiento de regularización del periodo; si no existe, lo calcula sumando las cuentas 6 y 7.
- El balance solo se genera si hay códigos de **Activo** y de **Pasivo** para el subtipo.
- Un apartado cuyo total es 0 no aparece.
- Una cuenta con **Restricción** solo cuenta si su saldo es deudor (**Debe**) o acreedor (**Haber**), según la restricción.

⚠️ Un periodo sin apuntes genera el balance con ceros; «Sin datos» solo sale si no existe un ejercicio que contenga la fecha **Desde**. Si no existen códigos de balance para ese subtipo, avisa de que no hay códigos y te manda a la pestaña **Códigos de balances**.

## 🧩 Qué cuentas entran en cada apartado

Debajo de la ficha está la pestaña **Códigos de balances** (1), con los códigos del tipo y subtipo del balance. Ahí ves los apartados y, al abrir uno, sus cuentas. Desde esta pestaña solo puedes abrir los códigos, no crearlos ni borrarlos. Cómo cambiarlos está en [Los códigos de balances](codigos-de-balances.md).

![Pestaña Códigos de balances dentro de la ficha del balance](../Assets/balance-de-situacion/03-codigos.png)

## 🛠️ Si el balance no cuadra

Con el modo depuración activado y el balance ya guardado, la ficha muestra un botón **Encontrar problemas**. Al pulsarlo avisa de cuentas con el padre mal puesto, de subcuentas cuyo código no empieza por el de su cuenta (y, a modo informativo, de subcuentas con saldo que también podrían pertenecer a otra cuenta más larga) y de cuentas con saldo que no están en ningún apartado del balance. Esta última comprobación ignora las cuentas 6 y 7, usa el saldo acumulado de las subcuentas (no el del periodo) y solo mira el ejercicio que contiene la fecha **Desde**. Es una pista para saber por dónde mirar, no una corrección.

## Ver también

- [Balance de pérdidas y ganancias](balance-de-perdidas-y-ganancias.md)
- [Balance de ingresos y gastos](balance-de-ingresos-y-gastos.md)
- [Balance de sumas y saldos](balance-de-sumas-y-saldos.md)
- [Los códigos de balances](codigos-de-balances.md)
