<?php

namespace Tests\Feature;

use App\Models\EvaluationAnswer;
use App\Models\SurveyAnswer;
use Illuminate\Http\Response;
use Tests\TestCase;

class ApiSurveyAnswerControllerTest extends TestCase
{
    protected static $id = 1;
    protected static $id2 = 1;
    protected static $data = [
        'survey_id' => 999,
        'answer' => [2],
    ];
    protected static $answer = [];

    /**
     * Datatables ok. @test
     */
    public function index_datatables_ok_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/surveys', ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful get!')
            ->assertSee('NO_BORRAR') //verificamos que puede ver la encuesta q se le envio
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store error. @test
     * @depends index_datatables_ok_for_employee
     */
    public function store_error_data_empty()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/survey-answers', [], ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee("El campo survey id es obligatorio.")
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
        $response = $this->post('/api/survey-answers', self::$data, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee("El campo survey id seleccionado no existe.")
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store error. @test
     * @depends store_error_foreign_key_does_not_exists
     */
    public function store_error_not_enough_answers()
    {
        self::$data['survey_id'] = 1;
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/survey-answers', self::$data, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee("No enviaste todas las respuestas de la encuesta")
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store error. @test
     * @depends store_error_not_enough_answers
     */
    public function store_error_type_wrong_field()
    {
        self::$data['answer'] = [2, 0];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/survey-answers', self::$data, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee("La pregunta [0] NO BORRAR BOOLEAN espera un valor booleano (1|0)")
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store normal. @test
     * @depends store_error_type_wrong_field
     */
    public function store_ok()
    {
        self::$data['answer'] = [1, 14];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/survey-answers', self::$data, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful store!')
            ->assertSee(1)
            ->assertSee(14)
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
        $response = $this->post('/api/survey-answers', self::$data, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Ya has contestado la encuesta NO_BORRAR')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables ok. @test
     * @depends store_ok
     */
    public function index_datatables_ok_for_employee_survey_answered()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/surveys', ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful get!')
            ->assertDontSee('NO_BORRAR') //verificamos que puede ver la encuesta q se le envio
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables normal. @test
     * @depends store_ok
     */
    public function index_datatables_with_missing_filter()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/surveys?missings=0', ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('NO_BORRAR') //verificamos que puede ver la encuesta q se le envio
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * clean_questions_for_future_tests @test
     * @depends index_datatables_ok_for_employee_survey_answered
     */
    public function clean_questions_for_future_tests()
    {
        SurveyAnswer::whereIn('id', [self::$id, self::$id2])->forceDelete();
        $this->assertTrue(true);
    }
}
