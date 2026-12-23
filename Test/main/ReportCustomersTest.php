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
use FacturaScripts\Core\Model\Cliente;
use FacturaScripts\Core\Model\Ejercicio;
use FacturaScripts\Core\Model\FacturaCliente;
use FacturaScripts\Core\Model\GrupoClientes;
use FacturaScripts\Core\Request;
use FacturaScripts\Core\Tools;
use FacturaScripts\Plugins\Informes\Controller\ReportCustomers;
use FacturaScripts\Test\Traits\DefaultSettingsTrait;
use FacturaScripts\Test\Traits\LogErrorsTrait;
use FacturaScripts\Test\Traits\RandomDataTrait;
use PHPUnit\Framework\TestCase;

final class ReportCustomersTest extends TestCase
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
        self::removeTaxRegularization();
        self::loadCoreModels();
    }

    protected function setUp(): void
    {
        $this->exercises = array_column(Ejercicio::all(), 'codejercicio');
    }

    protected function tearDown(): void
    {
        foreach (array_reverse($this->models) as $model) {
            $this->assertTrue($model->delete(), 'cant-delete-' . $model->modelClassName());
            if ($model instanceof Cliente) {
                $model->getDefaultAddress()->delete();
            }
        }

        // las facturas de otros años crean su ejercicio
        foreach (Ejercicio::all() as $exercise) {
            if (!in_array($exercise->codejercicio, $this->exercises)) {
                $exercise->delete();
            }
        }

        $this->logErrors();
    }

    public function testDebtorsSubtractCollectedReceipts(): void
    {
        $customer = $this->createCustomer('Deudor');
        $before = $this->getReport([])->debtors()['total'];

        $invoice = $this->createInvoice($customer, date('Y-m-d'), 1000);
        $report = $this->getReport([]);
        $debtors = $report->debtors();
        $this->assertEqualsWithDelta($before['pending'] + $invoice->total, $debtors['total']['pending'], 0.01);

        // cobramos una parte: la deuda baja aunque la factura siga sin pagar
        $receipt = $invoice->getReceipts()[0];
        $receipt->importe = 100;
        $receipt->pagado = true;
        $this->assertTrue($receipt->save(), 'cant-save-receipt');

        $debtors = $report->debtors();
        $this->assertEqualsWithDelta($before['pending'] + $invoice->total - 100, $debtors['total']['pending'], 0.01);
        $this->assertSame($before['subjects'] + 1, $debtors['total']['subjects']);
        $this->assertEqualsWithDelta($before['overdue'], $debtors['total']['overdue'], 0.01);
    }

    public function testDebtorsShowOverdue(): void
    {
        $customer = $this->createCustomer('Moroso');
        $before = $this->getReport([])->debtors()['total'];

        $invoice = $this->createInvoice($customer, date('Y-m-d'), 500);
        $receipt = $invoice->getReceipts()[0];
        $receipt->fecha = $receipt->vencimiento = Tools::date('-3 days');
        $this->assertTrue($receipt->save(), 'cant-save-receipt');

        $debtors = $this->getReport([])->debtors();
        $this->assertEqualsWithDelta($before['overdue'] + $invoice->total, $debtors['total']['overdue'], 0.01);
        $this->assertSame($before['subjectsOverdue'] + 1, $debtors['total']['subjectsOverdue']);
    }

    public function testSalesAndDistribution(): void
    {
        $group = new GrupoClientes();
        $group->nombre = 'Mayoristas';
        $this->assertTrue($group->save(), 'cant-save-group');
        $this->models[] = $group;

        $first = $this->createCustomer('Ana', $group->codgrupo);
        $second = $this->createCustomer('Luis "Lucho"');
        $lost = $this->createCustomer('Eva');

        // año anterior, dentro y fuera de las mismas fechas
        $this->createInvoice($first, '2018-02-10', 200);
        $this->createInvoice($lost, '2018-02-10', 80);
        $this->createInvoice($first, '2018-11-10', 999);

        $this->createInvoice($second, '2019-01-10', 100);
        $this->createInvoice($first, '2019-02-10', 200);
        $this->createInvoice($first, '2019-03-10', 100, 'Alicante');

        $report = $this->getReport(['datefrom' => '2019-01-01', 'dateto' => '2019-06-30']);
        [$ranking, $lostCustomers] = $report->sales();

        $this->assertSame(
            [(string)$first->codcliente, (string)$second->codcliente, (string)$lost->codcliente],
            array_column($ranking['items'], 'code')
        );
        $this->assertSame('Luis "Lucho"', $ranking['items'][1]['name']);
        $this->assertEqualsWithDelta(300.0, $ranking['items'][0]['net'], 0.001);
        $this->assertEqualsWithDelta(75.0, $ranking['items'][0]['share'], 0.001);
        $this->assertEqualsWithDelta(50.0, $ranking['items'][0]['variation'], 0.001);
        $this->assertEqualsWithDelta(400.0, $ranking['total']['net'], 0.001);
        $this->assertSame(2, $ranking['subjects']);
        $this->assertNull($ranking['rest']);

        // Eva compró el año anterior y este no
        $this->assertSame(1, $lostCustomers['count']);
        $this->assertEqualsWithDelta(80.0, $lostCustomers['net'], 0.001);

        // cada distribución reparte el total del periodo
        $distribution = $report->distribution();
        $this->assertEqualsWithDelta(400.0, array_sum(array_column($distribution['countries'], 'net')), 0.001);
        $this->assertEqualsWithDelta(400.0, array_sum(array_column($distribution['groups'], 'net')), 0.001);

        $groups = array_column($distribution['groups'], null, 'name');
        $this->assertEqualsWithDelta(300.0, $groups['Mayoristas']['net'], 0.001);
        $this->assertSame(1, $groups['Mayoristas']['subjects']);

        $provinces = array_column($distribution['provinces'], 'net', 'name');
        $this->assertEqualsWithDelta(100.0, $provinces['Alicante'], 0.001);
    }

    public function testRankingLimit(): void
    {
        $current = [
            1 => ['name' => 'A', 'net' => 50.0, 'count' => 1],
            2 => ['name' => 'B', 'net' => 30.0, 'count' => 2],
            3 => ['name' => 'C', 'net' => 20.0, 'count' => 1]
        ];
        $ranking = $this->getReport([])->rank($current, [3 => ['name' => 'C', 'net' => 40.0, 'count' => 1]], 1);

        $this->assertCount(1, $ranking['items']);
        $this->assertSame(2, $ranking['rest']['items']);
        $this->assertSame(3, $ranking['rest']['count']);
        $this->assertEqualsWithDelta(50.0, $ranking['rest']['net'], 0.001);
        $this->assertEqualsWithDelta(50.0, $ranking['rest']['share'], 0.001);
        $this->assertEqualsWithDelta(25.0, $ranking['rest']['variation'], 0.001);
        $this->assertEqualsWithDelta(100.0, $ranking['total']['net'], 0.001);
    }

    public function testPortfolio(): void
    {
        $before = $this->getReport([])->portfolio();
        $customer = $this->createCustomer('Nuevo');

        // sin facturas de la empresa no cuenta
        $this->assertSame($before, $this->getReport([])->portfolio());

        $this->createInvoice($customer, date('Y-m-d'), 10);
        $after = $this->getReport([])->portfolio();
        foreach (['total', 'active', 'new'] as $key) {
            $this->assertSame($before[$key] + 1, $after[$key], $key);
        }
        $this->assertSame($before['inactive'], $after['inactive']);
    }

    private function createCustomer(string $name, ?string $codgrupo = null): Cliente
    {
        $customer = $this->getRandomCustomer('ReportCustomersTest');
        $customer->nombre = $name;
        $customer->codgrupo = $codgrupo;
        $this->assertTrue($customer->save(), 'cant-save-customer');
        $this->models[] = $customer;
        return $customer;
    }

    private function createInvoice(Cliente $customer, string $date, float $net, string $province = ''): FacturaCliente
    {
        $invoice = new FacturaCliente();
        $this->assertTrue($invoice->setSubject($customer));
        $this->assertTrue($invoice->setDate($date, '10:00:00'), 'cant-set-date');
        if ($province) {
            $invoice->provincia = $province;
            $invoice->codpais = Tools::settings('default', 'codpais');
        }
        $this->assertTrue($invoice->save(), 'cant-save-invoice');
        $this->models[] = $invoice;

        $line = $invoice->getNewLine();
        $line->cantidad = 1;
        $line->pvpunitario = $net;
        $this->assertTrue($line->save(), 'cant-save-line');
        $lines = [$line];
        $this->assertTrue(Calculator::calculate($invoice, $lines, true), 'cant-calculate');
        return $invoice;
    }

    private function getReport(array $query)
    {
        $report = new class ('ReportCustomers') extends ReportCustomers {
            /** @var Request */
            public $testRequest;

            public function init(Request $request): void
            {
                $this->testRequest = $request;
                $this->loadCompanies();
                $this->loadCompanyCountry();
                $this->loadPeriod();
                $this->loadActiveTab(array_keys(self::TABS));
            }

            public function debtors(): array
            {
                $this->loadDebts();
                return $this->debts;
            }

            public function distribution(): array
            {
                $this->loadSubjectDistribution();
                return $this->distribution;
            }

            public function portfolio(): array
            {
                $this->loadPortfolio();
                return $this->portfolio;
            }

            public function rank(array $current, array $previous, int $limit): array
            {
                return $this->buildRanking($current, $previous, $limit);
            }

            public function request(): Request
            {
                return $this->testRequest;
            }

            public function sales(): array
            {
                $this->loadRanking();
                return [$this->ranking, $this->lost];
            }
        };

        $report->init(new Request(['query' => $query]));
        return $report;
    }
}
