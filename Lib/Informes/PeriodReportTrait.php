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

use DateTime;
use FacturaScripts\Core\DataSrc\Empresas;
use FacturaScripts\Core\Tools;
use FacturaScripts\Plugins\Informes\Model\Report;

/**
 * Funciones comunes de los paneles que muestran importes de una empresa en un periodo
 * y los comparan con las mismas fechas del año anterior.
 */
trait PeriodReportTrait
{
    /** @var string pestaña activa */
    public $activeTab = '';

    /** @var array todas las empresas a listar en el formulario [idEmpresa => nombre empresa] */
    public $companies = [];

    /** @var string fecha inicial del periodo (Y-m-d) */
    public $datefrom;

    /** @var string fecha final del periodo (Y-m-d) */
    public $dateto;

    /** @var int empresa seleccionada (obligatoria) */
    public $idempresa;

    /**
     * Compara dos periodos y devuelve los elementos ordenados de mayor a menor neto, incluidos los que
     * solo tienen importe en el periodo anterior. Cada periodo es [código => name, net, count]; la clave
     * vacía se devuelve aparte. Con $limit, los elementos que no caben se resumen en 'rest'.
     */
    protected function buildRanking(array $current, array $previous, int $limit = 0): array
    {
        $unassigned = $current[''] ?? ['net' => 0.0, 'count' => 0];
        unset($current[''], $previous['']);

        $total = $this->getRankingRow(
            array_sum(array_column($current, 'net')),
            array_sum(array_column($current, 'count')),
            array_sum(array_column($previous, 'net'))
        );

        $items = [];
        foreach ($current + $previous as $code => $row) {
            // las claves numéricas de un array son enteros en PHP
            $items[] = ['code' => (string)$code, 'name' => $row['name']] + $this->getRankingRow(
                $current[$code]['net'] ?? 0.0,
                $current[$code]['count'] ?? 0,
                $previous[$code]['net'] ?? 0.0,
                $total['net']
            );
        }

        usort($items, function (array $a, array $b) {
            return [$b['net'], $a['name']] <=> [$a['net'], $b['name']];
        });

        $rest = null;
        $others = $limit > 0 ? array_slice($items, $limit) : [];
        if ($others) {
            $items = array_slice($items, 0, $limit);
            $rest = ['items' => count($others)] + $this->getRankingRow(
                array_sum(array_column($others, 'net')),
                array_sum(array_column($others, 'count')),
                array_sum(array_column($others, 'previous')),
                $total['net']
            );
        }

        return ['items' => $items, 'rest' => $rest, 'total' => $total, 'unassigned' => $unassigned];
    }

    protected function getRankingRow(float $net, int $count, float $previous, float $total = 0.0): array
    {
        return [
            'net' => $net,
            'count' => $count,
            'average' => $count > 0 ? $net / $count : 0.0,
            'previous' => $previous,
            'share' => $this->getShare($net, $total),
            'variation' => $this->getVariation($net, $previous)
        ];
    }

    protected function getShare(float $value, float $total): float
    {
        return $total > 0 ? round($value * 100 / $total, 1) : 0.0;
    }

    /**
     * Devuelve la variación en porcentaje, o null si no hay un valor anterior con el que comparar.
     */
    protected function getVariation(float $value, float $previous): ?float
    {
        return $previous > 0 ? round(($value - $previous) * 100 / $previous, 1) : null;
    }

    /**
     * Selecciona la pestaña solicitada. Por defecto, la primera.
     */
    protected function loadActiveTab(array $tabs): void
    {
        $tab = (string)$this->request()->queryOrInput('tab', '');
        $this->activeTab = in_array($tab, $tabs, true) ? $tab : $tabs[0];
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

    /**
     * Crea una gráfica de barras con la suma de una columna. Por meses usa el periodo elegido y por años,
     * todo el historial. Con $notNull se descartan las filas que no tengan valor en esa columna.
     */
    protected function newReport(string $table, string $column, string $operation, string $name, string $notNull = ''): Report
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

        if ($notNull) {
            $report->addCustomFilter($notNull, 'IS NOT NULL', '');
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
