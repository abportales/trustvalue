<?php

namespace Tests\Feature;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ApiBrandControllerTest extends TestCase
{
    const TABLES_NAME = 'brands';
    protected static $id = 1;
    protected static $id2 = 1;
    protected static $data = [
        'name' => 'name_test',
        'company_id' => 99,
        'description' => 'description_test',
        'color' => '#FFFFFF'
    ];

    /**
     * store error. @test
     */
    public function store_error_data_empty()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/brands', [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('El campo name es obligatorio.')
            ->assertSee('El campo company id es obligatorio.')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store error. @test
     * @depends store_error_data_empty
     */
    public function store_error_foreign_keys_does_not_exists()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/brands', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('El campo company id seleccionado no existe.')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store normal. @test
     * @depends store_error_foreign_keys_does_not_exists
     */
    public function store_ok()
    {
        self::$data['company_id'] = 1;
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/brands', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful store!')
            ->assertSee('name_test')
            ->assertSee('description_test')
            ->assertSee('#FFFFFF')
            ->assertStatus(Response::HTTP_CREATED);

        self::$id = $response->getOriginalContent()['data']['id'];
    }

    /**
     * store error. @test
     * @depends store_ok
     */
    public function store_error_name_already_exists()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/brands', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('El valor del campo name ya est')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store normal. @test
     * @depends store_error_foreign_keys_does_not_exists
     */
    public function store_ok_name_exists_but_different_company()
    {
        self::$data['company_id'] = 2;
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/brands', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful store!')
            ->assertSee('name_test')
            ->assertSee('description_test')
            ->assertSee('#FFFFFF')
            ->assertStatus(Response::HTTP_CREATED);
        self::$id2 = $response->getOriginalContent()['data']['id'];
    }

    /**
     * store error. @test
     */
    public function store_forbidden_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/brands', self::$data, ['Authorization' => env('TOKEN_EMP')]);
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
        $response = $this->get('/api/brands/' . self::$id, ['Authorization' => env('TOKEN_ADMIN')]);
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
        $response = $this->get('/api/brands/' . self::$id, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertStatus(Response::HTTP_FORBIDDEN);
    }

    /**
     * Update normal. @test
     * @depends show_ok
     */
    public function update_just_one_field_fail()
    {
        $updated_data = [
            'name' => 'description_test_updated',
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->put('/api/brands/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('El campo company id es obligatorio cuando name est')
            ->assertStatus(Response::HTTP_OK);
    }

        /**
     * Update normal. @test
     * @depends show_ok
     */
    public function update_just_one_field2_fail()
    {
        $updated_data = [
            'company_id' => 2,
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->put('/api/brands/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('El campo name es obligatorio cuando company id est')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Update normal. @test
     * @depends show_ok
     */
    public function update_just_one_field_ok()
    {
        $updated_data = [
            'description' => 'description_test_updated',
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->put('/api/brands/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertSee('description_test_updated')    //campo nuevo
            ->assertSee('#FFFFFF')     //campo anterior
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Update error. @test
     * @depends show_ok
     */
    public function update_forbidden_for_employee()
    {
        $updated_data = [
            'description' => 'description_test_updated',
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->put('/api/brands/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_EMP')]);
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
            'company_id' => 2,
            'description' => 'description_updated',
            'color' => '#000000'
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->put('/api/brands/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertSee('name_test_again')
            ->assertSee('description_updated')
            ->assertSee('#000000')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables error. @test
     * @depends update_ok
     */
    public function index_datatables_forbidden_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/brands', ['Authorization' => env('TOKEN_EMP')]);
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
        $response = $this->get('/api/brands', ['Authorization' => env('TOKEN_ADMIN')]);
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
        $response = $this->get('/api/brands?company_id=2', ['Authorization' => env('TOKEN_ADMIN')]);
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
        $response = $this->delete('/api/brands/' . self::$id, [], ['Authorization' => env('TOKEN_EMP')]);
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
        $response = $this->delete('/api/brands/' . self::$id, [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful delete!')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * delete normal. @test
     * @depends index_datatables_ok
     */
    public function delete2_ok()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->delete('/api/brands/' . self::$id2, [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful delete!')
            ->assertStatus(Response::HTTP_OK);
    }
}
