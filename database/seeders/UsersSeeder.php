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
        User::create(['name' => 'Trust_Value_Administrador', 'username' => 'tv_admin', 'password' => $password])
            ->assignRole('administrador');
        if (env('APP_ENV') == 'local') {
            User::create(['name' => 'operador', 'username' => 'tv_ope', 'password' => 'atv'])
                ->assignRole('empleado');
            User::factory()->count(48)->create();
        }
    }
}
