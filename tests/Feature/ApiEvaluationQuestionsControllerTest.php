<?php

namespace Tests\Feature;

use Illuminate\Http\Response;
use Tests\TestCase;

class ApiEvaluationQuestionsControllerTest extends TestCase
{
    protected static $id = 1;
    protected static $data = [
        'evaluation_id' => 250,
        'question' => 'question_test',
        'answer_a' => 'answer_a_test',
        'answer_b' => 'answer_b_test',
        'answer_c' => 'answer_c_test',
        'answer_d' => 'answer_d_test',
        'correct_answer' => 'A',
        'comment' => 'comment_test',
    ];

    /**
     * store error. @test
     */
    public function store_error_data_empty()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/evaluation-questions', [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee("El campo evaluation id es obligatorio.")
            ->assertSee("El campo question es obligatorio.")
            ->assertSee("El campo answer a es obligatorio.")
            ->assertSee("El campo answer b es obligatorio.")
            ->assertSee("El campo answer c es obligatorio.")
            ->assertSee("El campo answer d es obligatorio.")
            ->assertSee("El campo correct answer es obligatorio.")
            ->assertSee("El campo comment es obligatorio.")
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store error. @test
     */
    public function store_error_foreign_key_does_not_exists()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/evaluation-questions', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee("El campo evaluation id seleccionado no existe.")
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store normal. @test
     */
    public function store_ok()
    {
        self::$data['evaluation_id'] = 25;
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/evaluation-questions', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful store!')
            ->assertSee('question_test')
            ->assertSee('answer_a_test')
            ->assertSee('answer_b_test')
            ->assertSee('answer_c_test')
            ->assertSee('answer_d_test')
            ->assertSee('a')
            ->assertSee('comment_test')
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
        $response = $this->post('/api/evaluation-questions', self::$data, ['Authorization' => env('TOKEN_EMP')]);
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
        $response = $this->get('/api/evaluation-questions/' . self::$id, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful get!')
            ->assertSee('question_test')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Show error. @test
     * @depends show_ok
     */
    public function show_forbidden_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/evaluation-questions/' . self::$id, ['Authorization' => env('TOKEN_EMP')]);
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
            'evaluation_id' => 27,
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->put('/api/evaluation-questions/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertSee(27)                //campo nuevo
            ->assertSee('answer_a_test')                      //campo anterior
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Update normal. @test
     * @adepends update_just_one_field_ok
     */
    public function update_ok()
    {
        $updated_data = [
            'evaluation_id' => 25,
            'question' => 'question_test_again',
            'answer_a' => 'answer_a_test_up',
            'answer_b' => 'answer_b_test_up',
            'answer_c' => 'answer_c_test_up',
            'answer_d' => 'answer_d_test_up',
            'correct_answer' => 'B',
            'comment' => 'comment_test_up',
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->put('/api/evaluation-questions/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertSee(25)
            ->assertSee('question_test_again')
            ->assertSee('answer_a_test_up')
            ->assertSee('answer_b_test_up')
            ->assertSee('answer_c_test_up')
            ->assertSee('answer_d_test_up')
            ->assertSee('b')
            ->assertSee('comment_test_up')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Update error. @test
     * @depends update_ok
     */
    public function update_forbidden_for_employee()
    {
        $updated_data = [
            'name' => 'question_test_again',
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->put('/api/evaluation-questions/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_EMP')]);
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
        $response = $this->get('/api/evaluation-questions', ['Authorization' => env('TOKEN_EMP')]);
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
        $response = $this->get('/api/evaluation-questions', ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('question_test_again')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * delete error. @test
     * @depends index_datatables_ok
     */
    public function delete_forbidden_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->delete('/api/evaluation-questions/' . self::$id, [], ['Authorization' => env('TOKEN_EMP')]);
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
        $response = $this->delete('/api/evaluation-questions/' . self::$id, [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful delete!')
            ->assertStatus(Response::HTTP_OK);
    }
}
