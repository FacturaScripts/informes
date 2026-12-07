El balance de ingresos y gastos recoge los ingresos y gastos imputados directamente al patrimonio neto, que se presentan junto a la cuenta de pérdidas y ganancias. Se crea igual que el [balance de situación](balance-de-situacion.md), eligiendo otro tipo. Necesita el [plugin Informes](https://facturascripts.com/plugins/informes).

## 📋 Dónde está

Abre el **menú Informes** → **Contabilidad** → **Informes contables** y entra en la pestaña **Balances**. Pulsa **Nuevo** para crear uno a mano o **Generar** (pide confirmación y permiso de modificación) para que el programa cree los balances de cada ejercicio que no los tenga (entre ellos «Ingresos y Gastos» más el nombre del ejercicio). La captura de esa pestaña está en el [balance de situación](balance-de-situacion.md).

## ⚙️ Rellenar el balance

En la ficha, guarda los datos con **Guardar**:

- **Nombre** (1).
- **Tipo** (2): elige **Ingresos y Gastos**.
- **Subtipo** (3): **Abreviado**, **Normal** o **PYMEs**.
- **Desde** (4) y **Hasta** (5): por ejemplo, 01/01/2026 y 31/12/2026 para el año 2026.
- **Comparativo** (6): añade las cifras del mismo periodo un año antes, si existe un ejercicio que lo contenga; si no existe, la columna no sale. Viene marcado por defecto.

![Ficha del balance de ingresos y gastos](../Assets/balance-de-ingresos-y-gastos/01-ficha.png)

## 🖨️ Imprimir

Pulsa **Imprimir** (7). Se genera un PDF; el desplegable del botón ofrece otros formatos. Las cuentas que suma cada apartado se ven y se cambian en [Los códigos de balances](codigos-de-balances.md).

## 🧮 Qué cuenta el balance

- Usa el ejercicio que contiene la fecha **Desde**. Si el periodo cruza dos ejercicios, solo suma el primero.
- Deja fuera los asientos de regularización y de cierre. El asiento de apertura sí entra.
- La cuenta 129 (resultado del ejercicio) se calcula aparte, sumando las cuentas 6 y 7.
- Un apartado cuyo total es 0 no aparece.
- Una cuenta con **Restricción** solo cuenta si su saldo es deudor (**Debe**) o acreedor (**Haber**), según la restricción.

⚠️ Un periodo sin apuntes genera el balance con ceros; «Sin datos» solo sale si no existe un ejercicio que contenga la fecha **Desde**. Si faltan importes, revisa que las fechas cubran el periodo y que las cuentas estén en algún código del balance.

## Ver también

- [Balance de situación](balance-de-situacion.md)
- [Balance de pérdidas y ganancias](balance-de-perdidas-y-ganancias.md)
- [Los códigos de balances](codigos-de-balances.md)
