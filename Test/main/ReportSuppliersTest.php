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
use FacturaScripts\Core\Model\Ejercicio;
use FacturaScripts\Core\Model\FacturaProveedor;
use FacturaScripts\Core\Model\Proveedor;
use FacturaScripts\Core\Request;
use FacturaScripts\Core\Tools;
use FacturaScripts\Plugins\Informes\Controller\ReportSuppliers;
use FacturaScripts\Test\Traits\DefaultSettingsTrait;
use FacturaScripts\Test\Traits\LogErrorsTrait;
use FacturaScripts\Test\Traits\RandomDataTrait;
use PHPUnit\Framework\TestCase;

final class ReportSuppliersTest extends TestCase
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
            if ($model instanceof Proveedor) {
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

    public function testCreditorsSubtractCollectedReceipts(): void
    {
        $supplier = $this->createSupplier('Acreedor');
        $before = $this->getReport([])->creditors()['total'];

        $invoice = $this->createInvoice($supplier, date('Y-m-d'), 1000);
        $report = $this->getReport([]);
        $creditors = $report->creditors();
        $this->assertEqualsWithDelta($before['pending'] + $invoice->total, $creditors['total']['pending'], 0.01);

        // pagamos una parte: la deuda baja aunque la factura siga sin pagar
        $receipt = $invoice->getReceipts()[0];
        $receipt->importe = 100;
        $receipt->pagado = true;
        $this->assertTrue($receipt->save(), 'cant-save-receipt');

        $creditors = $report->creditors();
        $this->assertEqualsWithDelta($before['pending'] + $invoice->total - 100, $creditors['total']['pending'], 0.01);
        $this->assertSame($before['subjects'] + 1, $creditors['total']['subjects']);
        $this->assertEqualsWithDelta($before['overdue'], $creditors['total']['overdue'], 0.01);
    }

    public function testCreditorsShowOverdue(): void
    {
        $supplier = $this->createSupplier('Vencido');
        $before = $this->getReport([])->creditors()['total'];

        $invoice = $this->createInvoice($supplier, date('Y-m-d'), 500);
        $receipt = $invoice->getReceipts()[0];
        $receipt->fecha = $receipt->vencimiento = Tools::date('-3 days');
        $this->assertTrue($receipt->save(), 'cant-save-receipt');

        $creditors = $this->getReport([])->creditors();
        $this->assertEqualsWithDelta($before['overdue'] + $invoice->total, $creditors['total']['overdue'], 0.01);
        $this->assertSame($before['subjectsOverdue'] + 1, $creditors['total']['subjectsOverdue']);
    }

    public function testPurchasesAndDistribution(): void
    {
        $first = $this->createSupplier('Ana', 'Alicante');
        $second = $this->createSupplier('Luis "Lucho"');
        $lost = $this->createSupplier('Eva');

        // año anterior, dentro y fuera de las mismas fechas
        $this->createInvoice($first, '2018-02-10', 200);
        $this->createInvoice($lost, '2018-02-10', 80);
        $this->createInvoice($first, '2018-11-10', 999);

        $this->createInvoice($second, '2019-01-10', 100);
        $this->createInvoice($first, '2019-02-10', 200);
        $this->createInvoice($first, '2019-03-10', 100);

        $report = $this->getReport(['datefrom' => '2019-01-01', 'dateto' => '2019-06-30']);
        [$ranking, $lostSuppliers] = $report->purchases();

        $this->assertSame(
            [(string)$first->codproveedor, (string)$second->codproveedor, (string)$lost->codproveedor],
            array_column($ranking['items'], 'code')
        );
        $this->assertSame('Luis "Lucho"', $ranking['items'][1]['name']);
        $this->assertEqualsWithDelta(300.0, $ranking['items'][0]['net'], 0.001);
        $this->assertEqualsWithDelta(75.0, $ranking['items'][0]['share'], 0.001);
        $this->assertEqualsWithDelta(50.0, $ranking['items'][0]['variation'], 0.001);
        $this->assertEqualsWithDelta(400.0, $ranking['total']['net'], 0.001);
        $this->assertSame(2, $ranking['subjects']);
        $this->assertNull($ranking['rest']);

        // a Eva se le compró el año anterior y este no
        $this->assertSame(1, $lostSuppliers['count']);
        $this->assertEqualsWithDelta(80.0, $lostSuppliers['net'], 0.001);

        // la provincia sale del contacto del proveedor
        $distribution = $report->distribution();
        $this->assertEqualsWithDelta(400.0, array_sum(array_column($distribution['countries'], 'net')), 0.001);
        $provinces = array_column($distribution['provinces'], 'net', 'name');
        $this->assertEqualsWithDelta(300.0, $provinces['Alicante'], 0.001);
    }

    public function testPortfolio(): void
    {
        $before = $this->getReport([])->portfolio();
        $supplier = $this->createSupplier('Nuevo');

        // sin facturas de la empresa no cuenta
        $this->assertSame($before, $this->getReport([])->portfolio());

        $this->createInvoice($supplier, date('Y-m-d'), 10);
        $after = $this->getReport([])->portfolio();
        foreach (['total', 'active', 'new'] as $key) {
            $this->assertSame($before[$key] + 1, $after[$key], $key);
        }
        $this->assertSame($before['inactive'], $after['inactive']);
    }

    private function createSupplier(string $name, string $province = ''): Proveedor
    {
        $supplier = $this->getRandomSupplier('ReportSuppliersTest');
        $supplier->nombre = $name;
        $this->assertTrue($supplier->save(), 'cant-save-supplier');
        $this->models[] = $supplier;

        if ($province) {
            $address = $supplier->getDefaultAddress();
            $address->codpais = Tools::settings('default', 'codpais');
            $address->provincia = $province;
            $this->assertTrue($address->save(), 'cant-save-address');
        }

        return $supplier;
    }

    private function createInvoice(Proveedor $supplier, string $date, float $net): FacturaProveedor
    {
        $invoice = new FacturaProveedor();
        $this->assertTrue($invoice->setSubject($supplier));
        $this->assertTrue($invoice->setDate($date, '10:00:00'), 'cant-set-date');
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
        $report = new class ('ReportSuppliers') extends ReportSuppliers {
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

            public function creditors(): array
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

            public function request(): Request
            {
                return $this->testRequest;
            }

            public function purchases(): array
            {
                $this->loadRanking();
                return [$this->ranking, $this->lost];
            }
        };

        $report->init(new Request(['query' => $query]));
        return $report;
    }
}
