<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('products')->truncate();
        Product::create(['brand_id' => 1, 'price' => 11.66, 'name' => 'MAÍZ BLANCO O NO BLANCO']);
        Product::create(['brand_id' => 1, 'price' => 12.66, 'name' => 'FRIJOL ENVASADO O A GRANEL']);
        Product::create(['brand_id' => 2, 'price' => 22.77, 'name' => 'ARROZ ENVASADO O A GRANEL']);
        Product::create(['brand_id' => 2, 'price' => 23.77, 'name' => 'AZÚCAR ESTANDAR']);
        Product::create(['brand_id' => 3, 'price' => 33.88, 'name' => 'HARINA DE MAÍZ']);
        Product::create(['brand_id' => 3, 'price' => 34.88, 'name' => 'ACEITE VEGETAL COMESTIBLE']);
        Product::create(['brand_id' => 4, 'price' => 44.99, 'name' => 'ATÚN']);
        Product::create(['brand_id' => 4, 'price' => 45.99, 'name' => 'SARDINA']);
        Product::create(['brand_id' => 5, 'price' => 55.00, 'name' => 'LECHE EN POLVO']);
        Product::create(['brand_id' => 5, 'price' => 56.00, 'name' => 'CHILES JALAPEÑOS, CHIPOTLE, RAJAS O SERRANOS ENLATADOS']);
    }
}
