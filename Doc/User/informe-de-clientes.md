El informe de clientes es un panel de solo lectura con las cifras principales de tu cartera de clientes: cuántos hay, cuántos han comprado, dónde están, a qué grupo pertenecen y quién tiene facturas pendientes de cobro. No hay nada que rellenar: se calcula al abrirlo.

## 📋 Dónde está el informe

Ve al **menú Informes** (1) → **Clientes** (2).

![Menú Informes con la opción Clientes](../Assets/informe-de-clientes/01-menu-clientes.png)

## ✅ Elegir la empresa y leer los indicadores

Arriba a la derecha, el selector de empresa (1) indica de qué empresa se calculan los datos. Al cambiarla, el panel se recarga. Solo se cuentan los clientes que tienen alguna factura de esa empresa.

Debajo hay seis indicadores (2):

- **Total**: clientes de la empresa seleccionada.
- **Clientes activos**: clientes con alguna factura en el último año.
- **Clientes activos este año**: clientes con alguna factura desde el 1 de enero del año en curso.
- **Clientes dados de baja**: clientes marcados como de baja.
- **Nuevos 30 días**: clientes dados de alta en los últimos 30 días.
- **Con deuda**: clientes con alguna factura sin pagar. Al pulsar este indicador vas directamente a la sección **Deudores**.

![Selector de empresa e indicadores del informe de clientes](../Assets/informe-de-clientes/02-informe-clientes.png)

## 📈 Gráficos de evolución

Bajo los indicadores hay tres gráficos: **Nuevos clientes** de los últimos 12 meses, **Nuevos clientes** por año y **Clientes activos** por año (clientes distintos con facturas en cada año).

## 🌍 Distribución geográfica y por grupo

Más abajo se muestran tres gráficos: **Clientes por país**, **Clientes por provincia** (del país de la empresa) y **Clientes por grupo**. Los clientes sin grupo se agrupan como **Clientes sin grupo**. En el gráfico de provincias solo cuentan los clientes cuyo contacto de facturación tiene el país de la empresa: los que no tienen país quedan fuera, y los que tienen país pero no provincia aparecen como un sector **Sin datos**. Después, el gráfico **Clientes por provincia (Facturación)** toma la provincia de la factura y, si no la tiene, la del contacto.

![Gráficos de clientes por país, por provincia y por grupo](../Assets/informe-de-clientes/03-distribucion-geografica.png)

⚠️ El mapa de países se dibuja con un servicio externo de mapas, así que necesita conexión a internet para verse.

## ⚠️ Deudores

La sección **Deudores** reúne los clientes con facturas sin pagar de la empresa. El número del recuadro rojo es la cantidad de clientes deudores. A la izquierda, el gráfico **Top 10 deudores** ordena por importe pendiente; a la derecha, la tabla muestra el **Nombre** (un enlace a la ficha del cliente), el porcentaje sobre la deuda total y la **Deuda**, con el **Total** al final.

![Sección Deudores con el gráfico y la tabla](../Assets/informe-de-clientes/04-deudores.png)

La deuda es la suma del total de las facturas sin marcar como pagadas, aunque aún no hayan vencido. La tabla no incluye a los clientes cuyas facturas pendientes suman 0, así que el número del recuadro rojo puede ser menor que el del indicador **Con deuda**.

## Ver también

- [Informe de contactos](informe-de-contactos.md)
- [Desglose de compras y ventas](desglose-de-compras-y-ventas.md)
