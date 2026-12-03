<?php

namespace Database\Seeders;

use App\Models\Alquiler;
use App\Models\Cliente;
use App\Models\Devolucion;
use App\Models\PersonalAlmacen;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Usuario Administrador
        User::factory()->create([
            'name'     => 'Admin Cusco Trekking',
            'email'    => 'admin@trekkingcusco.pe',
            'password' => 'password',
            'rol'      => 'administrador',
        ]);

        // 2. Usuario Atención al cliente
        User::factory()->create([
            'name'     => 'Lucía Rojas',
            'email'    => 'atencion@trekkingcusco.pe',
            'password' => 'password',
            'rol'      => 'atencion',
        ]);

        // 3. Personal de almacén con acceso al sistema (2 activos)
        $userPersonal1 = User::factory()->create([
            'name'     => 'Mateo Quispe',
            'email'    => 'mateo@trekkingcusco.pe',
            'password' => 'password',
            'rol'      => 'almacen',
        ]);

        $personal1 = PersonalAlmacen::factory()->create([
            'user_id'         => $userPersonal1->id,
            'dni'             => '71234567',
            'nombres'         => 'Mateo',
            'apellidos'       => 'Quispe Huamán',
            'turno'           => 'Mañana (06:00 - 14:00)',
            'codigo_empleado' => 'EMP-001',
            'activo'          => true,
        ]);

        $userPersonal2 = User::factory()->create([
            'name'     => 'Valeria Condori',
            'email'    => 'valeria@trekkingcusco.pe',
            'password' => 'password',
            'rol'      => 'almacen',
        ]);

        $personal2 = PersonalAlmacen::factory()->create([
            'user_id'         => $userPersonal2->id,
            'dni'             => '72345678',
            'nombres'         => 'Valeria',
            'apellidos'       => 'Condori Mamani',
            'turno'           => 'Tarde (14:00 - 22:00)',
            'codigo_empleado' => 'EMP-002',
            'activo'          => true,
        ]);

        // 4. Personal inactivo sin cuenta de usuario (para probar restricciones)
        PersonalAlmacen::factory()->create([
            'user_id'         => null,
            'dni'             => '73456789',
            'nombres'         => 'Carlos',
            'apellidos'       => 'Ccahuana Tito',
            'turno'           => 'Completo (08:00 - 17:00)',
            'codigo_empleado' => 'EMP-003',
            'activo'          => false,
        ]);

        // 5. Clientes (15 turistas nacionales y extranjeros)
        $clientes = Cliente::factory(15)->create();

        // 6. Alquileres (20 registros distribuidos entre el personal activo y los clientes)
        $personalActivo = collect([$personal1, $personal2]);

        $alquileres = Alquiler::factory(20)
            ->recycle($clientes)
            ->recycle($personalActivo)
            ->create();

        // 7. Devoluciones (1 a 1 solo para los alquileres en estado 'devuelto')
        $alquileres->where('estado', 'devuelto')->each(function (Alquiler $alquiler) {
            Devolucion::factory()->create([
                'alquiler_id' => $alquiler->id,
            ]);
        });
    }
}