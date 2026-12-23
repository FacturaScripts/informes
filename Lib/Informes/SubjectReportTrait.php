<?php
/**
 * This file is part of Informes plugin for FacturaScripts
 * Copyright (C) 2026 Carlos Garcia Gomez <carlos@facturascripts.com>
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as
 * published by the Free Software Foundation, either version 3 of the
 * License, or (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU Lesser General Public License for more details.
 *
 * You should have received a copy of the GNU Lesser General Public License
 * along with this program. If not, see <http://www.gnu.org/licenses/>.
 */

namespace FacturaScripts\Plugins\Informes\Lib\Informes;

use FacturaScripts\Core\DataSrc\Empresas;
use FacturaScripts\Core\DataSrc\Paises;
use FacturaScripts\Core\Tools;
use FacturaScripts\Plugins\Informes\Model\Report;

/**
 * Funciones comunes de los paneles de clientes y proveedores: importes del periodo, deuda, distribución
 * y evolución de la cartera. El controlador indica sus tablas en $subject:
 *
 * - table: tabla de clientes o proveedores.
 * - key: columna con su código, en esa tabla y en las facturas.
 * - contact: columna con el contacto del que se toma la dirección.
 * - invoices: tabla de facturas.
 * - invoiceName: columna de la factura con el nombre del cliente o proveedor.
 * - receipts: tabla de recibos.
 */
trait SubjectReportTrait
{
    use PeriodReportTrait;

    /** @var int número máximo de filas en las tablas de clientes o proveedores */
    protected $maxRows = 25;

    /** @var array tablas y columnas de clientes o proveedores */
    protected $subject = [];

    /** @var Report[] gráficas de barras */
    public $charts = [];

    /** @var string nombre del país de la empresa */
    public $companyCountry;

    /** @var string código del país de la empresa */
    public $companyCountryCode;

    /** @var array facturas pendientes de cobro o de pago por cliente o proveedor, a día de hoy */
    public $debts = [];

    /** @var array importes del periodo por país, provincia y, si los hay, grupo */
    public $distribution = [];

    /** @var array los que tuvieron facturas en las mismas fechas del año anterior y no en el periodo */
    public $lost = [];

    /** @var array número de clientes o proveedores con facturas de la empresa: total, activos, de baja y nuevos */
    public $portfolio = [];

    /** @var array importes del periodo por cliente o proveedor */
    public $ranking = [];

    /**
     * Devuelve el neto y el número de clientes o proveedores del periodo agrupados por una expresión SQL.
     */
    protected function getDistribution(string $code, string $name, string $joins, string $where = ''): array
    {
        $db = $this->db();
        $sql = 'SELECT ' . $code . ' as code, ' . $name . ' as name,'
            . ' COUNT(DISTINCT f.' . $this->subject['key'] . ') as subjects, SUM(f.neto) as net'
            . ' FROM ' . $this->subject['invoices'] . ' f' . $this->getSubjectJoin()
            . $joins
            . ' WHERE f.idempresa = ' . $db->var2str((int)$this->idempresa)
            . ' AND f.fecha >= ' . $db->var2str($this->datefrom)
            . ' AND f.fecha <= ' . $db->var2str($this->dateto)
            . $where
            . ' GROUP BY 1, 2 ORDER BY 4 DESC, 2 ASC';

        $rows = $db->select($sql);
        $total = (float)array_sum(array_column($rows, 'net'));

        $items = [];
        foreach ($rows as $row) {
            $items[] = [
                'code' => $row['code'],
                'name' => empty($row['name']) ? null : Tools::fixHtml($row['name']),
                'subjects' => (int)$row['subjects'],
                'net' => (float)$row['net'],
                'share' => $this->getShare((float)$row['net'], $total)
            ];
        }

        return $items;
    }

    /**
     * Devuelve el neto y el número de facturas por cliente o proveedor.
     */
    protected function getAmounts(string $from, string $to): array
    {
        $db = $this->db();
        $sql = 'SELECT f.' . $this->subject['key'] . ' as codigo,'
            . ' COALESCE(MAX(s.nombre), MAX(f.' . $this->subject['invoiceName'] . ')) as nombre,'
            . ' COUNT(*) as num, SUM(f.neto) as neto'
            . ' FROM ' . $this->subject['invoices'] . ' f' . $this->getSubjectJoin()
            . ' WHERE f.idempresa = ' . $db->var2str((int)$this->idempresa)
            . ' AND f.fecha >= ' . $db->var2str($from)
            . ' AND f.fecha <= ' . $db->var2str($to)
            . ' GROUP BY f.' . $this->subject['key'];

        $amounts = [];
        foreach ($db->select($sql) as $row) {
            $amounts[$row['codigo'] ?? ''] = [
                // Twig ya escapa el nombre al mostrarlo
                'name' => Tools::fixHtml($row['nombre'] ?? $row['codigo']),
                'net' => (float)$row['neto'],
                'count' => (int)$row['num']
            ];
        }

        return $amounts;
    }

