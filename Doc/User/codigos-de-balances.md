Los balances de situación, de pérdidas y ganancias y de ingresos y gastos no tienen las cuentas fijas: cada apartado se define con un **código de balance**, que lista las cuentas que suma. Si quieres que un apartado use más o menos cuentas, lo cambias aquí. Necesita el [plugin Informes](https://facturascripts.com/plugins/informes).

## 📋 Ver todos los códigos

Abre el **menú Informes** → **Contabilidad** → **Informes contables** y entra en la pestaña **Códigos de balances** (1). El listado se puede ordenar y buscar, y tiene filtros por **Naturaleza** y por **Subtipo**.

![Listado de códigos de balances](../Assets/codigos-de-balances/01-listado.png)

## ✏️ Un código por dentro

Haz clic en un código para abrirlo:

- **Código** (1): su identificador, de 1 a 15 caracteres entre letras, números y los signos `_ + . -`.
- **Naturaleza** (2): **Activo**, **Pasivo**, **Pérdidas y Ganancias** o **Ingresos y Gastos**. Dice a qué balance pertenece.
- **Subtipo** (3): **Abreviado**, **Normal** o **PYMEs**.
- **Cálculo** (4): **positivo** suma debe − haber; **negativo** suma haber − debe; vacío usa debe − haber en el Activo y haber − debe en las demás naturalezas.
- **Descripción 1** (5) a **Descripción 4**, con sus **Nivel 1** a **Nivel 4**: el texto del apartado y de sus subapartados, tal como salen en el balance.

Debajo está la lista **Cuentas** con las cuentas que suma el código. Con **Añadir** (6) incorporas una. Cada cuenta tiene un campo **Restricción** (**Debe** o **Haber**) que hace que solo cuente su saldo deudor o acreedor.

![Código de balance con sus campos y el botón Añadir marcados](../Assets/codigos-de-balances/02-edicion.png)

## 🧮 Los códigos de un balance concreto

Para ver solo los códigos de un tipo y subtipo, abre ese balance: su pestaña **Códigos de balances** lista únicamente los suyos (ver [Balance de situación](balance-de-situacion.md)).

## 📂 Dónde se usa una cuenta

Abre la cuenta (menú **Contabilidad** → **Cuentas contables**) y entra en su pestaña **Balances** (1): muestra los códigos que la incluyen y su restricción.

![Pestaña Balances de una cuenta contable](../Assets/codigos-de-balances/03-cuenta.png)

⚠️ Un código lo usan todos los balances de su naturaleza y subtipo: cambiarlo cambia el resultado de todos ellos, también de los ya guardados.

## Ver también

- [Balance de situación](balance-de-situacion.md)
- [Balance de pérdidas y ganancias](balance-de-perdidas-y-ganancias.md)
- [Balance de ingresos y gastos](balance-de-ingresos-y-gastos.md)
