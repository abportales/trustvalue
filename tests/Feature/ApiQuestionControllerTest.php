<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\Response;
use Tests\TestCase;

class ApiQuestionControllerTest extends TestCase
{
    protected static $id = 1;
    protected static $data = [
        'name' => 'name_test',
        'survey_id' => 999,
        'is_boolean' => 2
    ];

    /**
     * store error. @test
     */
    public function store_error_data_empty()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/questions', [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('El campo name es obligatorio.')
            ->assertSee('El campo survey id es obligatorio.')
            ->assertSee('El campo is boolean es obligatorio.')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store error. @test
     */
    public function store_error_foreign_key_does_not_exists()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/questions', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee("El campo survey id seleccionado no existe.")
            ->assertSee("El campo is boolean debe ser verdadero o falso.")
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store normal. @test
     */
    public function store_ok()
    {
        self::$data['survey_id'] = 1;
        self::$data['is_boolean'] = 1;
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/questions', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful store!')
            ->assertSee('name_test')
            ->assertSee(1)
            ->assertSee('true')
            ->assertStatus(Response::HTTP_CREATED);
        // dd($response->getOriginalContent());
        self::$id = $response->getOriginalContent()['data']['id']; //retornara el primero
    }

    /**
     * store error. @test
     * @depends store_ok
     */
    public function store_forbidden_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/questions', self::$data, ['Authorization' => env('TOKEN_EMP')]);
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
        $response = $this->get('/api/questions/' . self::$id, ['Authorization' => env('TOKEN_ADMIN')]);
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
        $response = $this->get('/api/questions/' . self::$id, ['Authorization' => env('TOKEN_EMP')]);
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
            'is_boolean' => 0,
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->put('/api/questions/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertSee('name_test')    //campo nuevo
            ->assertSee('false')                      //campo anterior
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Update normal. @test
     * @adepends update_just_one_field_ok
     */
    public function update_ok()
    {
        $updated_data = [
            'name' => 'name_test_updated',
            'is_boolean' => 1
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->put('/api/questions/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertSee('name_test_updated')
            ->assertSee('true')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Update normal. @test
     * @adepends update_just_one_field_ok
     */
    public function update_by_name_ok()
    {
        $updated_data = [
            'name' => 'name_test_again',
            'is_boolean' => 0
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->put('/api/questions-by-name/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertSee('name_test_again')
            ->assertSee('false')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Update error. @test
     * @depends update_ok
     */
    public function update_forbidden_for_employee()
    {
        $updated_data = [
            'name' => 'name_test_again',
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->put('/api/questions/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertStatus(Response::HTTP_FORBIDDEN);
    }

    /**
     * Datatables normal. @test
     * @depends update_ok
     */
    public function index_datatables_forbidden_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/questions', ['Authorization' => env('TOKEN_EMP')]);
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
        $response = $this->get('/api/questions', ['Authorization' => env('TOKEN_ADMIN')]);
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
        $response = $this->delete('/api/questions/' . self::$id, [], ['Authorization' => env('TOKEN_EMP')]);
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
        $response = $this->delete('/api/questions/' . self::$id, [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful delete!')
            ->assertStatus(Response::HTTP_OK);
    }
}
