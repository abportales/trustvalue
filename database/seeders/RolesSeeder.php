<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('permissions')->truncate();
        DB::table('roles')->truncate();
        DB::table('role_has_permissions')->truncate();

        $administrator = Role::create(['name' => 'administrador']);
        $employee = Role::create(['name' => 'empleado']);

        //companies
        Permission::create(['name' => 'companies.index'])->syncRoles([$administrator]);
        Permission::create(['name' => 'companies.store'])->syncRoles([$administrator]);
        Permission::create(['name' => 'companies.show'])->syncRoles([$administrator]);
        Permission::create(['name' => 'companies.update'])->syncRoles([$administrator]);
        Permission::create(['name' => 'companies.destroy'])->syncRoles([$administrator]);

        //regions
        Permission::create(['name' => 'regions.index'])->syncRoles([$administrator]);
        Permission::create(['name' => 'regions.store'])->syncRoles([$administrator]);
        Permission::create(['name' => 'regions.show'])->syncRoles([$administrator]);
        Permission::create(['name' => 'regions.update'])->syncRoles([$administrator]);
        Permission::create(['name' => 'regions.destroy'])->syncRoles([$administrator]);

        //brands
        Permission::create(['name' => 'brands.index'])->syncRoles([$administrator]);
        Permission::create(['name' => 'brands.store'])->syncRoles([$administrator]);
        Permission::create(['name' => 'brands.show'])->syncRoles([$administrator]);
        Permission::create(['name' => 'brands.update'])->syncRoles([$administrator]);
        Permission::create(['name' => 'brands.destroy'])->syncRoles([$administrator]);

        //branch-offices
        Permission::create(['name' => 'branch-offices.index'])->syncRoles([$administrator]);
        Permission::create(['name' => 'branch-offices.store'])->syncRoles([$administrator]);
        Permission::create(['name' => 'branch-offices.show'])->syncRoles([$administrator]);
        Permission::create(['name' => 'branch-offices.update'])->syncRoles([$administrator]);
        Permission::create(['name' => 'branch-offices.destroy'])->syncRoles([$administrator]);

        //users
        Permission::create(['name' => 'users.index'])->syncRoles([$administrator]);
        Permission::create(['name' => 'users.store'])->syncRoles([$administrator]);
        Permission::create(['name' => 'users.show'])->syncRoles([$administrator]);
        Permission::create(['name' => 'users.update'])->syncRoles([$administrator]);
        Permission::create(['name' => 'users.destroy'])->syncRoles([$administrator]);

        //employee-types
        Permission::create(['name' => 'employee-types.index'])->syncRoles([$administrator]);
        Permission::create(['name' => 'employee-types.store'])->syncRoles([$administrator]);
        Permission::create(['name' => 'employee-types.show'])->syncRoles([$administrator]);
        Permission::create(['name' => 'employee-types.update'])->syncRoles([$administrator]);
        Permission::create(['name' => 'employee-types.destroy'])->syncRoles([$administrator]);

        //laboral-attendances
        Permission::create(['name' => 'laboral-attendances.index'])->syncRoles([$administrator]);
        Permission::create(['name' => 'laboral-attendances.store'])->syncRoles([$administrator, $employee]);
        Permission::create(['name' => 'laboral-attendances.show'])->syncRoles([$administrator]);
        Permission::create(['name' => 'laboral-attendances.update'])->syncRoles([$administrator, $employee]);
        Permission::create(['name' => 'laboral-attendances.destroy'])->syncRoles([$administrator]);

        //evidences
        Permission::create(['name' => 'evidences.index'])->syncRoles([$administrator]);
        Permission::create(['name' => 'evidences.store'])->syncRoles([$administrator, $employee]);
        Permission::create(['name' => 'evidences.show'])->syncRoles([$administrator]);
        Permission::create(['name' => 'evidences.update'])->syncRoles([$administrator, $employee]);
        Permission::create(['name' => 'evidences.destroy'])->syncRoles([$administrator]);

        //announcements
        Permission::create(['name' => 'announcements.index'])->syncRoles([$administrator, $employee]);
        Permission::create(['name' => 'announcements.store'])->syncRoles([$administrator]);
        Permission::create(['name' => 'announcements.show'])->syncRoles([$administrator]);
        Permission::create(['name' => 'announcements.update'])->syncRoles([$administrator]);
        Permission::create(['name' => 'announcements.destroy'])->syncRoles([$administrator]);

        //announcements by folio
        Permission::create(['name' => 'announcements-by-folio.show'])->syncRoles([$administrator]);
        Permission::create(['name' => 'announcements-by-folio.update'])->syncRoles([$administrator]);
        Permission::create(['name' => 'announcements-by-folio.destroy'])->syncRoles([$administrator]);

        //products
        Permission::create(['name' => 'products.index'])->syncRoles([$administrator, $employee]);
        Permission::create(['name' => 'products.store'])->syncRoles([$administrator]);
        Permission::create(['name' => 'products.show'])->syncRoles([$administrator, $employee]);
        Permission::create(['name' => 'products.update'])->syncRoles([$administrator]);
        Permission::create(['name' => 'products.destroy'])->syncRoles([$administrator]);

        //surveys
        Permission::create(['name' => 'surveys.index'])->syncRoles([$administrator, $employee]);
        Permission::create(['name' => 'surveys.store'])->syncRoles([$administrator]);
        Permission::create(['name' => 'surveys.show'])->syncRoles([$administrator, $employee]);
        Permission::create(['name' => 'surveys.update'])->syncRoles([$administrator]);
        Permission::create(['name' => 'surveys.destroy'])->syncRoles([$administrator]);

        //questions
        Permission::create(['name' => 'questions.index'])->syncRoles([$administrator]);
        Permission::create(['name' => 'questions.store'])->syncRoles([$administrator]);
        Permission::create(['name' => 'questions.show'])->syncRoles([$administrator]);
        Permission::create(['name' => 'questions.update'])->syncRoles([$administrator]);
        Permission::create(['name' => 'questions.destroy'])->syncRoles([$administrator]);

        //evaluations
        Permission::create(['name' => 'evaluations.index'])->syncRoles([$administrator, $employee]);
        Permission::create(['name' => 'evaluations.store'])->syncRoles([$administrator]);
        Permission::create(['name' => 'evaluations.show'])->syncRoles([$administrator, $employee]);
        Permission::create(['name' => 'evaluations.update'])->syncRoles([$administrator]);
        Permission::create(['name' => 'evaluations.destroy'])->syncRoles([$administrator]);

        //evaluation-questions
        Permission::create(['name' => 'evaluation-questions.index'])->syncRoles([$administrator]);
        Permission::create(['name' => 'evaluation-questions.store'])->syncRoles([$administrator]);
        Permission::create(['name' => 'evaluation-questions.show'])->syncRoles([$administrator]);
        Permission::create(['name' => 'evaluation-questions.update'])->syncRoles([$administrator]);
        Permission::create(['name' => 'evaluation-questions.destroy'])->syncRoles([$administrator]);

        //laboral-absences
        Permission::create(['name' => 'laboral-absences.index'])->syncRoles([$administrator, $employee]);
        Permission::create(['name' => 'laboral-absences.store'])->syncRoles([$administrator, $employee]);
        Permission::create(['name' => 'laboral-absences.show'])->syncRoles([$administrator, $employee]);
        Permission::create(['name' => 'laboral-absences.update'])->syncRoles([$administrator]);
        Permission::create(['name' => 'laboral-absences.destroy'])->syncRoles([$administrator]);

        //law-holidays
        Permission::create(['name' => 'law-holidays.index'])->syncRoles([$administrator]);
        Permission::create(['name' => 'law-holidays.show'])->syncRoles([$administrator]);

        //evaluation-answers
        Permission::create(['name' => 'evaluation-answers.store'])->syncRoles([$administrator, $employee]);

        //survey-answers
        Permission::create(['name' => 'survey-answers.store'])->syncRoles([$administrator, $employee]);

        //simulators
        Permission::create(['name' => 'simulators.index'])->syncRoles([$administrator, $employee]);
        Permission::create(['name' => 'simulators.store'])->syncRoles([$administrator]);
        Permission::create(['name' => 'simulators.show'])->syncRoles([$administrator]);
        Permission::create(['name' => 'simulators.update'])->syncRoles([$administrator]);
        Permission::create(['name' => 'simulators.destroy'])->syncRoles([$administrator]);

        /**
         * Excel imports just for admin
         */
        Permission::create(['name' => 'products.import'])->syncRoles([$administrator]);

        /**
         * Queries
         */
        Permission::create(['name' => 'employees-daily-reason.query'])->syncRoles([$administrator]);
    }
}
