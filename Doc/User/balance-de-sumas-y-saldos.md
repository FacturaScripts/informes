El balance de sumas y saldos (o de comprobación) lista las cuentas con lo que suman al debe y al haber y su saldo en un periodo. Sirve para comprobar que la contabilidad cuadra y para ver cuánto movimiento tiene cada cuenta. Necesita el [plugin Informes](https://facturascripts.com/plugins/informes).

## 📋 Dónde está

Abre el **menú Informes** → **Contabilidad** → **Informes contables** y entra en la pestaña **Sumas y saldos**. Para crear uno tienes los botones **Nuevo** (1) y **Generar** (2).

![Pestaña Sumas y saldos con los botones Nuevo y Generar marcados](../Assets/balance-de-sumas-y-saldos/01-listado.png)

- **Nuevo**: abre un informe en blanco para que lo rellenes tú.
- **Generar**: crea uno por cada ejercicio que no tenga ya uno con sus fechas, llamado «Balance de Sumas y Saldos» más el nombre del ejercicio, con **Sin regularización** y **Sin el cierre** marcadas. Crea también el diario y los tres balances de cada ejercicio.

## ⚙️ Rellenar el informe

Guarda los datos con **Guardar**:

- **Nombre** (1).
- **Nivel** (2): el grado de detalle, explicado más abajo.
- **Desde** (3) y **Hasta** (4): el periodo, obligatorios.
- **Desde subcuenta** y **Hasta subcuenta**: limitan el informe a un tramo de subcuentas.
- **Mostrar saldo apertura** (5): añade una columna con el saldo de apertura de cada línea.
- **Sin apertura** (6), **Sin regularización** (7) y **Sin el cierre** (8): dejan fuera del cálculo los asientos de apertura, de regularización y de cierre.

Con varias empresas aparece también el campo **Empresa**.

![Ficha del balance de sumas y saldos con sus campos y el botón Imprimir marcados](../Assets/balance-de-sumas-y-saldos/02-ficha.png)

### 🧭 El nivel

El nivel **no es lineal**:

- **0**: el máximo detalle, todas las cuentas y todas las subcuentas.
- **1 a 4**: solo cuentas con ese número de dígitos (1 = grupos, 2 = cuentas de dos dígitos…), sin subcuentas. Es lo más resumido.
- **5 en adelante**: muestra las cuentas y agrupa las subcuentas por sus primeros dígitos (el nivel 5 por los 5 primeros, el 6 por los 6…).
- Si el nivel iguala o supera la longitud de subcuenta del ejercicio, sale el detalle completo, como con el 0.

La lista de niveles llega hasta la longitud de subcuenta del ejercicio, con un mínimo de 4.

## 🖨️ Imprimir

Pulsa **Imprimir** (9). Hasta entonces la pantalla solo muestra la configuración. Se genera un PDF; el desplegable junto al botón ofrece otros formatos. Las cuentas salen con sus importes de debe, haber y saldo, más la columna de apertura si la marcaste.

⚠️ Si el periodo no tiene apuntes, el programa avisa con «Sin datos» y no genera el documento.

## Ver también

- [Libro diario y mayor](libro-diario-y-mayor.md)
- [Balance de situación](balance-de-situacion.md)
- [Los códigos de balances](codigos-de-balances.md)
