El informe de proveedores es un panel de solo lectura con las cifras principales de tus proveedores: cuántos hay, cuántos han facturado, dónde están y a quién le debes dinero. No hay nada que rellenar: se calcula al abrirlo. Necesita el [plugin Informes](https://facturascripts.com/plugins/informes).

## 📋 Dónde está el informe

Ve al **menú Informes** → **Proveedores**.

## ✅ Elegir la empresa y leer los indicadores

Arriba a la derecha hay un selector de empresa, que por defecto es la predeterminada. Al cambiarla, la página se recarga y todos los datos se calculan con esa empresa. Solo se cuentan los proveedores que tienen facturas de compra en la empresa elegida.

Debajo hay seis indicadores:

- **Total**: proveedores de la empresa seleccionada.
- **Activos**: proveedores con alguna factura en los últimos 12 meses.
- **Activos este año**: proveedores con alguna factura desde el 1 de enero.
- **Inactivos**: proveedores dados de baja que tienen facturas en la empresa.
- **Nuevos 30 días**: proveedores dados de alta en los últimos 30 días.
- **Con deuda**: proveedores con alguna factura sin pagar. Al pulsar este indicador vas a la sección de acreedores.

## 📈 Gráficos de evolución

Hay dos gráficos de altas: **Nuevos proveedores** de los últimos 12 meses, en líneas por mes, y **Nuevos proveedores** por año, en barras. Se calculan con la fecha de alta del proveedor.

## 🌍 Distribución geográfica

- **Proveedores por país**: un mapa mundial.
- **Proveedores por provincia**: un gráfico de árbol, solo con las provincias del país de la empresa. Si un proveedor no tiene provincia, sale como **Sin datos**.
- Un tercer gráfico de árbol cuenta los proveedores distintos con factura según la provincia de su contacto.

⚠️ El mapa de países se dibuja con un servicio externo de mapas, así que necesita conexión a internet para verse.

## ⚠️ Acreedores

La sección de acreedores reúne lo que debes a tus proveedores: las facturas de compra sin pagar de la empresa, agrupadas por proveedor. Muestra el gráfico de los 10 mayores acreedores y una tabla con el **Nombre** (un enlace a la ficha del proveedor), el porcentaje sobre la deuda total y la **Deuda**, con el total al final. No salen los proveedores cuyo saldo pendiente es 0.

⚠️ Algunos títulos de esta pantalla pueden verse con su nombre técnico (`suppliers-by-country`, `suppliers-by-province`, `suppliers-by-invoice-province`, `creditors` y `top-creditors`), porque no tienen traducción.

## Ver también

- [Informe de clientes](informe-de-clientes.md)
- [Informe de agentes](informe-de-agentes.md)
