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

namespace FacturaScripts\Plugins\Informes\Controller;

use DateTime;
use FacturaScripts\Core\DataSrc\Empresas;
use FacturaScripts\Core\Plugins;
use FacturaScripts\Core\Template\Controller;
use FacturaScripts\Core\Tools;
use FacturaScripts\Plugins\Informes\Model\Report;

/**
 * Panel con las ventas de los agentes en un periodo, comparadas con las mismas fechas del año anterior.
 */
class ReportAgents extends Controller
{
    /** @var array documentos de venta que se muestran, uno por pestaña */
    const DOCUMENTS = [
        'invoices' => ['table' => 'facturascli', 'title' => 'invoices', 'icon' => 'fa-solid fa-file-invoice'],
        'delivery' => ['table' => 'albaranescli', 'title' => 'delivery-notes', 'icon' => 'fa-solid fa-truck'],
        'orders' => ['table' => 'pedidoscli', 'title' => 'orders', 'icon' => 'fa-solid fa-cart-shopping'],
        'estimates' => ['table' => 'presupuestoscli', 'title' => 'estimations', 'icon' => 'fa-solid fa-file-lines']
    ];

    /** @var string pestaña activa */
    public $activeTab = 'invoices';

    /** @var bool indica si el plugin Comisiones está activo */
    public $comisionesEnabled = false;

    /** @var Report[] gráficas de comisiones y liquidaciones */
    public $commissions = [];

    /** @var array todas las empresas a listar en el formulario [idEmpresa => nombre empresa] */
    public $companies = [];

    /** @var string fecha inicial del periodo (Y-m-d) */
    public $datefrom;

    /** @var string fecha final del periodo (Y-m-d) */
    public $dateto;

    /** @var int empresa seleccionada (obligatoria) */
    public $idempresa;

    /** @var array datos de cada pestaña de documentos */
    public $tabs = [];

    public function getPageData(): array
    {
        $data = parent::getPageData();
        $data['menu'] = 'reports';
        $data['title'] = 'agents';
        $data['icon'] = 'fa-solid fa-user-tie';
        return $data;
    }

    public function run(): void
    {
        parent::run();

        $this->comisionesEnabled = Plugins::isEnabled('Comisiones');

        $this->loadCompanies();
        $this->loadPeriod();
        $this->loadActiveTab();
        $this->loadTabs();

        if ($this->comisionesEnabled) {
            $this->loadCommissions();
        }

        $this->view('ReportAgents.html.twig');
    }

    /**
     * Devuelve las ventas de cada agente en el periodo, de mayor a menor neto. Incluye a los agentes
     * que solo vendieron en el periodo anterior. Las ventas sin agente se devuelven aparte.
     */
    protected function getRanking(string $table): array
    {
        $current = $this->getSales($table, $this->datefrom, $this->dateto);
        $previous = $this->getSales($table, $this->previousYear($this->datefrom), $this->previousYear($this->dateto));

        $unassigned = $current[''] ?? ['net' => 0.0, 'count' => 0];
        unset($current[''], $previous['']);

        $totalNet = array_sum(array_column($current, 'net'));
        $totalCount = array_sum(array_column($current, 'count'));
        $totalPrevious = array_sum(array_column($previous, 'net'));

        $agents = [];
        foreach ($current + $previous as $code => $row) {
            // las claves numéricas de un array son enteros en PHP
            $net = $current[$code]['net'] ?? 0.0;
            $count = $current[$code]['count'] ?? 0;
            $agents[] = $this->getRankingRow($net, $count, $previous[$code]['net'] ?? 0.0) + [
                'code' => (string)$code,
                'name' => $row['name'],
                'share' => $totalNet > 0 ? round($net * 100 / $totalNet, 1) : 0.0
            ];
        }

        usort($agents, function (array $a, array $b) {
            return [$b['net'], $a['name']] <=> [$a['net'], $b['name']];
        });

        return [
            'agents' => $agents,
            'total' => $this->getRankingRow($totalNet, $totalCount, $totalPrevious),
            'unassigned' => $unassigned
        ];
    }

    protected function getRankingRow(float $net, int $count, float $previous): array
    {
        return [
            'net' => $net,
            'count' => $count,
            'average' => $count > 0 ? $net / $count : 0.0,
            'previous' => $previous,
            // sin ventas anteriores no hay porcentaje con el que comparar
            'variation' => $previous > 0 ? round(($net - $previous) * 100 / $previous, 1) : null
        ];
    }

