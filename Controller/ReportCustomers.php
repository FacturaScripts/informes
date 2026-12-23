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

use FacturaScripts\Core\Template\Controller;
use FacturaScripts\Dinamic\Model\ReciboCliente;
use FacturaScripts\Plugins\Informes\Lib\Informes\SubjectReportTrait;

/**
 * Panel de clientes: ventas del periodo, deudores, distribución de las ventas y evolución de la cartera.
 *
 * @author Abderrahim Darghal Belkacemi
 */
class ReportCustomers extends Controller
{
    use SubjectReportTrait;

    /** @var array pestañas del informe */
    const TABS = [
        'ranking' => ['title' => 'sales', 'icon' => 'fa-solid fa-ranking-star'],
        'debts' => ['title' => 'debtors', 'icon' => 'fa-solid fa-triangle-exclamation'],
        'distribution' => ['title' => 'distribution', 'icon' => 'fa-solid fa-map-location-dot'],
        'portfolio' => ['title' => 'customer-base', 'icon' => 'fa-solid fa-users']
    ];

    public function __construct(string $className, string $url = '')
    {
        parent::__construct($className, $url);

        $this->subject = [
            'table' => 'clientes',
            'key' => 'codcliente',
            'contact' => 'idcontactofact',
            'invoices' => 'facturascli',
            'invoiceName' => 'nombrecliente',
            'receipts' => 'recibospagoscli'
        ];
    }

    public function getPageData(): array
    {
        $data = parent::getPageData();
        $data['menu'] = 'reports';
        $data['title'] = 'clients';
        $data['icon'] = 'fa-solid fa-users';
        return $data;
    }

    public function run(): void
    {
        parent::run();

        // nos aseguramos de que existe la tabla de recibos
        new ReciboCliente();

        $this->loadCompanies();
        $this->loadCompanyCountry();
        $this->loadPeriod();
        $this->loadActiveTab(array_keys(self::TABS));

        $this->loadRanking();
        $this->loadDebts();
        $this->loadSubjectDistribution();
        $this->loadPortfolio();
        $this->loadCharts();

        $this->view('ReportCustomers.html.twig');
    }

    /**
     * El país y la provincia salen de la factura y, si no los tiene, del contacto de facturación del cliente.
     */
    protected function loadSubjectDistribution(): void
    {
        $this->loadDistribution(
            "COALESCE(NULLIF(f.codpais, ''), NULLIF(co.codpais, ''))",
            "COALESCE(NULLIF(f.provincia, ''), NULLIF(co.provincia, ''))"
        );

        $this->distribution['groups'] = $this->getDistribution(
            's.codgrupo',
            'g.nombre',
            ' LEFT JOIN gruposclientes g ON g.codgrupo = s.codgrupo'
        );
    }
}