    /**
     * Devuelve el JOIN de las facturas (f) con su cliente o proveedor (s).
     */
    protected function getSubjectJoin(): string
    {
        return ' LEFT JOIN ' . $this->subject['table'] . ' s'
            . ' ON s.' . $this->subject['key'] . ' = f.' . $this->subject['key'];
    }

    protected function loadCharts(): void
    {
        $table = $this->subject['invoices'];
        $this->charts = [
            'netByMonth' => $this->newReport($table, 'neto', 'MONTHS', 'net'),
            'netByYear' => $this->newReport($table, 'neto', 'YEAR', 'net'),
            'activeByYear' => $this->newReport($table, $this->subject['key'], 'YEAR', 'invoices'),
            'newByMonth' => $this->newSubjectsReport('MONTHS'),
            'newByYear' => $this->newSubjectsReport('YEAR')
        ];
        $this->charts['activeByYear']->yoperation = 'COUNT_DISTINCT';
        $this->charts['newByMonth']->addCustomFilter('fechaalta', '>=', '{-1 year}');
        $this->charts['newByMonth']->addCustomFilter('fechaalta', '<=', '{today}');
    }

    protected function loadCompanyCountry(): void
    {
        $this->companyCountryCode = Empresas::get($this->idempresa)->codpais
            ?: Tools::settings('default', 'codpais');
        $this->companyCountry = Paises::get($this->companyCountryCode)->nombre ?: $this->companyCountryCode;
    }

    /**
     * Carga la deuda de cada cliente o proveedor: el total de sus facturas sin pagar menos los
     * recibos ya pagados, igual que CustomerRiskTools::getInvoicesRisk(). Lo vencido se calcula con los recibos
     * pendientes.
     */
    protected function loadDebts(): void
    {
        $db = $this->db();
        $idempresa = $db->var2str((int)$this->idempresa);
        $overdue = 'pagado = ' . $db->var2str(false) . ' AND vencimiento < ' . $db->var2str(date('Y-m-d'));

        $sql = 'SELECT f.' . $this->subject['key'] . ' as codigo,'
            . ' COALESCE(MAX(s.nombre), MAX(f.' . $this->subject['invoiceName'] . ')) as nombre,'
            . ' COUNT(*) as num,'
            . ' SUM(f.total - COALESCE(r.liquidado, 0)) as pendiente,'
            . ' SUM(COALESCE(r.vencido, 0)) as vencido, MIN(r.antiguo) as antiguo'
            . ' FROM ' . $this->subject['invoices'] . ' f' . $this->getSubjectJoin()
            . ' LEFT JOIN (SELECT idfactura,'
            . ' SUM(CASE WHEN pagado = ' . $db->var2str(true) . ' THEN importe ELSE 0 END) as liquidado,'
            . ' SUM(CASE WHEN ' . $overdue . ' THEN importe ELSE 0 END) as vencido,'
            . ' MIN(CASE WHEN ' . $overdue . ' THEN vencimiento ELSE NULL END) as antiguo'
            . ' FROM ' . $this->subject['receipts'] . ' WHERE idempresa = ' . $idempresa . ' GROUP BY idfactura'
            . ') r ON r.idfactura = f.idfactura'
            . ' WHERE f.pagada = ' . $db->var2str(false) . ' AND f.idempresa = ' . $idempresa
            . ' GROUP BY f.' . $this->subject['key'];

        $items = [];
        foreach ($db->select($sql) as $row) {
            $pending = round((float)$row['pendiente'], Tools::decimals());
            if ($pending == 0.0) {
                continue;
            }

            $items[] = [
                'code' => $row['codigo'],
                'name' => Tools::fixHtml($row['nombre'] ?? $row['codigo']),
                'count' => (int)$row['num'],
                'pending' => $pending,
                'overdue' => (float)$row['vencido'],
                'oldest' => $row['antiguo']
            ];
        }

        usort($items, function (array $a, array $b) {
            return [$b['pending'], $a['name']] <=> [$a['pending'], $b['name']];
        });

        $total = (float)array_sum(array_column($items, 'pending'));
        foreach ($items as $key => $item) {
            $items[$key]['share'] = $this->getShare($item['pending'], $total);
        }

        $overdueTotal = (float)array_sum(array_column($items, 'overdue'));
        $rest = array_slice($items, $this->maxRows);
        $restPending = (float)array_sum(array_column($rest, 'pending'));
        $this->debts = [
            'items' => array_slice($items, 0, $this->maxRows),
            'rest' => [
                'items' => count($rest),
                'count' => array_sum(array_column($rest, 'count')),
                'pending' => $restPending,
                'overdue' => (float)array_sum(array_column($rest, 'overdue')),
                'share' => $this->getShare($restPending, $total)
            ],
            'total' => [
                'subjects' => count($items),
                'subjectsOverdue' => count(array_filter($items, fn(array $item) => $item['overdue'] > 0)),
                'count' => array_sum(array_column($items, 'count')),
                'pending' => $total,
                'overdue' => $overdueTotal,
                'overdueShare' => $this->getShare($overdueTotal, $total)
            ]
        ];
    }

