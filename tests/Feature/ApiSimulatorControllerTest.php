<?php

namespace Tests\Feature;

use App\Models\Simulator;
use Illuminate\Http\Response;
use Tests\TestCase;

class ApiSimulatorControllerTest extends TestCase
{
    protected static $id = 1;
    protected static $data = [
        'branch_office_id' => 100,
        'products' => [
            // ['id' => 430, 'pieces' => 10, 'amount' => 0],
            ['id' => 430],
            // ['id' => 480, 'pieces' => 0, 'amount' => 0],
            ['id' => 480],
        ],
    ];

    /**
     * store error. @test
     */
    public function store_error_data_empty()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/simulators', [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee("El campo branch office id es obligatorio")
            ->assertSee("El campo total amount es obligatorio cuando products no est")
            ->assertSee("El campo products es obligatorio cuando total amount no est")
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store error. @test
     */
    public function store_error_foreign_keys_does_not_exists_and_missing_data()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/simulators', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee("El campo branch office id seleccionado no existe.")
            ->assertSee("El campo products.0.id seleccionado no existe.")
            ->assertSee("El campo products.1.id seleccionado no existe.")
            ->assertSee("El campo products.0.amount es obligatorio.")
            ->assertSee("El campo products.1.amount es obligatorio.")
            ->assertSee("El campo products.0.pieces es obligatorio.")
            ->assertSee("El campo products.1.pieces es obligatorio.")
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store error. @test
     * @depends store_error_foreign_keys_does_not_exists_and_missing_data
     */
    public function store_error_product_and_branch_office_different_brand()
    {
        self::$data['branch_office_id'] = 1; //va con la region 1 => marca 1 => comapñia 1
        self::$data['products'] = [
            ['id' => 3, 'pieces' => 10, 'amount' => 0],
            ['id' => 4, 'pieces' => 0, 'amount' => 100],
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/simulators', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee("no tiene la misma marca de la sucursal")
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store error. @test
     * @depends store_error_product_and_branch_office_different_brand
     */
    public function store_error_both_fields_equal_zero()
    {
        self::$data['branch_office_id'] = 3;
        self::$data['products'] = [
            ['id' => 3, 'pieces' => 10, 'amount' => 0],
            ['id' => 4, 'pieces' => 0, 'amount' => 0],
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/simulators', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee("no debe ser enviado con las piezas y el monto en 0")
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store normal. @test
     * @depends store_error_both_fields_equal_zero
     */
    public function store_ok()
    {
        self::$data['branch_office_id'] = 1;
        self::$data['products'] = [
            ['id' => 1, 'pieces' => 10, 'amount' => 0],
            ['id' => 2, 'pieces' => 0, 'amount' => 1000],
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/simulators', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful store!')
            ->assertStatus(Response::HTTP_CREATED);
        self::$id = $response->getOriginalContent()['data']['id']; //retornara el primero
    }

    /**
     * store normal. @test
     * @depends store_ok
     */
    public function store_error_branch_office_already_exists()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/simulators', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('El valor del campo branch office id ya est')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store error. @test
     * @depends store_ok
     */
    public function store_forbidden_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/simulators', self::$data, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertStatus(Response::HTTP_FORBIDDEN);
    }

    /**
     * Show normal. @test
     * @depends store_ok
     */
    public function show_ok()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/simulators/' . self::$id, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful get!')
            ->assertSee('BLANCO O NO BLANCO')     //DATOS DEL SEED
            ->assertSee('FRIJOL')   //DATOS DEL SEED
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Show error. @test
     * @depends show_ok
     */
    public function show_forbidden_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/simulators/' . self::$id, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertStatus(Response::HTTP_FORBIDDEN);
    }

    /**
     * Update normal. @test
     * @adepends show_ok
     */
    public function update_ok_total_amount()
    {
        $updated_data = [
            'total_amount' => 600000,
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->put('/api/simulators/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertSee('null')
            ->assertSee(600000)
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Update normal. @test
     * @adepends update_ok_total_amount
     */
    public function update_ok_products()
    {
        $updated_data['products'] = [
            ['id' => 1, 'pieces' => 10, 'amount' => 0],
            ['id' => 2, 'pieces' => 0, 'amount' => 1000],
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->put('/api/simulators/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertDontSee('null')
            ->assertDontSee(600000)
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Update error. @test
     * @depends update_ok_products
     */
    public function update_forbidden_for_employee()
    {
        $updated_data = [
            'total_amount' => 100200,
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->put('/api/simulators/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertStatus(Response::HTTP_FORBIDDEN);
    }

    /**
     * Datatables ok. @test
     * @depends update_ok_products
     */
    public function index_datatables_ok_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/simulators', ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful get!')
            ->assertSee('branch_office_id')
            ->assertSee('products')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables normal. @test
     * @depends update_ok_products
     */
    public function index_datatables_ok()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/simulators', ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful get!')
            ->assertSee('branch_office_id')
            ->assertSee('products')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * delete normal. @test
     * @depends index_datatables_ok
     */
    public function delete_ok()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->delete('/api/simulators/' . self::$id, [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful delete!')
            ->assertStatus(Response::HTTP_OK);
        Simulator::onlyTrashed()->where('id', self::$id)->forceDelete();
    }
}
