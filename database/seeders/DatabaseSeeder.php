<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Nuevos usuarios con contraseñas encriptadas en Bcrypt para Laravel
        DB::table('usuarios')->insert([
            [
                'nombre' => 'Erick',
                'apellido' => 'Sanchez',
                'correo' => 'erick.admin@duffnote.mx',
                'tipoUsuario' => 'Administrador',
                'usuario' => 'erick.admin',
                'password' => Hash::make('DuffNote2026*'),
                'activo' => 1,
            ],
            [
                'nombre' => 'Valeria',
                'apellido' => 'Mendoza',
                'correo' => 'caja.turno1@duffnote.mx',
                'tipoUsuario' => 'Cajero',
                'usuario' => 'valeria.caja',
                'password' => Hash::make('Caja2026*'),
                'activo' => 1,
            ],
            [
                'nombre' => 'Diego',
                'apellido' => 'Navarro',
                'correo' => 'almacen@duffnote.mx',
                'tipoUsuario' => 'Almacenista',
                'usuario' => 'diego.almacen',
                'password' => Hash::make('Almacen2026*'),
                'activo' => 1,
            ],
        ]);

        DB::table('empresa')->insert([
            'rfc' => 'DNF260101PUE',
            'nombre' => 'Duff-Note Deposito',
            'slogan' => 'Control inteligente de bebidas y abarrotes',
            'logo' => 'logo_duffnote.png',
            'mensaje' => 'Gracias por su preferencia!',
        ]);

        DB::table('categorias')->insert([
            ['idCategoria' => 1, 'categoria' => 'Cerveza Artesanal e Industrial', 'ubicacion' => 'Pasillo A - Refrigerador 1'],
            ['idCategoria' => 2, 'categoria' => 'Destilados y Licores', 'ubicacion' => 'Vitrina Principal'],
            ['idCategoria' => 3, 'categoria' => 'Refrescos y Mezcladores', 'ubicacion' => 'Pasillo B - Refrigerador 2'],
            ['idCategoria' => 4, 'categoria' => 'Botanas y Snacks', 'ubicacion' => 'Isla Central'],
            ['idCategoria' => 5, 'categoria' => 'Vinos de Mesa', 'ubicacion' => 'Cava Norte'],
            ['idCategoria' => 6, 'categoria' => 'Aguas y Sueros', 'ubicacion' => 'Pasillo B'],
        ]);

        DB::table('proveedor')->insert([
            ['idProveedor' => 1, 'nombre' => 'Cerveceria Minerva', 'apellido' => 'SA de CV', 'documento' => 'CMI080512AA1', 'direccion' => 'Zapopan, Jalisco', 'telefono' => '3312345678', 'correo' => 'ventas@minerva.mx'],
            ['idProveedor' => 2, 'nombre' => 'Distribuidora del Centro', 'apellido' => 'SRL', 'documento' => 'DCE120918BB2', 'direccion' => 'Tehuacan, Puebla', 'telefono' => '2381122334', 'correo' => 'pedidos@distcentro.mx'],
            ['idProveedor' => 3, 'nombre' => 'Casa Herradura', 'apellido' => 'SA de CV', 'documento' => 'CHE990101CC3', 'direccion' => 'Amatitan, Jalisco', 'telefono' => '3747480000', 'correo' => 'contacto@herradura.mx'],
            ['idProveedor' => 4, 'nombre' => 'Embotelladora del Sur', 'apellido' => 'SAPI', 'documento' => 'ESU150422DD4', 'direccion' => 'Puebla, Puebla', 'telefono' => '2229876543', 'correo' => 'surtido@embotelladorasur.mx'],
        ]);

        DB::table('cliente')->insert([
            ['idCliente' => 1, 'nombre' => 'Publico', 'apellido' => 'General', 'documento' => 'XAXX010101000', 'direccion' => 'Mostrador', 'telefono' => '0000000000', 'correo' => 'mostrador@duffnote.mx'],
            ['idCliente' => 2, 'nombre' => 'Roberto', 'apellido' => 'Hernandez', 'documento' => '', 'direccion' => 'Col. Centro, Tehuacan', 'telefono' => '2381456789', 'correo' => 'roberto.h@mail.com'],
            ['idCliente' => 3, 'nombre' => 'Fernanda', 'apellido' => 'Castillo', 'documento' => '', 'direccion' => 'Fracc. Reforma, Tehuacan', 'telefono' => '2381987654', 'correo' => 'fer.castillo@mail.com'],
            ['idCliente' => 4, 'nombre' => 'Bar La terraza', 'apellido' => 'SA', 'documento' => 'BLT200202EE5', 'direccion' => 'Av. Independencia 410', 'telefono' => '2381239876', 'correo' => 'compras@laterraza.mx'],
        ]);

        DB::table('tipopago')->insert([
            ['idTipoPago' => 1, 'clave' => 'EF', 'nombre' => 'Efectivo'],
            ['idTipoPago' => 2, 'clave' => 'TC', 'nombre' => 'Tarjeta Credito'],
            ['idTipoPago' => 3, 'clave' => 'TD', 'nombre' => 'Tarjeta Debito'],
            ['idTipoPago' => 4, 'clave' => 'TR', 'nombre' => 'Transferencia'],
        ]);

        // Nuevo catálogo de productos
        DB::table('entradas')->insert([
            ['idEntrada' => 1, 'codigo' => 'ART001', 'nomProd' => 'Minerva Colonial 355ml', 'stock' => 96, 'fecha' => '2026-12-01', 'precioEntrada' => 26.00, 'precioVenta' => 38.00, 'total' => 2496.00, 'idCategoria' => 1, 'idProveedor' => 1],
            ['idEntrada' => 2, 'codigo' => 'ART002', 'nomProd' => 'Minerva Stout 355ml', 'stock' => 72, 'fecha' => '2026-12-01', 'precioEntrada' => 28.00, 'precioVenta' => 42.00, 'total' => 2016.00, 'idCategoria' => 1, 'idProveedor' => 1],
            ['idEntrada' => 3, 'codigo' => 'CER010', 'nomProd' => 'Victoria Mega 1.2L', 'stock' => 60, 'fecha' => '2026-12-01', 'precioEntrada' => 31.00, 'precioVenta' => 44.00, 'total' => 1860.00, 'idCategoria' => 1, 'idProveedor' => 2],
            ['idEntrada' => 4, 'codigo' => 'DES001', 'nomProd' => 'Tequila Herradura Reposado 700ml', 'stock' => 24, 'fecha' => '2026-12-01', 'precioEntrada' => 540.00, 'precioVenta' => 720.00, 'total' => 12960.00, 'idCategoria' => 2, 'idProveedor' => 3],
            ['idEntrada' => 5, 'codigo' => 'DES002', 'nomProd' => 'Mezcal 400 Conejos 750ml', 'stock' => 18, 'fecha' => '2026-12-01', 'precioEntrada' => 480.00, 'precioVenta' => 650.00, 'total' => 8640.00, 'idCategoria' => 2, 'idProveedor' => 3],
            ['idEntrada' => 6, 'codigo' => 'MEZ001', 'nomProd' => 'Agua Mineral Topo Chico 600ml', 'stock' => 140, 'fecha' => '2026-12-01', 'precioEntrada' => 11.50, 'precioVenta' => 18.00, 'total' => 1610.00, 'idCategoria' => 3, 'idProveedor' => 4],
            ['idEntrada' => 7, 'codigo' => 'MEZ002', 'nomProd' => 'Schweppes Agua Quina 330ml', 'stock' => 85, 'fecha' => '2026-12-01', 'precioEntrada' => 14.00, 'precioVenta' => 22.00, 'total' => 1190.00, 'idCategoria' => 3, 'idProveedor' => 4],
            ['idEntrada' => 8, 'codigo' => 'BOT001', 'nomProd' => 'Cacahuates Japoneses Nishikawa 200g', 'stock' => 65, 'fecha' => '2026-12-01', 'precioEntrada' => 16.00, 'precioVenta' => 25.00, 'total' => 1040.00, 'idCategoria' => 4, 'idProveedor' => 2],
        ]);
    }
}
