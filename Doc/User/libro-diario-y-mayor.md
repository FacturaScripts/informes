El plugin Informes genera el **diario** contable (todos los apuntes de un periodo, ordenados por asiento) y el **mayor** de una cuenta o subcuenta (sus apuntes). Los dos salen del mismo informe, que puedes guardar con sus fechas y filtros para volver a imprimirlo cuando quieras. Si no ves el menú **Informes**, instala y activa el [plugin Informes](https://facturascripts.com/plugins/informes).

## 📋 Dónde está

Abre el **menú Informes** (1) → **Contabilidad** (2) → **Informes contables** (3). La primera pestaña es **Diario**.

![Menú Informes, submenú Contabilidad e Informes contables](../Assets/libro-diario-y-mayor/01-menu.png)

## ➕ Crear un diario

En la pestaña **Diario** tienes dos formas de crearlo (los botones están marcados en la captura):

1. **Nuevo** (1): abre un diario en blanco para que pongas tú el nombre, las fechas y los filtros.
2. **Generar** (2): crea un diario por cada ejercicio que no tenga ya uno con las mismas fechas y empresa, con el nombre «Diario» seguido del nombre del ejercicio. El mismo botón crea también las sumas y saldos y los tres balances de cada ejercicio, y avisa de cuántos informes ha añadido.

![Pestaña Diario con los botones Nuevo y Generar marcados](../Assets/libro-diario-y-mayor/02-listado.png)

## ⚙️ Rellenar el diario

Los datos se guardan con el botón **Guardar**:

- **Nombre** (1): el título del informe.
- **Agrupación** (2): **No agrupar** (cada apunte en su línea), **Agrupar por cuentas** o **Agrupar por subcuenta**.
- **Desde** (3) y **Hasta** (4): el periodo. Son obligatorios.
- **Desde subcuenta** y **Hasta subcuenta**: limitan el informe a un tramo de subcuentas.
- **Desde asiento** (5) y **Hasta asiento**: limitan el informe a un tramo de números de asiento.

Si rellenas solo el «Desde» de subcuenta o de asiento, el programa usa ese mismo valor como final: sale una única subcuenta o un único asiento, no «desde ahí en adelante». El informe usa el ejercicio que contiene la fecha **Desde**, y si el periodo cruza dos ejercicios solo entran los del primero.

Si tienes varias empresas, aparece también el campo **Empresa**. El campo **Canal** existe pero está oculto: si lo rellenas, solo entran los asientos de ese canal.

![Ficha del diario con sus campos y el botón Imprimir marcados](../Assets/libro-diario-y-mayor/03-ficha.png)

## 🖨️ Imprimir el diario

Pulsa **Imprimir** (6). Hasta que lo pulses, debajo solo ves la pestaña **Imprimir** con un aviso: la pantalla muestra la configuración, no el resultado. Por defecto se genera un PDF; el desplegable junto al botón ofrece los demás formatos de exportación.

⚠️ Un periodo sin apuntes genera el diario vacío o con los totales a cero; «Sin datos» solo sale si no existe un ejercicio que contenga la fecha **Desde**. El diario no distingue el estado de los asientos ni deja fuera los de apertura, regularización o cierre.

## 📒 Imprimir el mayor de una cuenta o subcuenta

El mayor se pide desde la propia cuenta, sin crear ningún informe:

1. Abre el **menú Contabilidad** → **Cuentas contables** y entra en la cuenta. En su pestaña **Subcuentas** (si tiene subcuentas) o, si abres una subcuenta, en su pestaña de partidas (si tiene apuntes), está el botón que abre la ventana titulada **Diario**. Hace falta permiso para imprimir o exportar.
2. Elige **Desde** (1) y **Hasta** (2) (por defecto, las fechas del ejercicio de la cuenta), la **Agrupación** (3), que solo ofrece **No agrupar** o **Agrupar por subcuenta**, y el **Formato** (4).
3. Pulsa **Aceptar** (5).

![Ventana Diario de una cuenta con las fechas, la agrupación y el formato](../Assets/libro-diario-y-mayor/04-mayor-cuenta.png)

Solo se genera ese tramo de fechas y esa cuenta, no todo el diario. Con **No agrupar** desde una cuenta no sale la columna de saldo; aparece si filtras por una subcuenta. Como el diario, el mayor no distingue el estado de los asientos ni excluye los de apertura, regularización o cierre.

## Ver también

- [Balance de sumas y saldos](balance-de-sumas-y-saldos.md)
- [Balance de situación](balance-de-situacion.md)
- [Los códigos de balances](codigos-de-balances.md)
