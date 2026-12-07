El informe de agentes es un panel de solo lectura con las ventas de tus agentes comerciales: cuánto ha vendido cada uno y cómo evolucionan las ventas con agente por mes y por año. Con el plugin Comisiones activo añade además las comisiones y las liquidaciones. No hay nada que rellenar. Necesita el [plugin Informes](https://facturascripts.com/plugins/informes).

## 📋 Dónde está el informe

Ve al **menú Informes** → **Agentes**.

⚠️ Al instalar el plugin, el rol **Informes** no incluye esta pantalla. Si un usuario con ese rol no ve el informe de agentes, dale acceso a mano desde su ficha de usuario.

## ✅ Elegir la empresa

Arriba a la derecha hay un selector de empresa, que por defecto es la predeterminada. Al cambiarla, la página se recarga y los datos se calculan con esa empresa. El informe no tiene indicadores ni más filtros: no hay filtro por fecha ni selector de agente.

## 📊 Las pestañas de documentos

El informe usa solo documentos de venta que tienen un agente asignado. Hay una pestaña por tipo de documento: **Facturas**, **Albaranes**, **Pedidos** y **Presupuestos**. En cada una verás tres gráficos con la suma del **neto**:

- **Por agente**: un gráfico de tarta con el neto de cada agente.
- **Por mes**: un gráfico de líneas con los últimos 12 meses.
- **Por año**: un gráfico de barras con cada año.

Los agentes dados de baja no se excluyen de los gráficos.

## 💶 La pestaña Comisiones

Solo aparece si tienes activo el plugin **Comisiones**. Muestra cuatro gráficos de la empresa elegida:

- **Comisiones por mes**: las comisiones de las facturas de venta con agente en los últimos 12 meses.
- **Comisiones por año**.
- **Liquidaciones por mes**: el total de las liquidaciones de comisiones de los últimos 12 meses.
- **Liquidaciones por año**.

⚠️ Los títulos de los dos gráficos de liquidaciones pueden verse con su nombre técnico (`settlements-by-month` y `settlements-by-year`), porque no tienen traducción.

## Ver también

- [Informe de clientes](informe-de-clientes.md)
- [Informe de proveedores](informe-de-proveedores.md)
