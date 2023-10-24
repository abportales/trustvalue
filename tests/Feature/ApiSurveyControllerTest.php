<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\Response;
use Tests\TestCase;

class ApiSurveyControllerTest extends TestCase
{
    protected static $id = 1;
    protected static $name = 'name';
    protected static $data = [
        'name' => 'name_test',
        'receiver_user_id' => [11000],
        'question' => [
            ['name' => 'name_question', 'is_boolean' => 0],
            ['name' => 'name_question_2', 'is_boolean' => 1],
        ],
    ];
    protected static $answer = [];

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
        self::$data['receiver_user_id'] = [2, 3, 4];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/surveys', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful store!')
            ->assertSee('name_test')
            ->assertSee('name_question')
            ->assertSee(3)
            ->assertStatus(Response::HTTP_CREATED);
        // dd($response->getOriginalContent());
        self::$id = $response->getOriginalContent()['data'][0]['id']; //retornara el primero
        self::$name = $response->getOriginalContent()['data'][0]['name']; //retornara el folio del conjunto de comunicados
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
     * @depends show_ok
     */
    public function update_just_one_field_ok()
    {
        $updated_data = [
            'receiver_user_id' => 3,
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->put('/api/surveys/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertSee('name_test')    //campo nuevo
            ->assertSee(3)                      //campo anterior
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Update normal. @test
     * @adepends update_just_one_field_ok
     */
    public function update_ok()
    {
        $updated_data = [
            'name' => 'name_test_again',
            'receiver_user_id' => 2,
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->put('/api/surveys/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertSee('name_test_again')
            ->assertSee(2)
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
     * Datatables ok. @test
     * @depends update_ok
     */
    public function answered_survey_error_not_for_you()
    {
        self::$answer = [
            'survey_id' => self::$id,
            'answer' => [1, 2],
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/answered-survey', self::$answer, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('La encuesta que tratas de responder no corresponde con el usuario logeado.')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables ok. @test
     * @depends answered_survey_error_not_for_you
     */
    public function answered_survey_error_type_wrong_field()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/answered-survey', self::$answer, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee("espera un valor booleano")
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables ok. @test
     * @depends answered_survey_error_type_wrong_field
     */
    public function answered_survey_error_not_enough_answer()
    {
        self::$answer['answer'] = [1];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/answered-survey', self::$answer, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee("Undefined array key")
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables ok. @test
     * @depends answered_survey_error_not_enough_answer
     */
    public function answered_survey_ok()
    {
        self::$answer['answer'] = [1, 0];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/answered-survey', self::$answer, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee("Successful store!")
            ->assertStatus(Response::HTTP_CREATED);
    }

    /**
     * Datatables ok. @test
     * @depends answered_survey_ok
     */
    public function index_datatables_ok_for_employee_assert_survey_aswered()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/surveys', ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful get!')
            ->assertDontSee('name_test_again') //verificamos que ya no puede ver la encuesta porque ya la contesto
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

    /**
     * delete normal. @test
     * @depends delete_ok
     */
    public function delete_error_folio_does_not_exists()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->delete('/api/surveys-by-name/testing', [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertStatus(Response::HTTP_NOT_FOUND);
    }

    /**
     * delete normal. @test
     * @depends delete_ok
     */
    public function delete_ok_by_folio()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->delete('/api/surveys-by-name/' . self::$name, [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful delete!')
            ->assertStatus(Response::HTTP_OK);
    }
}
