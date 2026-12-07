El balance de pérdidas y ganancias muestra los ingresos y los gastos de un periodo y el resultado final, para ver la rentabilidad del mes, del trimestre o del año. Se crea igual que el [balance de situación](balance-de-situacion.md), eligiendo otro tipo. Necesita el [plugin Informes](https://facturascripts.com/plugins/informes).

## 📋 Dónde está

Abre el **menú Informes** → **Contabilidad** → **Informes contables** y entra en la pestaña **Balances**. Pulsa **Nuevo** para crear uno a mano o **Generar** (pide confirmación y permiso de modificación) para que el programa cree los balances de cada ejercicio que no los tenga (entre ellos «Pérdidas y Ganancias» más el nombre del ejercicio). La captura de esa pestaña está en el [balance de situación](balance-de-situacion.md).

## ⚙️ Rellenar el balance

En la ficha, guarda los datos con **Guardar**:

- **Nombre** (1).
- **Tipo** (2): elige **Pérdidas y Ganancias**.
- **Subtipo** (3): **Abreviado**, **Normal** o **PYMEs**. Cada uno usa su propio conjunto de [códigos de balances](codigos-de-balances.md).
- **Desde** (4) y **Hasta** (5): el periodo.
- **Comparativo** (6): añade las cifras del mismo periodo un año antes, si existe un ejercicio que lo contenga; si no existe, la columna no sale. Viene marcado por defecto.

![Ficha del balance de pérdidas y ganancias](../Assets/balance-de-perdidas-y-ganancias/01-ficha.png)

## 🖨️ Imprimir

Pulsa **Imprimir** (7). Se genera un PDF con los apartados y su resultado; el desplegable del botón ofrece otros formatos. Debajo de la ficha, la pestaña **Códigos de balances** muestra los apartados de este tipo y subtipo y sus cuentas.

## 🧮 Qué cuenta el balance

- Usa el ejercicio que contiene la fecha **Desde**. Si el periodo cruza dos ejercicios, solo suma el primero.
- Deja fuera los asientos de regularización y de cierre. El asiento de apertura sí entra.
- La cuenta 129 (resultado del ejercicio) se calcula aparte, sumando las cuentas 6 y 7.
- Un apartado cuyo total es 0 no aparece.
- Una cuenta con **Restricción** solo cuenta si su saldo es deudor (**Debe**) o acreedor (**Haber**), según la restricción.

⚠️ Un periodo sin apuntes genera el balance con ceros; «Sin datos» solo sale si no existe un ejercicio que contenga la fecha **Desde**. Si no hay códigos para ese subtipo, avisa de ello y te manda a **Códigos de balances**.

## Ver también

- [Balance de situación](balance-de-situacion.md)
- [Balance de ingresos y gastos](balance-de-ingresos-y-gastos.md)
- [Los códigos de balances](codigos-de-balances.md)
