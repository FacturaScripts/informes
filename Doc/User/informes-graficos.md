Un informe gráfico dibuja los datos de cualquier tabla del programa como un gráfico de líneas, barras, tarta, donut, mapa de árbol o mapa. Tú eliges la tabla, qué va en el eje X (por ejemplo, la fecha agrupada por año) y qué se calcula en el eje Y (por ejemplo, la suma del neto). Además del gráfico, el informe muestra las cifras en tablas con su total.

Para ver varios gráficos a la vez en una sola pantalla, agrúpalos en una [pizarra](pizarras.md).

## 📋 Dónde están los informes gráficos

Ve al **menú Informes** → **Gráficos** (1)(2). La pantalla tiene dos pestañas: **Gráficos**, con todos los informes, y **Pizarra**, con las pizarras.

![Menú Informes con la opción Gráficos](../Assets/informes-graficos/01-menu-graficos.png)

En la pestaña **Gráficos** tienes el botón **Nuevo** (1), para crear un informe, y el botón **Generar** (2). Este último crea de una vez los informes y las pizarras más habituales (altas, totales por fecha, por almacén, por serie, por estado y por país de contactos, clientes, proveedores y documentos de compra y venta) y las pizarras anuales y mensuales de ventas y compras. Pide confirmación y, si lo pulsas otra vez, no duplica lo que ya existe.

![Listado de informes gráficos con los botones Nuevo y Generar marcados](../Assets/informes-graficos/02-listado-graficos.png)

El listado se puede ordenar por nombre o por fecha de creación, buscar por nombre, tabla o columnas, y filtrar por tipo, tabla, columnas y operaciones.

## 📊 Crear un informe gráfico

En este ejemplo se calcula el importe neto de las facturas de venta agrupado por año.

1. Pulsa **Nuevo** y escribe el **Nombre** del informe (1).
2. Elige el **Tipo** de gráfico (2): **Líneas**, **Barras**, **Donut**, **Mapa**, **Tarta** o **Mapa de árbol**.
3. Elige la **Tabla** de la que leer los datos (3). Para el ejemplo, **Facturas de clientes**.
4. Pulsa **Guardar** (4).

![Formulario de un informe nuevo con nombre, tipo, tabla y Guardar marcados](../Assets/informes-graficos/03-nuevo-informe.png)

Al guardar aparecen el resto de opciones. Para el ejemplo elige:

1. **Columna X** (1): `fecha`.
2. **Operación sobre X** (2): **Agrupar por año**.
3. **Columna Y** (3): `neto`.
4. **Operación sobre Y** (4): **Suma**.

Pulsa **Guardar** y debajo, en la pestaña **Gráfico**, aparece el gráfico con el neto de cada año y, bajo él, una tabla con las cifras y su total. Cuando el eje Y suma o cuenta y el eje X agrupa por día, semana, meses o año, la tabla añade además una columna con el saldo acumulado.

![Informe de neto por año con las columnas y operaciones de los ejes marcadas](../Assets/informes-graficos/04-configuracion-informe.png)

### Operaciones sobre el eje X

La operación sobre X decide cómo se agrupan los valores de la columna X:

- **Agrupar por día**, **por semana**, **por mes**, **por meses** y **por año**, para columnas de fecha. Ten en cuenta la diferencia: **Agrupar por mes** reúne cada mes del año (01 a 12) de todos los años en una sola barra, mientras que **Agrupar por meses** separa cada mes de cada año (por ejemplo, 2026-03). **Agrupar por hora** reúne por hora del día (en pantalla esta opción se ve con su nombre técnico, `group-by-hour`).
- Las variantes **(unixtime)** hacen lo mismo con columnas que guardan la fecha como número de segundos.
- **Tiene valor** y **No tiene valor** separan los registros según la columna esté rellena o vacía.
- Si la dejas en blanco, se agrupa por el valor de la columna tal cual (por ejemplo, por serie o por país).

