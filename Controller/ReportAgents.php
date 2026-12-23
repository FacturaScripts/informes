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

use FacturaScripts\Core\Plugins;
use FacturaScripts\Core\Template\Controller;
use FacturaScripts\Core\Tools;
use FacturaScripts\Plugins\Informes\Lib\Informes\PeriodReportTrait;
use FacturaScripts\Plugins\Informes\Model\Report;

/**
 * Panel con las ventas de los agentes en un periodo, comparadas con las mismas fechas del año anterior.
 */
class ReportAgents extends Controller
{
    use PeriodReportTrait;

    /** @var array documentos de venta que se muestran, uno por pestaña */
    const DOCUMENTS = [
        'invoices' => ['table' => 'facturascli', 'title' => 'invoices', 'icon' => 'fa-solid fa-file-invoice'],
        'delivery' => ['table' => 'albaranescli', 'title' => 'delivery-notes', 'icon' => 'fa-solid fa-truck'],
        'orders' => ['table' => 'pedidoscli', 'title' => 'orders', 'icon' => 'fa-solid fa-cart-shopping'],
        'estimates' => ['table' => 'presupuestoscli', 'title' => 'estimations', 'icon' => 'fa-solid fa-file-lines']
    ];

    /** @var bool indica si el plugin Comisiones está activo */
    public $comisionesEnabled = false;

    /** @var Report[] gráficas de comisiones y liquidaciones */
    public $commissions = [];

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
        $this->loadActiveTab(array_merge(
            array_keys(self::DOCUMENTS),
            $this->comisionesEnabled ? ['commissions'] : []
        ));
        $this->loadTabs();

        if ($this->comisionesEnabled) {
            $this->loadCommissions();
        }

        $this->view('ReportAgents.html.twig');
    }

    /**
     * Devuelve las ventas de cada agente en el periodo. Las ventas sin agente van aparte y no suman en el total.
     */
    protected function getRanking(string $table): array
    {
        return $this->buildRanking(
            $this->getSales($table, $this->datefrom, $this->dateto),
            $this->getSales($table, $this->previousYear($this->datefrom), $this->previousYear($this->dateto))
        );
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

    protected function loadCommissions(): void
    {
        $this->commissions = [
            'commissions-by-month' => $this->newReport('facturascli', 'totalcomision', 'MONTHS', 'commissions', 'codagente'),
            'commissions-by-year' => $this->newReport('facturascli', 'totalcomision', 'YEAR', 'commissions', 'codagente'),
            'settlements-by-month' => $this->newReport('liquidacionescomisiones', 'total', 'MONTHS', 'total'),
            'settlements-by-year' => $this->newReport('liquidacionescomisiones', 'total', 'YEAR', 'total')
        ];
    }

    protected function loadTabs(): void
    {
        foreach (self::DOCUMENTS as $key => $document) {
            $this->tabs[$key] = $document + [
                'ranking' => $this->getRanking($document['table']),
                'byMonth' => $this->newReport($document['table'], 'neto', 'MONTHS', 'net', 'codagente'),
                'byYear' => $this->newReport($document['table'], 'neto', 'YEAR', 'net', 'codagente')
            ];
        }
    }
}
