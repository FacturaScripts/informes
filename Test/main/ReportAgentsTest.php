<?php
/**
 * This file is part of Informes plugin for FacturaScripts
 * Copyright (C) 2026 Carlos García Gómez <carlos@facturascripts.com>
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


namespace FacturaScripts\Test\Plugins;

use FacturaScripts\Core\Lib\Calculator;
use FacturaScripts\Core\Model\Agente;
use FacturaScripts\Core\Model\Cliente;
use FacturaScripts\Core\Model\Ejercicio;
use FacturaScripts\Core\Model\PresupuestoCliente;
use FacturaScripts\Core\Request;
use FacturaScripts\Core\Tools;
use FacturaScripts\Plugins\Informes\Controller\ReportAgents;
use FacturaScripts\Plugins\Informes\Model\Report;
use FacturaScripts\Test\Traits\DefaultSettingsTrait;
use FacturaScripts\Test\Traits\LogErrorsTrait;
use FacturaScripts\Test\Traits\RandomDataTrait;
use PHPUnit\Framework\TestCase;

final class ReportAgentsTest extends TestCase
{
    use DefaultSettingsTrait;
    use LogErrorsTrait;
    use RandomDataTrait;

    /** @var array códigos de los ejercicios que ya existían */
    private $exercises = [];

    /** @var array modelos a eliminar, en orden de creación */
    private $models = [];

    public static function setUpBeforeClass(): void
    {
        self::setDefaultSettings();
        self::installAccountingPlan();
        self::loadCoreModels();
    }

    protected function setUp(): void
    {
        $this->exercises = array_column(Ejercicio::all(), 'codejercicio');
    }

    protected function tearDown(): void
    {
        foreach (array_reverse($this->models) as $model) {
            $model->delete();
            if ($model instanceof Cliente) {
                $model->getDefaultAddress()->delete();
            }
        }

        // los presupuestos de otros años crean su ejercicio
        foreach (Ejercicio::all() as $exercise) {
            if (!in_array($exercise->codejercicio, $this->exercises)) {
                $exercise->delete();
            }
        }

        $this->logErrors();
    }

    public function testPeriod(): void
    {
        // por defecto, desde el 1 de enero hasta hoy
        $report = $this->getReport([]);
        $this->assertSame(date('Y') . '-01-01', $report->datefrom);
        $this->assertSame(date('Y-m-d'), $report->dateto);

        // las fechas no válidas se ignoran
        $report = $this->getReport(['datefrom' => "2019-01-01' OR 1=1", 'dateto' => '2019-02-31']);
        $this->assertSame(date('Y') . '-01-01', $report->datefrom);
        $this->assertSame(date('Y-m-d'), $report->dateto);

        // si el rango está invertido, se le da la vuelta
        $report = $this->getReport(['datefrom' => '2019-12-31', 'dateto' => '2019-01-01']);
        $this->assertSame('2019-01-01', $report->datefrom);
        $this->assertSame('2019-12-31', $report->dateto);

        // el 29 de febrero no existe el año anterior
        $this->assertSame('2019-02-28', $report->previous('2020-02-29'));
        $this->assertSame('2019-03-01', $report->previous('2020-03-01'));
    }

    public function testRanking(): void
    {
        $first = $this->createAgent('Ana');
        $second = $this->createAgent('Luis "Lucho"');
        $onlyPrevious = $this->createAgent('Eva');

        $this->createEstimation('2019-01-10', 100, $second->codagente);
        $this->createEstimation('2019-02-10', 200, $first->codagente);
        $this->createEstimation('2019-03-10', 100, $first->codagente);
        $this->createEstimation('2019-03-10', 50, null);

        // año anterior, dentro y fuera de las mismas fechas
        $this->createEstimation('2018-02-10', 200, $first->codagente);
        $this->createEstimation('2018-11-10', 999, $first->codagente);
        $this->createEstimation('2018-02-10', 80, $onlyPrevious->codagente);

        $report = $this->getReport(['datefrom' => '2019-01-01', 'dateto' => '2019-06-30']);
        $ranking = $report->ranking('presupuestoscli');
        $agents = $ranking['items'];

        // ordenados por neto, con los agentes que solo vendieron el año anterior al final
        $this->assertSame(
            [(string)$first->codagente, (string)$second->codagente, (string)$onlyPrevious->codagente],
            array_column($agents, 'code')
        );
        $this->assertSame('Luis "Lucho"', $agents[1]['name']);

        $this->assertEqualsWithDelta(300.0, $agents[0]['net'], 0.001);
        $this->assertSame(2, $agents[0]['count']);
        $this->assertEqualsWithDelta(150.0, $agents[0]['average'], 0.001);
        $this->assertEqualsWithDelta(75.0, $agents[0]['share'], 0.001);
        $this->assertEqualsWithDelta(200.0, $agents[0]['previous'], 0.001);
        $this->assertEqualsWithDelta(50.0, $agents[0]['variation'], 0.001);

        // sin ventas anteriores no hay variación
        $this->assertNull($agents[1]['variation']);
        $this->assertEqualsWithDelta(-100.0, $agents[2]['variation'], 0.001);
        $this->assertSame(0, $agents[2]['count']);

        // los documentos sin agente van aparte y no suman en el total
        $this->assertEqualsWithDelta(400.0, $ranking['total']['net'], 0.001);
        $this->assertSame(3, $ranking['total']['count']);
        $this->assertEqualsWithDelta(280.0, $ranking['total']['previous'], 0.001);
        $this->assertEqualsWithDelta(50.0, $ranking['unassigned']['net'], 0.001);
        $this->assertSame(1, $ranking['unassigned']['count']);

        // la gráfica por meses cuadra con el total
        $chart = $report->monthChart('presupuestoscli');
        $sources = $chart->getChart()->getDataSources();
        $this->assertEqualsWithDelta(400.0, array_sum(array_column(reset($sources), 'ycol')), 0.001);
        $this->assertStringContainsString(
            Tools::settings('default', 'decimal_separator'),
            $chart->getChart()->render(['format' => 'money'])
        );
    }

    private function createAgent(string $name): Agente
    {
        $agent = new Agente();
        $agent->nombre = $name;
        $this->assertTrue($agent->save(), 'cant-save-agent');
        $this->models[] = $agent;
        return $agent;
    }

    private function createEstimation(string $date, float $net, ?string $codagente): void
    {
        $customer = $this->getRandomCustomer('ReportAgentsTest');
        $this->assertTrue($customer->save(), 'cant-save-customer');
        $this->models[] = $customer;

        $doc = new PresupuestoCliente();
        $this->assertTrue($doc->setSubject($customer));
        $this->assertTrue($doc->setDate($date, '10:00:00'), 'cant-set-date');
        $doc->codagente = $codagente;
        $this->assertTrue($doc->save(), 'cant-save-estimation');
        $this->models[] = $doc;

        $line = $doc->getNewLine();
        $line->cantidad = 1;
        $line->pvpunitario = $net;
        $this->assertTrue($line->save(), 'cant-save-line');
        $lines = [$line];
        $this->assertTrue(Calculator::calculate($doc, $lines, true), 'cant-calculate');
    }

    private function getReport(array $query)
    {
        $report = new class ('ReportAgents') extends ReportAgents {
            /** @var Request */
            public $testRequest;

            public function init(Request $request): void
            {
                $this->testRequest = $request;
                $this->loadCompanies();
                $this->loadPeriod();
            }

            public function monthChart(string $table): Report
            {
                return $this->newReport($table, 'neto', 'MONTHS', 'net', 'codagente');
            }

            public function previous(string $date): string
            {
                return $this->previousYear($date);
            }

            public function ranking(string $table): array
            {
                return $this->getRanking($table);
            }

            public function request(): Request
            {
                return $this->testRequest;
            }
        };

        $report->init(new Request(['query' => $query]));
        return $report;
    }
}
