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

use FacturaScripts\Core\DataSrc\Paises;
use FacturaScripts\Core\Plugins;
use FacturaScripts\Core\Template\Controller;
use FacturaScripts\Core\Tools;
use FacturaScripts\Plugins\Informes\Lib\Informes\PeriodReportTrait;
use FacturaScripts\Plugins\Informes\Model\Report;

/**
 * Panel de contactos: altas del periodo, situación de la base de contactos y distribución geográfica.
 * Con el plugin CRM añade de qué fuentes vienen los contactos y qué intereses tienen.
 */
class ReportContacts extends Controller
{
    use PeriodReportTrait;

    /** @var array pestañas del informe */
    const TABS = [
        'new' => ['title' => 'new-contacts', 'icon' => 'fa-solid fa-user-plus'],
        'base' => ['title' => 'contact-base', 'icon' => 'fa-solid fa-address-book'],
        'distribution' => ['title' => 'distribution', 'icon' => 'fa-solid fa-map-location-dot']
    ];

    /** @var array datos de todos los contactos, a día de hoy: total y [título => count, share] */
    public $base = [];

    /** @var Report[] gráficas de barras */
    public $charts = [];

    /** @var string nombre del país predeterminado */
    public $companyCountry;

    /** @var array todos los contactos por país y provincia */
    public $distribution = [];

    /** @var array altas del periodo por interés, solo con el plugin CRM */
    public $interests = [];

    /** @var bool indica si el plugin CRM está activo */
    public $isEnabledCRM = false;

    /** @var array resumen de las altas del periodo */
    public $summary = [];

    /** @var array altas del periodo por fuente, solo con el plugin CRM */
    public $sources = [];

    public function getPageData(): array
    {
        $data = parent::getPageData();
        $data['menu'] = 'reports';
        $data['submenu'] = 'crm';
        $data['title'] = 'contacts';
        $data['icon'] = 'fa-solid fa-address-book';
        return $data;
    }

    public function run(): void
    {
        parent::run();

        $this->isEnabledCRM = Plugins::isEnabled('CRM');

        $this->loadPeriod();
        $this->loadActiveTab(array_keys(self::TABS));

        $this->loadSummary();
        $this->loadBase();
        $this->loadDistribution();
        $this->loadCharts();

        if ($this->isEnabledCRM) {
            $this->loadSources();
            $this->loadInterests();
        }

        $this->view('ReportContacts.html.twig');
    }

    /**
     * Agrupa todos los contactos por una expresión SQL. $iso es la expresión con el código ISO del país.
     */
    protected function getDistribution(string $name, string $iso, string $joins, string $where = ''): array
    {
        $sql = 'SELECT ' . $name . ' as name, ' . $iso . ' as iso, COUNT(*) as subjects'
            . ' FROM contactos c' . $joins . $where
            . ' GROUP BY 1, 2 ORDER BY 3 DESC, 1 ASC';

        $rows = $this->db()->select($sql);
        $total = (float)array_sum(array_column($rows, 'subjects'));

        $items = [];
        foreach ($rows as $row) {
            $items[] = [
                'name' => empty($row['name']) ? null : Tools::fixHtml($row['name']),
                'iso' => $row['iso'],
                'subjects' => (int)$row['subjects'],
                'share' => $this->getShare((float)$row['subjects'], $total)
            ];
        }

        return $items;
    }

    /**
     * Devuelve las altas entre dos fechas y cuántos de esos contactos son clientes, agrupadas por
     * fuente o interés. La clave vacía son los contactos sin fuente o sin intereses.
     */
    protected function getNewContacts(string $from, string $to, string $code, string $name, string $joins): array
    {
        $db = $this->db();
        $sql = 'SELECT ' . $code . ' as code, ' . $name . ' as name, COUNT(DISTINCT c.idcontacto) as num,'
            . ' COUNT(DISTINCT CASE WHEN c.codcliente IS NOT NULL THEN c.idcontacto ELSE NULL END) as customers'
            . ' FROM contactos c' . $joins
            . ' WHERE c.fechaalta >= ' . $db->var2str($from)
            . ' AND c.fechaalta <= ' . $db->var2str($to)
            . ' GROUP BY 1, 2';

        $items = [];
        foreach ($db->select($sql) as $row) {
            $items[$row['code'] ?? ''] = [
                'name' => empty($row['name']) ? null : Tools::fixHtml($row['name']),
                'count' => (int)$row['num'],
                'customers' => (int)$row['customers']
            ];
        }

        return $items;
    }

    /**
     * Compara las altas del periodo por fuente o interés con las del año anterior, de mayor a menor.
     */
    protected function getOrigins(string $code, string $name, string $joins): array
    {
        $current = $this->getNewContacts($this->datefrom, $this->dateto, $code, $name, $joins);
        $previous = $this->getNewContacts(
            $this->previousYear($this->datefrom),
            $this->previousYear($this->dateto),
            $code,
            $name,
            $joins
        );

        $items = [];
        foreach ($current + $previous as $key => $row) {
            $count = $current[$key]['count'] ?? 0;
            $customers = $current[$key]['customers'] ?? 0;
            $items[] = [
                'name' => $row['name'],
                'count' => $count,
                'share' => $this->getShare($count, $this->summary['count']),
                'customers' => $customers,
                'customersShare' => $this->getShare($customers, $count),
                'previous' => $previous[$key]['count'] ?? 0,
                'variation' => $this->getVariation($count, $previous[$key]['count'] ?? 0)
            ];
        }

        usort($items, function (array $a, array $b) {
            return [$b['count'], $b['previous'], $a['name']] <=> [$a['count'], $a['previous'], $b['name']];
        });

        return $items;
    }

