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

use FacturaScripts\Dinamic\Model\Cliente;
use FacturaScripts\Dinamic\Model\Proveedor;

/**
 * Sujeto del informe de desgloses: el cliente en las ventas o el proveedor en las compras.
 *
 * @author Esteban Sánchez Martínez <esteban@factura.city>
 */
class BreakdownSubject
{
    /** @var array enlaces ya calculados [código | nombre => html] */
    private $links = [];

    /** @var bool true si el desglose es de compras. */
    private $purchases;

    /**
     * @param bool $purchases true para compras (proveedores), false para ventas (clientes).
     */
    public function __construct(bool $purchases)
    {
        $this->purchases = $purchases;
    }

    /**
     * Devuelve el nombre del cliente o del proveedor de un documento.
     *
     * @param array $document fila de la consulta de documentos.
     *
     * @return string
     */
    public function documentName(array $document): string
    {
        return (string)($document[$this->purchases ? 'nombre' : 'nombrecliente'] ?? '');
    }

    /**
     * Devuelve el texto con el enlace a la ficha, o solo el texto si la ficha no existe.
     * Clientes y proveedores pueden compartir código, por eso se busca solo en el modelo que toca.
     *
     * @param string $label texto con el formato «código | nombre».
     *
     * @return string
     */
    public function link(string $label): string
    {
        // memoizamos por texto para evitar recargar la misma ficha en cada fila
        if (array_key_exists($label, $this->links)) {
            return $this->links[$label];
        }

        $code = explode(' | ', $label)[0];
        $subject = $this->purchases ? new Proveedor() : new Cliente();
        $this->links[$label] = $code !== '' && $subject->load($code)
            ? '<a href="' . $subject->url() . '" target="_blank">' . $label . '</a>'
            : $label;

        return $this->links[$label];
    }

    /**
     * Devuelve la clave de traducción del título de la columna.
     *
     * @return string
     */
    public function title(): string
    {
        return $this->purchases ? 'supplier' : 'customer';
    }
}
