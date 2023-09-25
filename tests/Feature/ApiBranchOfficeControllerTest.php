<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ApiBranchOfficeControllerTest extends TestCase
{
    const TABLES_NAME = 'branch_offices';
    protected static $id = 1;
    protected static $data = [
        'name' => 'name_test',
        'number' => 1112,
        'region_id' => 99,
        'latitude' => '22.152652189504334',
        'longitude' => '-100.96455985192414',
        'full_address' => 'full_address_test'
    ];

    /**
     * store error. @test
     */
    public function store_error_data_empty()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/branch-offices', [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee("El campo name es obligatorio.")
            ->assertSee("El campo number es obligatorio.")
            ->assertSee("El campo region id es obligatorio.")
            ->assertSee("El campo latitude es obligatorio.")
            ->assertSee("El campo longitude es obligatorio.")
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store error. @test
     * @depends store_error_data_empty
     */
    public function store_error_foreign_keys_does_not_exists()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/branch-offices', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('El campo region id seleccionado no existe.')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store normal. @test
     * @depends store_error_foreign_keys_does_not_exists
     */
    public function store_ok()
    {
        self::$data['region_id'] = 1;
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/branch-offices', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful store!')
            ->assertSee('name_test')
            ->assertSee(1112)
            ->assertSee('22.152652189504334')
            ->assertSee('-100.96455985192414')
            ->assertSee('full_address_test')
            ->assertStatus(Response::HTTP_CREATED);
    }

    /**
     * store error. @test
     */
    public function store_forbidden_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/branch-offices', self::$data, ['Authorization' => env('TOKEN_EMP')]);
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
        self::$id = DB::table(self::TABLES_NAME)->latest()->first()->id;
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/branch-offices/' . self::$id, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful get!')
            ->assertSee('name_test')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Show error. @test
     * @depends show_ok
     */
    public function show_forbidden_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/branch-offices/' . self::$id, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertStatus(Response::HTTP_FORBIDDEN);
    }

    /**
     * Update normal. @test
     * @depends show_ok
     */
    public function update_just_one_field_ok()
    {
        $updated_data = [
            'name' => 'name_test_updated',
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->put('/api/branch-offices/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertSee('name_test_updated')    //campo nuevo
            ->assertSee(1112)                   //campo anterior
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Update error. @test
     * @depends show_ok
     */
    public function update_forbidden_for_employee()
    {
        $updated_data = [
            'name' => 'name_test_updated',
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->put('/api/branch-offices/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertStatus(Response::HTTP_FORBIDDEN);
    }

    /**
     * Update normal. @test
     * @depends update_just_one_field_ok
     */
    public function update_ok()
    {
        $updated_data = [
            'name' => 'name_test_again',
            'number' => 1014,
            'region_id' => 2,
            'latitude' => '23.152652189504334',
            'longitude' => '-101.96455985192414',
            'full_address' => 'full_address_test_updated'
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->put('/api/branch-offices/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertSee('name_test_again')
            ->assertSee(1014)
            ->assertSee('23.152652189504334')
            ->assertSee('-101.96455985192414')
            ->assertSee('full_address_test_updated')
            ->assertStatus(Response::HTTP_OK);
    }


    /**
     * Datatables error. @test
     * @depends update_ok
     */
    public function index_datatables_forbidden_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/branch-offices', ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertStatus(Response::HTTP_FORBIDDEN);
    }

    /**
     * Datatables normal. @test
     * @depends update_ok
     */
    public function index_datatables_ok()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/branch-offices?page=3', ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('name_test_again')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables normal. @test
     * @depends update_ok
     */
    public function index_datatables_ok_with_filters()
    {
        //2. When => Cuando, realizamos dicha accion
        //este 2 es por el region id actualizado
        $response = $this->get('/api/branch-offices?region_id=2', ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('name_test_again')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * delete error. @test
     * @depends index_datatables_ok
     */
    public function delete_forbidden_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->delete('/api/branch-offices/' . self::$id, [], ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertStatus(Response::HTTP_FORBIDDEN);
    }

    /**
     * delete normal. @test
     * @depends index_datatables_ok
     */
    public function delete_ok()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->delete('/api/branch-offices/' . self::$id, [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful delete!')
            ->assertStatus(Response::HTTP_OK);
    }
}
