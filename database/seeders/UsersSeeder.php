<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('users')->truncate();
        //omitimos el  Hash::make('atv'), porque creamos el mutator en el modelo.
        $password = config('constants.admin.password');

        if (env('APP_ENV') == 'local') {
            User::create([
                'name' => 'Trust_Value_Administrador',
                'username' => 'tv_admin',
                'password' => $password,
                'brand_id' => 1,
                'limited_attendance' => 0,
                'start_date' => now()->subMonth(3)->format('Y-m-d')
            ])->assignRole('administrador');
            User::create([
                'name' => 'operador',
                'username' => 'tv_ope',
                'password' => 'atv',
                'brand_id' => 1,
                'branch_office_id' => 1,
                'start_date' => now()->subYear()->subDays(10)->format('Y-m-d') //para que nos de una fecha mayor a 1 año
            ])
                ->assignRole('empleado');
            User::create([
                'name' => 'operador2',
                'username' => 'eugene.gibson',
                'password' => 'atv',
                'brand_id' => 2,
                'key_phone' => 'abc',
                'username_verified_at' => now(),
                'start_date' => now()->subMonth(2)->format('Y-m-d')
            ])->assignRole('empleado');
            User::factory()->count(99)->create();
        } else {
            User::create(['name' => 'Trust_Value_Administrador', 'username' => 'tv_admin', 'password' => $password])->assignRole('administrador');
        }
    }
}
