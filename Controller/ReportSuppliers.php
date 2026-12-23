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
use FacturaScripts\Dinamic\Model\ReciboProveedor;
use FacturaScripts\Plugins\Informes\Lib\Informes\SubjectReportTrait;

/**
 * Panel de proveedores: compras del periodo, acreedores, distribución de las compras y evolución de la cartera.
 *
 * @author Esteban Sánchez Martínez
 */
class ReportSuppliers extends Controller
{
    use SubjectReportTrait;

    /** @var array pestañas del informe */
    const TABS = [
        'ranking' => ['title' => 'purchases', 'icon' => 'fa-solid fa-ranking-star'],
        'debts' => ['title' => 'creditors', 'icon' => 'fa-solid fa-triangle-exclamation'],
        'distribution' => ['title' => 'distribution', 'icon' => 'fa-solid fa-map-location-dot'],
        'portfolio' => ['title' => 'supplier-base', 'icon' => 'fa-solid fa-users']
    ];

    public function __construct(string $className, string $url = '')
    {
        parent::__construct($className, $url);

        $this->subject = [
            'table' => 'proveedores',
            'key' => 'codproveedor',
            'contact' => 'idcontacto',
            'invoices' => 'facturasprov',
            'invoiceName' => 'nombre',
            'receipts' => 'recibospagosprov'
        ];
    }

    public function getPageData(): array
    {
        $data = parent::getPageData();
        $data['menu'] = 'reports';
        $data['title'] = 'suppliers';
        $data['icon'] = 'fa-solid fa-users';
        return $data;
    }

    public function run(): void
    {
        parent::run();

        // nos aseguramos de que existe la tabla de recibos
        new ReciboProveedor();

        $this->loadCompanies();
        $this->loadCompanyCountry();
        $this->loadPeriod();
        $this->loadActiveTab(array_keys(self::TABS));

        $this->loadRanking();
        $this->loadDebts();
        $this->loadSubjectDistribution();
        $this->loadPortfolio();
        $this->loadCharts();

        $this->view('ReportSuppliers.html.twig');
    }

    /**
     * El país y la provincia salen del contacto del proveedor: las facturas de compra no los tienen
     * en todas las versiones del core que admite el plugin.
     */
    protected function loadSubjectDistribution(): void
    {
        $this->loadDistribution("NULLIF(co.codpais, '')", "NULLIF(co.provincia, '')");
    }
}
