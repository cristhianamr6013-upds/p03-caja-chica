<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Categoria;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@cajachica.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('12345678'),
            ]
        );

        $categorias = [
            ['nombre' => 'Transporte', 'descripcion' => 'Pasajes y taxis'],
            ['nombre' => 'Material de Oficina', 'descripcion' => 'Hojas, bolígrafos, tinta'],
            ['nombre' => 'Refrigerios', 'descripcion' => 'Agua, café, insumos'],
            ['nombre' => 'Limpieza', 'descripcion' => 'Artículos de aseo'],
            ['nombre' => 'Varios', 'descripcion' => 'Otros gastos menores'],
        ];

        foreach ($categorias as $cat) {
            Categoria::firstOrCreate(['nombre' => $cat['nombre']], $cat);
        }
    }
}