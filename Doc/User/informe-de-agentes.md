El informe de agentes es un panel de solo lectura con las ventas de tus agentes comerciales: cuánto ha vendido cada uno, con cuántos documentos y cómo va respecto al año anterior. Con el plugin Comisiones activo añade además las comisiones y las liquidaciones.

## 📋 Dónde está el informe

Ve al **menú Informes** (1) → **Agentes** (2).

![Menú Informes con la opción Agentes](../Assets/informe-de-agentes/01-menu-agentes.png)

⚠️ Al instalar el plugin, el rol **Informes** no incluye esta pantalla. Si un usuario con ese rol no ve el informe de agentes, dale acceso a mano desde su ficha de usuario.

## ✅ Elegir el periodo y la empresa

Arriba a la derecha tienes los botones **Este mes**, **Este año** y **El año pasado** (1), que se aplican al pulsarlos. Para ver otro periodo, elige las fechas **Desde** (2) y **Hasta** (3). Si tienes varias empresas, verás además un selector de empresa (4), que recarga el informe al cambiarlo y empieza en la predeterminada. Con **Filtrar** (5) aplicas las fechas. Al entrar se muestra desde el 1 de enero hasta hoy.

![Filtros del informe: periodos rápidos, fechas, empresa y botón Filtrar](../Assets/informe-de-agentes/02-filtros.png)

Al filtrar se mantiene la pestaña en la que estás.

## 📊 Las pestañas de documentos

Hay una pestaña por tipo de documento de venta: **Facturas**, **Albaranes**, **Pedidos** y **Presupuestos**. Todos los importes son **netos**, sin impuestos, y solo cuentan los documentos con un agente asignado. En cada pestaña verás:

- **Indicadores** (1): el neto total, el número de documentos, la media por documento y el agente con más ventas.
- **Neto por agente** (2): una tabla ordenada de mayor a menor con el neto de cada agente, su porcentaje del total, el número de documentos, la media por documento, el neto en las mismas fechas del año anterior y la variación. Pulsa en un agente para abrir su ficha.
- **Neto por mes** (3): un gráfico de barras con los meses del periodo elegido.
- **Neto por año** (4): un gráfico de barras con todos los años, sin tener en cuenta las fechas elegidas.

![Pestaña Facturas con los indicadores, la tabla Neto por agente y los gráficos por mes y por año](../Assets/informe-de-agentes/03-facturas.png)

Si hay documentos sin agente en el periodo, su importe aparece debajo de la tabla, pero no suma en el total. Los agentes dados de baja también aparecen, igual que los que vendieron el año anterior y no en este periodo. Si un agente no vendió nada en las mismas fechas del año anterior, su variación sale con un guion.

## 💶 La pestaña Comisiones

Solo aparece si tienes activo el plugin **Comisiones**. Muestra cuatro gráficos de la empresa elegida:

- **Comisiones por mes**: las comisiones de las facturas de venta con agente en el periodo elegido.
- **Comisiones por año**: todos los años.
- **Liquidaciones por mes**: el total de las liquidaciones de comisiones en el periodo elegido.
- **Liquidaciones por año**: todos los años.

## Ver también

- [Informe de clientes](informe-de-clientes.md)
- [Informe de proveedores](informe-de-proveedores.md)