    /**
     * Devuelve el neto y el número de documentos por agente. La clave vacía agrupa los documentos sin agente.
     */
    protected function getSales(string $table, string $from, string $to): array
    {
        $db = $this->db();
        if (false === $db->tableExists($table)) {
            return [];
        }

        $sql = 'SELECT d.codagente, a.nombre, COUNT(*) as num, SUM(d.neto) as neto'
            . ' FROM ' . $table . ' d'
            . ' LEFT JOIN agentes a ON d.codagente = a.codagente'
            . ' WHERE d.idempresa = ' . $db->var2str((int)$this->idempresa)
            . ' AND d.fecha >= ' . $db->var2str($from)
            . ' AND d.fecha <= ' . $db->var2str($to)
            . ' GROUP BY d.codagente, a.nombre';

        $sales = [];
        foreach ($db->select($sql) as $row) {
            $code = $row['codagente'] ?? '';
            $sales[$code] = [
                // Twig ya escapa el nombre al mostrarlo
                'name' => Tools::fixHtml($row['nombre'] ?? $code),
                'net' => (float)$row['neto'],
                'count' => (int)$row['num']
            ];
        }

        return $sales;
    }

    protected function loadActiveTab(): void
    {
        $tab = (string)$this->request()->queryOrInput('tab', '');
        if (isset(self::DOCUMENTS[$tab]) || ($tab === 'commissions' && $this->comisionesEnabled)) {
            $this->activeTab = $tab;
        }
    }

    protected function loadCommissions(): void
    {
        $this->commissions = [
            'commissions-by-month' => $this->newReport('facturascli', 'totalcomision', 'MONTHS', 'commissions'),
            'commissions-by-year' => $this->newReport('facturascli', 'totalcomision', 'YEAR', 'commissions'),
            'settlements-by-month' => $this->newReport('liquidacionescomisiones', 'total', 'MONTHS', 'total', false),
            'settlements-by-year' => $this->newReport('liquidacionescomisiones', 'total', 'YEAR', 'total', false)
        ];
    }

    protected function loadCompanies(): void
    {
        foreach (Empresas::all() as $company) {
            $this->companies[$company->idempresa] = $company->nombrecorto;
        }

        $requested = $this->request()->queryOrInput('idempresa', null);
        $this->idempresa = $requested === null ? Empresas::default()->idempresa : (int)$requested;

        if (!isset($this->companies[$this->idempresa])) {
            $this->idempresa = Empresas::default()->idempresa;
        }
    }

    /**
     * Carga el periodo solicitado. Por defecto, desde el 1 de enero hasta hoy.
     */
    protected function loadPeriod(): void
    {
        $from = (string)$this->request()->queryOrInput('datefrom', '');
        $to = (string)$this->request()->queryOrInput('dateto', '');

        $this->dateto = $this->isValidDate($to) ? $to : date('Y-m-d');
        $this->datefrom = $this->isValidDate($from) ? $from : substr($this->dateto, 0, 4) . '-01-01';

        if ($this->datefrom > $this->dateto) {
            [$this->datefrom, $this->dateto] = [$this->dateto, $this->datefrom];
        }
    }

    protected function loadTabs(): void
    {
        foreach (self::DOCUMENTS as $key => $document) {
            $this->tabs[$key] = $document + [
                'ranking' => $this->getRanking($document['table']),
                'byMonth' => $this->newReport($document['table'], 'neto', 'MONTHS', 'net'),
                'byYear' => $this->newReport($document['table'], 'neto', 'YEAR', 'net')
            ];
        }
    }

    /**
     * Crea una gráfica de barras. Por meses usa el periodo elegido y por años, todo el historial.
     */
    protected function newReport(string $table, string $column, string $operation, string $name, bool $onlyAgents = true): Report
    {
        $report = new Report();
        $report->name = Tools::trans($name);
        $report->type = Report::TYPE_BAR;
        $report->table = $table;
        $report->xcolumn = 'fecha';
        $report->ycolumn = $column;
        $report->xoperation = $operation;
        $report->yoperation = 'SUM';
        $report->addCustomFilter('idempresa', '=', (string)$this->idempresa);

        if ($onlyAgents) {
            $report->addCustomFilter('codagente', 'IS NOT NULL', '');
        }

        if ($operation === 'MONTHS') {
            $report->addCustomFilter('fecha', '>=', $this->datefrom);
            $report->addCustomFilter('fecha', '<=', $this->dateto);
        }

        return $report;
    }

    /**
     * Devuelve la misma fecha del año anterior. El 29 de febrero pasa a ser el 28.
     */
    protected function previousYear(string $date): string
    {
        [$year, $month, $day] = explode('-', $date);
        if ($month === '02' && $day === '29') {
            $day = '28';
        }

        return sprintf('%04d-%s-%s', (int)$year - 1, $month, $day);
    }

    private function isValidDate(string $date): bool
    {
        $parsed = DateTime::createFromFormat('Y-m-d', $date);
        return $parsed && $parsed->format('Y-m-d') === $date;
    }
}