### Operaciones sobre el eje Y

**Suma**, **Media**, **Máximo** y **Mínimo** se aplican a la **Columna Y**. La operación de contar (en pantalla se ve como `count`) cuenta los registros. Si dejas la columna Y y su operación en blanco, el informe cuenta los registros de cada grupo; si eliges una columna Y y dejas la operación en blanco, se suma.

### Tipo mapa

El tipo **Mapa** necesita que la columna X sea un país (por ejemplo, `codpais`) y dibuja los valores sobre un mapamundi. Para ello carga la librería de mapas desde internet, así que sin conexión no se pinta.

## 🔎 Filtros

Para limitar los datos del informe, por ejemplo a las facturas de 2026, abre la pestaña **Filtros** (1) y pulsa **Añadir** (2). Cada filtro tiene una **Columna**, un **Operador** y un **Valor**. Para el ejemplo, añade dos filtros: `fecha` `>=` `2026-01-01` y `fecha` `<=` `2026-12-31`. Después cambia la **Operación sobre X** a **Agrupar por meses** para ver el año 2026 mes a mes.

![Pestaña Filtros con dos filtros de fecha](../Assets/informes-graficos/05-filtros.png)

Los operadores disponibles son `=`, `!=`, `>`, `>=`, `<`, `<=`, la coincidencia parcial y las comprobaciones de valor vacío y no vacío, que en pantalla se ven como `like`, `is-null` e `is-not-null`. Las fechas se escriben como año-mes-día.

En el **Valor** puedes escribir una fecha dinámica en lugar de una fija, para que el gráfico se mantenga al día solo. Algunas de las que ofrece el desplegable son `{today}`, `{-7 days}`, `{-1 month}`, `{-1 year}`, `{first day of this month}`, `{first day of this year}` y `{last day of last year}`.

Cada fila se guarda con su propio botón de guardar, y el botón de la papelera la elimina.

## 📑 Copiar un informe

Para crear un informe parecido a otro, ábrelo y pulsa **Copiar** (1). El programa crea un informe nuevo con el mismo nombre más el sufijo ` (copy)`, la misma tabla, tipo, columnas y operaciones, y con una copia de sus filtros. El campo **Comparado** no se copia.

![Botón Copiar de un informe](../Assets/informes-graficos/06-boton-copiar.png)

La pestaña **Relacionado** de un informe lista los demás informes que usan la misma tabla.

## ⚖️ Comparar dos informes

Para comparar, por ejemplo, 2026 con 2024:

1. Crea el informe de cada año, con la **Operación sobre X** en **Agrupar por mes**, y los filtros de fechas de su año. Puedes crear uno y copiarlo para el otro, cambiando después los filtros.
2. Abre el informe principal y, en el campo **Comparado** (1), elige el otro informe.
3. Pulsa **Guardar**.

El gráfico muestra las dos series y una tercera con la diferencia (el valor del informe principal menos el comparado), y debajo aparecen las tres tablas: la del informe, la del comparado y la **Diferencia**, con los valores positivos en verde y los negativos en rojo.

![Informe de 2026 comparado con el de 2024](../Assets/informes-graficos/07-informe-comparado.png)

⚠️ Los valores se emparejan por el texto del eje X. Si agrupas **por meses**, cada mes lleva su año (2026-01 frente a 2024-01) y no coinciden entre sí; usa **Agrupar por mes** para que el 01 de un año se compare con el 01 del otro.

## 🗑️ Borrar un informe

Al borrar un informe se eliminan también sus filtros y sus líneas en las pizarras que lo usaban. Los informes no se borran al borrar una pizarra.

## 🔐 Permisos

Al instalar el plugin el programa crea el rol **Informes**, con acceso a los gráficos, las pizarras y la mayoría de los informes. Las acciones **Generar**, **Asistente** y **Copiar** exigen además permiso para modificar.

## Ver también

- [Cómo agrupar gráficos en una pizarra](pizarras.md)
