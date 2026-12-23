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

use FacturaScripts\Core\Model\Contacto;
use FacturaScripts\Core\Request;
use FacturaScripts\Core\Tools;
use FacturaScripts\Plugins\Informes\Controller\ReportContacts;
use FacturaScripts\Test\Traits\DefaultSettingsTrait;
use FacturaScripts\Test\Traits\LogErrorsTrait;
use FacturaScripts\Test\Traits\RandomDataTrait;
use PHPUnit\Framework\TestCase;

final class ReportContactsTest extends TestCase
{
    use DefaultSettingsTrait;
    use LogErrorsTrait;
    use RandomDataTrait;

    /** @var Contacto[] contactos a eliminar */
    private $contacts = [];

    public static function setUpBeforeClass(): void
    {
        self::setDefaultSettings();
        self::loadCoreModels();
    }

    protected function tearDown(): void
    {
        foreach ($this->contacts as $contact) {
            $this->assertTrue($contact->delete(), 'cant-delete-contact');
        }

        $this->logErrors();
    }

    public function testBase(): void
    {
        $before = $this->getReport()->base();
        $this->createContact('2019-01-10', ['email' => 'ana@example.com', 'telefono2' => '600000000']);
        $this->createContact('2019-01-10', ['admitemarketing' => true, 'verificado' => true]);

        $after = $this->getReport()->base();
        $this->assertSame($before['total'] + 2, $after['total']);
        foreach (['email', 'phone', 'marketing', 'verified'] as $key) {
            $this->assertSame($before['stats'][$key]['count'] + 1, $after['stats'][$key]['count'], $key);
        }
        $this->assertSame($before['stats']['customers']['count'], $after['stats']['customers']['count']);

        // sin el plugin CRM no hay fuentes ni intereses
        $this->assertArrayNotHasKey('source', $after['stats']);
    }

    public function testCustomers(): void
    {
        $before = $this->getReport();
        $base = $before->base();
        $summary = $before->summary();

        // al crear un cliente se crea su contacto
        $customer = $this->getRandomCustomer('ReportContactsTest');
        $this->assertTrue($customer->save(), 'cant-save-customer');
        $after = $this->getReport();
        $afterBase = $after->base();
        $afterSummary = $after->summary();

        $this->assertTrue($customer->getDefaultAddress()->delete(), 'cant-delete-contact');
        $this->assertTrue($customer->delete(), 'cant-delete-customer');

        $this->assertSame($base['stats']['customers']['count'] + 1, $afterBase['stats']['customers']['count']);
        $this->assertSame($summary['count'] + 1, $afterSummary['count']);
        $this->assertSame($summary['customers']['count'] + 1, $afterSummary['customers']['count']);
    }

    public function testDistribution(): void
    {
        $country = Tools::settings('default', 'codpais');
        $this->createContact('2019-01-10', ['codpais' => $country, 'provincia' => 'Provincia de prueba']);
        $this->createContact('2019-01-10', ['codpais' => $country, 'provincia' => 'Provincia de prueba']);

        $report = $this->getReport();
        $distribution = $report->distribution();
        $provinces = array_column($distribution['provinces'], 'subjects', 'name');
        $this->assertSame(2, $provinces['Provincia de prueba']);

        // los países reparten todos los contactos
        $this->assertSame($report->base()['total'], array_sum(array_column($distribution['countries'], 'subjects')));
    }

    public function testNewContacts(): void
    {
        // año anterior, dentro y fuera de las mismas fechas
        $this->createContact('2018-02-10');
        $this->createContact('2018-02-10');
        $this->createContact('2018-11-10');

        $this->createContact('2019-01-01', ['admitemarketing' => true]);
        $this->createContact('2019-03-10');
        $this->createContact('2019-06-30');
        $this->createContact('2019-07-01');

        $report = $this->getReport(['datefrom' => '2019-01-01', 'dateto' => '2019-06-30']);
        $summary = $report->summary();
        $this->assertSame(3, $summary['count']);
        $this->assertSame(2, $summary['previous']);
        $this->assertEqualsWithDelta(50.0, $summary['variation'], 0.001);
        $this->assertSame(1, $summary['marketing']['count']);
        $this->assertEqualsWithDelta(33.3, $summary['marketing']['share'], 0.001);
        $this->assertSame(0, $summary['customers']['count']);

        // la gráfica por meses cuadra con el total
        $sources = $report->charts()['byMonth']->getChart()->getDataSources();
        $this->assertSame(3, (int)array_sum(array_column(reset($sources), 'ycol')));
    }

    private function createContact(string $date, array $values = []): Contacto
    {
        $contact = new Contacto($values);
        $contact->nombre = 'ReportContactsTest';
        $contact->fechaalta = $date;
        $this->assertTrue($contact->save(), 'cant-save-contact');
        $this->contacts[] = $contact;
        return $contact;
    }

    private function getReport(array $query = [])
    {
        $report = new class ('ReportContacts') extends ReportContacts {
            /** @var Request */
            public $testRequest;

            public function base(): array
            {
                $this->loadBase();
                return $this->base;
            }

            public function charts(): array
            {
                $this->loadCharts();
                return $this->charts;
            }

            public function distribution(): array
            {
                $this->loadDistribution();
                return $this->distribution;
            }

            public function init(Request $request): void
            {
                $this->testRequest = $request;
                $this->loadPeriod();
                $this->loadActiveTab(array_keys(self::TABS));
            }

            public function request(): Request
            {
                return $this->testRequest;
            }

            public function summary(): array
            {
                $this->loadSummary();
                return $this->summary;
            }
        };

        $report->init(new Request(['query' => $query]));
        return $report;
    }
}
