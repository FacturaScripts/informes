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

namespace FacturaScripts\Test\Plugins;

use FacturaScripts\Core\Model\Cliente;
use FacturaScripts\Core\Model\Proveedor;
use FacturaScripts\Plugins\Informes\Lib\Informes\BreakdownSubject;
use FacturaScripts\Test\Traits\LogErrorsTrait;
use FacturaScripts\Test\Traits\RandomDataTrait;
use PHPUnit\Framework\TestCase;

/**
 * Comprueba el título, el nombre y los enlaces del informe de desgloses en compras y en ventas.
 *
 * @author Esteban Sánchez Martínez <esteban@factura.city>
 */
final class BreakdownSubjectTest extends TestCase
{
    use LogErrorsTrait;
    use RandomDataTrait;

    /** @var string código compartido por el cliente y el proveedor de prueba. */
    const CODE = 'TSTBRK1';

    /** @var array modelos a eliminar, en orden de creación. */
    private $models = [];

    /**
     * Cada desglose lee el nombre de la columna de su tabla de documentos.
     */
    public function testDocumentName(): void
    {
        $this->assertSame('Ana', (new BreakdownSubject(false))->documentName(['nombrecliente' => 'Ana']));
        $this->assertSame('Solred', (new BreakdownSubject(true))->documentName(['nombre' => 'Solred']));
        $this->assertSame('', (new BreakdownSubject(true))->documentName([]));
    }

    /**
     * Un proveedor que no existe no enlaza al cliente que tiene su código.
     */
    public function testLinkWithoutSupplier(): void
    {
        $this->createCustomer();
        $label = self::CODE . ' | Nombre';

        $this->assertSame($label, (new BreakdownSubject(true))->link($label));
    }

    /**
     * Con el mismo código, compras enlaza al proveedor y ventas al cliente.
     */
    public function testLinkWithSharedCode(): void
    {
        $customer = $this->createCustomer();
        $supplier = $this->createSupplier();
        $label = self::CODE . ' | Nombre';

        $sales = (new BreakdownSubject(false))->link($label);
        $this->assertStringContainsString('href="' . $customer->url() . '"', $sales);
        $this->assertStringContainsString('EditCliente', $sales);

        $purchases = (new BreakdownSubject(true))->link($label);
        $this->assertStringContainsString('href="' . $supplier->url() . '"', $purchases);
        $this->assertStringContainsString('EditProveedor', $purchases);
        $this->assertStringContainsString($label, $purchases);
    }

    /**
     * La columna se titula según el tipo de desglose.
     */
    public function testTitle(): void
    {
        $this->assertSame('customer', (new BreakdownSubject(false))->title());
        $this->assertSame('supplier', (new BreakdownSubject(true))->title());
    }

    /**
     * Crea un cliente con el código compartido.
     *
     * @return Cliente
     */
    private function createCustomer(): Cliente
    {
        $customer = $this->getRandomCustomer('BreakdownSubjectTest');
        $customer->codcliente = self::CODE;
        $this->assertTrue($customer->save(), 'cant-save-customer');
        $this->models[] = $customer;
        return $customer;
    }

    /**
     * Crea un proveedor con el código compartido.
     *
     * @return Proveedor
     */
    private function createSupplier(): Proveedor
    {
        $supplier = $this->getRandomSupplier('BreakdownSubjectTest');
        $supplier->codproveedor = self::CODE;
        $this->assertTrue($supplier->save(), 'cant-save-supplier');
        $this->models[] = $supplier;
        return $supplier;
    }

    /**
     * Elimina los clientes y proveedores creados y sus direcciones.
     */
    protected function tearDown(): void
    {
        foreach (array_reverse($this->models) as $model) {
            $address = $model->getDefaultAddress();
            $model->delete();
            $address->delete();
        }

        $this->logErrors();
    }
}
