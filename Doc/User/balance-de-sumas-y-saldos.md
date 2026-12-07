El balance de sumas y saldos (o de comprobación) lista las cuentas con lo que suman al debe y al haber y su saldo en un periodo. Sirve para comprobar que la contabilidad cuadra y para ver cuánto movimiento tiene cada cuenta. Necesita el [plugin Informes](https://facturascripts.com/plugins/informes).

## 📋 Dónde está

Abre el **menú Informes** → **Contabilidad** → **Informes contables** y entra en la pestaña **Sumas y saldos**. Para crear uno tienes los botones **Nuevo** (1) y **Generar** (2).

![Pestaña Sumas y saldos con los botones Nuevo y Generar marcados](../Assets/balance-de-sumas-y-saldos/01-listado.png)

- **Nuevo**: abre un informe en blanco para que lo rellenes tú.
- **Generar**: crea uno por cada ejercicio que no tenga ya uno con sus fechas, llamado «Balance de Sumas y Saldos» más el nombre del ejercicio, con **Sin apertura**, **Sin regularización** y **Sin el cierre** marcadas. Crea también el diario y los tres balances de cada ejercicio. Pide confirmación y permiso de modificación.

## ⚙️ Rellenar el informe

Guarda los datos con **Guardar**:

- **Nombre** (1).
- **Nivel** (2): el grado de detalle, explicado más abajo.
- **Desde** (3) y **Hasta** (4): el periodo, obligatorios.
- **Desde subcuenta** y **Hasta subcuenta**: limitan el informe a un tramo de subcuentas. Si rellenas solo **Desde subcuenta**, el programa usa ese mismo valor como final y sale una única subcuenta.
- **Mostrar saldo apertura** (5): añade una columna con el saldo de apertura. Solo lo traen las subcuentas y los grupos de subcuentas (las filas de cuenta muestran 0) y se toma del primer asiento de apertura del ejercicio.
- **Sin apertura** (6), **Sin regularización** (7) y **Sin el cierre** (8): dejan fuera del cálculo los asientos de apertura, de regularización y de cierre.

Con varias empresas aparece también el campo **Empresa**.

![Ficha del balance de sumas y saldos con sus campos y el botón Imprimir marcados](../Assets/balance-de-sumas-y-saldos/02-ficha.png)

### 🧭 El nivel

El nivel **no es lineal**:

- **0**: el máximo detalle, todas las cuentas y todas las subcuentas.
- **1 a 4**: las cuentas de hasta ese número de dígitos (el 2 incluye también los grupos de un dígito; el 3, los de uno, dos y tres), sin subcuentas. Es lo más resumido.
- **5 en adelante**: muestra las cuentas y agrupa las subcuentas por sus primeros dígitos (el nivel 5 por los 5 primeros, el 6 por los 6…).
- Si el nivel iguala o supera la longitud de subcuenta del ejercicio, sale el detalle completo, como con el 0.

El informe usa el ejercicio que contiene la fecha **Desde**: si el periodo cruza dos ejercicios, solo suma el primero.

## 🖨️ Imprimir

Pulsa **Imprimir** (9). Hasta entonces la pantalla solo muestra la configuración. Se genera un PDF; el desplegable junto al botón ofrece otros formatos. Las cuentas salen con sus importes de debe, haber y saldo, más la columna de apertura si la marcaste.

⚠️ Un periodo sin apuntes genera el informe con ceros; «Sin datos» solo sale si no existe un ejercicio que contenga la fecha **Desde**.

## Ver también

- [Libro diario y mayor](libro-diario-y-mayor.md)
- [Balance de situación](balance-de-situacion.md)
- [Los códigos de balances](codigos-de-balances.md)
