<?php

namespace Tests\Feature;

use App\Models\EvaluationAnswer;
use Illuminate\Http\Response;
use Tests\TestCase;

class ApiEvaluationAnswerControllerTest extends TestCase
{
    protected static $id = 1;
    protected static $id2 = 1;
    protected static $data = [
        'evaluation_id' => 999,
        'answer' => ['A'],
    ];
    protected static $answer = [];

    /**
     * Datatables ok. @test
     */
    public function index_datatables_ok_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/evaluations', ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful get!')
            ->assertSee('NO BORRAR USEFUL FOR TEST') //verificamos que puede ver la encuesta q se le envio
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store error. @test
     * @depends index_datatables_ok_for_employee
     */
    public function store_error_data_empty()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/evaluation-answers', [], ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee("El campo evaluation id es obligatorio.")
            ->assertSee("El campo answer es obligatorio.")
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store error. @test
     * @depends store_error_data_empty
     */
    public function store_error_foreign_key_does_not_exists()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/evaluation-answers', self::$data, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee("El campo evaluation id seleccionado no existe.")
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store error. @test
     * @depends store_error_foreign_key_does_not_exists
     */
    public function store_error_not_enough_answers()
    {
        self::$data['evaluation_id'] = 25;
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/evaluation-answers', self::$data, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee("No enviaste todas las respuestas de la evaluaci")
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store error. @test
     * @depends store_error_not_enough_answers
     */
    public function store_error_type_wrong_field()
    {
        self::$data['answer'] = ['e', 'f'];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/evaluation-answers', self::$data, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee("El campo answer.0 es inv")
            ->assertSee("El campo answer.1 es inv")
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store normal. @test
     * @depends store_error_type_wrong_field
     */
    public function store_ok()
    {
        self::$data['answer'] = ['A', 'b'];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/evaluation-answers', self::$data, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful store!')
            ->assertSee('a')
            ->assertSee('b')
            ->assertSee(2)
            ->assertStatus(Response::HTTP_CREATED);
        // dd($response->getOriginalContent());
        self::$id = $response->getOriginalContent()['data'][0]['id']; //retornara el primero
        self::$id2 = $response->getOriginalContent()['data'][1]['id']; //retornara el segundo
    }

    /**
     * store normal. @test
     * @depends store_ok
     */
    public function store_error_already_answered()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/evaluation-answers', self::$data, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Ya has contestado la evaluaci')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables ok. @test
     * @depends store_ok
     */
    public function index_datatables_ok_for_employee_evalution_answered()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/evaluations', ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful get!')
            ->assertDontSee('NO BORRAR USEFUL FOR TEST') //verificamos que puede ver la encuesta q se le envio
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables normal. @test
     * @depends store_ok
     */
    public function index_datatables_with_missing_filter()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/evaluations?missings=0', ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('NO BORRAR USEFUL FOR TEST') //verificamos que puede ver la encuesta q se le envio
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * clean_questions_for_future_tests @test
     * @depends index_datatables_ok_for_employee_evalution_answered
     */
    public function clean_questions_for_future_tests()
    {
        EvaluationAnswer::whereIn('id', [self::$id, self::$id2])->forceDelete();
        $this->assertTrue(true);
    }
}