    /**
     * Reparte los importes del periodo por país y provincia, a partir de las expresiones SQL que los obtienen.
     * Las provincias son solo las del país de la empresa.
     */
    protected function loadDistribution(string $country, string $province): void
    {
        $contact = ' LEFT JOIN contactos co ON co.idcontacto = s.' . $this->subject['contact'];
        $this->distribution = [
            'countries' => $this->getDistribution(
                $country,
                'COALESCE(p.nombre, ' . $country . ')',
                $contact . ' LEFT JOIN paises p ON p.codpais = ' . $country
            ),
            'provinces' => $this->getDistribution(
                $province,
                $province,
                $contact,
                ' AND ' . $country . ' = ' . $this->db()->var2str($this->companyCountryCode)
            )
        ];

        // el mapa identifica los países por su código ISO
        foreach ($this->distribution['countries'] as $key => $row) {
            $iso = empty($row['code']) ? '' : Paises::get($row['code'])->codiso;
            $this->distribution['countries'][$key]['iso'] = $iso;
        }
    }

    protected function loadPortfolio(): void
    {
        $db = $this->db();
        $key = $this->subject['key'];
        $invoices = 'SELECT ' . $key . ' FROM ' . $this->subject['invoices']
            . ' WHERE idempresa = ' . $db->var2str((int)$this->idempresa);
        $subjects = 'SELECT COUNT(*) as total FROM ' . $this->subject['table'] . ' WHERE ' . $key . ' IN (' . $invoices . ')';
        $active = 'SELECT COUNT(DISTINCT ' . $key . ') as total FROM (' . $invoices . ' AND fecha >= '
            . $db->var2str(date('Y-m-d', strtotime('-1 year'))) . ') f';

        $queries = [
            'total' => $subjects,
            'active' => $active,
            'inactive' => $subjects . ' AND debaja = ' . $db->var2str(true),
            'new' => $subjects . ' AND fechaalta >= ' . $db->var2str(date('Y-m-d', strtotime('-30 days')))
        ];
        foreach ($queries as $key => $sql) {
            $this->portfolio[$key] = (int)($db->select($sql)[0]['total'] ?? 0);
        }
    }

    protected function loadRanking(): void
    {
        $current = $this->getAmounts($this->datefrom, $this->dateto);
        $previous = $this->getAmounts($this->previousYear($this->datefrom), $this->previousYear($this->dateto));

        $this->ranking = $this->buildRanking($current, $previous, $this->maxRows);
        $this->ranking['subjects'] = count($current);
        $this->ranking['subjectsVariation'] = $this->getVariation(count($current), count($previous));

        $lost = array_filter(array_diff_key($previous, $current), fn(array $row) => $row['net'] > 0);
        uasort($lost, fn(array $a, array $b) => $b['net'] <=> $a['net']);
        $this->lost = [
            'count' => count($lost),
            'net' => (float)array_sum(array_column($lost, 'net')),
            'items' => array_slice($lost, 0, 10, true)
        ];
    }

    /**
     * Crea una gráfica con las altas de clientes o proveedores que tienen alguna factura de la empresa.
     */
    protected function newSubjectsReport(string $operation): Report
    {
        // los filtros IN necesitan el modo avanzado
        Report::activateAdvancedReport(true);

        $report = new Report();
        $report->name = Tools::trans('total');
        $report->type = Report::TYPE_BAR;
        $report->table = $this->subject['table'];
        $report->xcolumn = 'fechaalta';
        $report->ycolumn = $this->subject['key'];
        $report->xoperation = $operation;
        $report->yoperation = 'COUNT';
        $report->addCustomFilter(
            $this->subject['key'],
            'IN',
            'SELECT ' . $this->subject['key'] . ' FROM ' . $this->subject['invoices'] . ' WHERE idempresa = ' . (int)$this->idempresa
        );

        return $report;
    }
}
