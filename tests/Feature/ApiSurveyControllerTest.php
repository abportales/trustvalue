<?php

namespace Tests\Feature;

use Illuminate\Http\Response;
use Tests\TestCase;

class ApiSurveyControllerTest extends TestCase
{
    protected static $id = 1;
    protected static $data = [
        'name' => 'name_test',
        'receiver_user_id' => [210],
        'question' => [
            ['name' => 'name_question', 'is_boolean' => 0],
            ['name' => 'name_question_2', 'is_boolean' => 1],
        ],
    ];

    /**
     * store error. @test
     */
    public function store_error_data_empty()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/surveys', [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('El campo name es obligatorio.')
            ->assertSee('El campo receiver user id es obligatorio.')
            ->assertSee('El campo question es obligatorio.')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store error. @test
     */
    public function store_error_foreign_key_does_not_exists()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/surveys', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee("El campo receiver_user_id.0 seleccionado no existe.")
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store normal. @test
     */
    public function store_ok()
    {
        self::$data['receiver_user_id'] = [2, 3];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/surveys', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful store!')
            ->assertSee('name_test')
            ->assertSee('name_question')
            ->assertStatus(Response::HTTP_CREATED);
        // dd($response->getOriginalContent());
        self::$id = $response->getOriginalContent()['data']['id']; //retornara el primero
    }

    /**
     * store normal. @test
     * @depends store_ok
     */
    public function store_error_name_already_exists()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/surveys', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('El valor del campo name ya est');
    }

    /**
     * store error. @test
     * @depends store_ok
     */
    public function store_forbidden_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/surveys', self::$data, ['Authorization' => env('TOKEN_EMP')]);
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
        $response = $this->get('/api/surveys/' . self::$id, ['Authorization' => env('TOKEN_ADMIN')]);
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
    public function show_ok_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/surveys/' . self::$id, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful get!')
            ->assertSee('name_test')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Update normal. @test
     * @adepends show_ok
     */
    public function update_ok()
    {
        $updated_data = [
            'name' => 'name_test_again',
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->put('/api/surveys/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertSee('name_test_again')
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
        $response = $this->put('/api/surveys/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertStatus(Response::HTTP_FORBIDDEN);
    }

    /**
     * Datatables ok. @test
     * @depends update_ok
     */
    public function index_datatables_ok_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/surveys', ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful get!')
            ->assertSee('name_test_again') //verificamos que puede ver la encuesta q se le envio
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables normal. @test
     * @depends update_ok
     */
    public function index_datatables_ok()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/surveys', ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('name_test_again')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables normal. @test
     * @depends update_ok
     */
    public function index_datatables_with_filter_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/surveys?user_id=2', ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('name_test_again')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables normal. @test
     * @depends update_ok
     */
    public function index_datatables_with_filter_brand()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/surveys?brand_id=1', ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('name_test_again')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables normal. @test
     * @depends update_ok
     */
    public function index_datatables_with_filter_date()
    {
        $startDate = now()->startOfMonth()->toDateString(); // ej. "2025-06-01"
        $endDate = now()->endOfMonth()->toDateString();     // ej. "2025-06-30"

        //2. When => Cuando, realizamos dicha accion
        $response = $this->get(
            "/api/surveys?start_date={$startDate}&end_date={$endDate}",
            ['Authorization' => env('TOKEN_ADMIN')]
        );
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('name_test_again')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables normal. @test
     * @depends update_ok
     */
    public function index_datatables_with_missing_filter()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/surveys?missings=1', ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('name_test_again')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables normal. @test
     * @depends update_ok
     */
    public function index_datatables_with_all_filters()
    {
        $startDate = now()->startOfMonth()->toDateString(); // ej. "2025-06-01"
        $endDate = now()->endOfMonth()->toDateString();     // ej. "2025-06-30"

        //2. When => Cuando, realizamos dicha accion
        $response = $this->get(
            "/api/surveys?brand_id=1&user_id=2&start_date={$startDate}&end_date={$endDate}",
            ['Authorization' => env('TOKEN_ADMIN')]
        );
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
        $response = $this->delete('/api/surveys/' . self::$id, [], ['Authorization' => env('TOKEN_EMP')]);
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
        $response = $this->delete('/api/surveys/' . self::$id, [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful delete!')
            ->assertStatus(Response::HTTP_OK);
    }
}