    /**
     * Cuenta los contactos que cumplen cada condición. Devuelve [total, [clave => count, share]].
     */
    protected function getStats(array $conditions, string $where = ''): array
    {
        $sql = 'SELECT COUNT(*) as total';
        foreach ($conditions as $key => $condition) {
            $sql .= ', SUM(CASE WHEN ' . $condition . ' THEN 1 ELSE 0 END) as ' . $key;
        }

        $row = $this->db()->select($sql . ' FROM contactos c' . $where)[0] ?? [];
        $total = (int)($row['total'] ?? 0);

        $stats = [];
        foreach (array_keys($conditions) as $key) {
            $count = (int)($row[$key] ?? 0);
            $stats[$key] = ['count' => $count, 'share' => $this->getShare($count, $total)];
        }

        return [$total, $stats];
    }

    protected function loadBase(): void
    {
        $true = $this->db()->var2str(true);
        $conditions = [
            'customers' => 'c.codcliente IS NOT NULL',
            'suppliers' => 'c.codproveedor IS NOT NULL',
            'email' => "NULLIF(c.email, '') IS NOT NULL",
            'phone' => "(NULLIF(c.telefono1, '') IS NOT NULL OR NULLIF(c.telefono2, '') IS NOT NULL)",
            'verified' => 'c.verificado = ' . $true,
            'marketing' => 'c.admitemarketing = ' . $true
        ];
        if ($this->isEnabledCRM) {
            $conditions['source'] = 'c.idfuente IS NOT NULL';
            $conditions['interests'] = 'EXISTS (SELECT 1 FROM crm_intereses_contactos ic WHERE ic.idcontacto = c.idcontacto)';
        }

        [$total, $stats] = $this->getStats($conditions);
        $this->base = ['total' => $total, 'stats' => $stats];
    }

    protected function loadCharts(): void
    {
        foreach (['byMonth' => 'MONTHS', 'byYear' => 'YEAR'] as $key => $operation) {
            $report = new Report();
            $report->name = Tools::trans('contacts');
            $report->type = Report::TYPE_BAR;
            $report->table = 'contactos';
            $report->xcolumn = 'fechaalta';
            $report->ycolumn = 'idcontacto';
            $report->xoperation = $operation;
            $report->yoperation = 'COUNT';
            $this->charts[$key] = $report;
        }

        // por meses, solo el periodo elegido
        $this->charts['byMonth']->addCustomFilter('fechaalta', '>=', $this->datefrom);
        $this->charts['byMonth']->addCustomFilter('fechaalta', '<=', $this->dateto);
    }

    /**
     * Los contactos no pertenecen a una empresa: las provincias son las del país predeterminado.
     */
    protected function loadDistribution(): void
    {
        $code = Tools::settings('default', 'codpais', 'ESP');
        $this->companyCountry = Paises::get($code)->nombre ?: $code;

        $this->distribution = [
            'countries' => $this->getDistribution(
                "COALESCE(p.nombre, NULLIF(c.codpais, ''))",
                'p.codiso',
                ' LEFT JOIN paises p ON p.codpais = c.codpais'
            ),
            'provinces' => $this->getDistribution(
                "NULLIF(c.provincia, '')",
                'NULL',
                '',
                ' WHERE c.codpais = ' . $this->db()->var2str($code)
            )
        ];
    }

    protected function loadInterests(): void
    {
        $this->interests = $this->getOrigins(
            'i.id',
            'i.nombre',
            ' LEFT JOIN crm_intereses_contactos ic ON ic.idcontacto = c.idcontacto'
            . ' LEFT JOIN crm_intereses i ON i.id = ic.idinteres'
        );
    }

    protected function loadSources(): void
    {
        $this->sources = $this->getOrigins('f.id', 'f.nombre', ' LEFT JOIN crm_fuentes2 f ON f.id = c.idfuente');
    }

    protected function loadSummary(): void
    {
        $db = $this->db();
        $where = fn(string $from, string $to): string => ' WHERE c.fechaalta >= ' . $db->var2str($from)
            . ' AND c.fechaalta <= ' . $db->var2str($to);

        [$count, $stats] = $this->getStats([
            'customers' => 'c.codcliente IS NOT NULL',
            'marketing' => 'c.admitemarketing = ' . $db->var2str(true),
            'verified' => 'c.verificado = ' . $db->var2str(true)
        ], $where($this->datefrom, $this->dateto));

        [$previous] = $this->getStats(
            [],
            $where($this->previousYear($this->datefrom), $this->previousYear($this->dateto))
        );

        $this->summary = $stats + [
            'count' => $count,
            'previous' => $previous,
            'variation' => $this->getVariation($count, $previous)
        ];
    }
}
