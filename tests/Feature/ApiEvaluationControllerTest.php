<?php

namespace Tests\Feature;

use App\Models\Evaluation;
use App\Models\EvaluationQuestion;
use Illuminate\Http\Response;
use Tests\TestCase;

class ApiEvaluationControllerTest extends TestCase
{
    protected static $id = 1;
    protected static $questions_ids = 1;
    protected static $data = [
        'title' => 'title_test',
        'application_date' => '2023-10-18',
        'elaborated' => 'elaborated_test',
        'receiver_user_id' => [11000]
    ];

    /**
     * store error. @test
     */
    public function store_error_data_empty()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/evaluations', [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee("El campo title es obligatorio.")
            ->assertSee("El campo elaborated es obligatorio.")
            ->assertSee("El campo application date es obligatorio.")
            ->assertSee("El campo receiver user id es obligatorio.")
            ->assertSee("El campo questions es obligatorio.")
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store error. @test
     */
    public function store_error_foreign_key_does_not_exists()
    {
        self::$data['questions'] = [
            [
                'question' => 'Qué es Puig 3.1',
                'answer_a' => 'Una región de España',
                'answer_b' => 'Empujar en inglés',
                'answer_c' => 'Un apellido catalán',
                'answer_d' => 'Un juego de letras',
                'correct_answer' => 'A',
                'comment' => 'Es un apellido catalán, el cual nuestra empresa lleva su nombre encargado de comercializar fragancias en México'
            ],
            [
                'question' => 'Qué es Puig 3.2',
                'answer_a' => 'Una región de España',
                'answer_b' => 'Empujar en inglés',
                'answer_c' => 'Un apellido catalán',
                'answer_d' => 'Un juego de letras',
                'correct_answer' => 'B',
                'comment' => 'Es un apellido catalán, el cual nuestra empresa lleva su nombre encargado de comercializar fragancias en México'
            ],
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/evaluations', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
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
        $response = $this->post('/api/evaluations', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful store!')
            ->assertSee('title_test')
            ->assertSee('elaborated_test')
            ->assertStatus(Response::HTTP_CREATED);
        self::$id = $response->getOriginalContent()['data']['id'];
        self::$questions_ids = data_get($response->getOriginalContent(), 'data.questions.*.id');
    }

    /**
     * store normal. @test
     * @depends store_ok
     */
    public function store_error_title_already_exists()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/evaluations', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('El valor del campo title ya est');
    }

    /**
     * store error. @test
     * @depends store_ok
     */
    public function store_forbidden_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/evaluations', self::$data, ['Authorization' => env('TOKEN_EMP')]);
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
        $response = $this->get('/api/evaluations/' . self::$id, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful get!')
            ->assertSee('title_test')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Show error. @test
     * @depends show_ok
     */
    public function show_ok_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/evaluations/' . self::$id, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful get!')
            ->assertSee('title_test')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Update normal. @test
     * @depends show_ok
     */
    public function update_just_one_field_ok()
    {
        $updated_data = [
            'title' => 'title_test_updated',
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->put('/api/evaluations/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertSee('title_test_updated')       //campo nuevo
            ->assertSee('elaborated_test')                      //campo anterior
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Update normal. @test
     * @adepends update_just_one_field_ok
     */
    public function update_ok()
    {
        $updated_data = [
            'title' => 'title_test_again',
            'elaborated' => 'elaborated_test_updated',
            'application_date' => '2023-10-14',
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->put('/api/evaluations/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertSee('title_test_again')
            ->assertSee('elaborated_test_updated')
            ->assertSee('2023-10-14')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Update error. @test
     * @depends update_ok
     */
    public function update_forbidden_for_employee()
    {
        $updated_data = [
            'title' => 'title_test_again',
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->put('/api/evaluations/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_EMP')]);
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
        $response = $this->get('/api/evaluations', ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful get!')
            ->assertSee('title_test_again') //verificamos que puede ver la encuesta q se le envio
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables normal. @test
     * @depends update_ok
     */
    public function index_datatables_ok()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/evaluations', ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('title_test_again')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables normal. @test
     * @depends update_ok
     */
    public function index_datatables_with_filter_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/evaluations?user_id=2', ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('title_test_again')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables normal. @test
     * @depends update_ok
     */
    public function index_datatables_with_filter_brand()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/evaluations?brand_id=1', ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('title_test_again')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables normal. @test
     * @depends update_ok
     */
    public function index_datatables_with_filter_date()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/evaluations?start_date=2023-01-01&end_date=2023-12-31', ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('title_test_again')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables normal. @test
     * @depends update_ok
     */
    public function index_datatables_with_missing_filter()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/evaluations?missings=1', ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('title_test_again')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables normal. @test
     * @depends update_ok
     */
    public function index_datatables_with_all_filters()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/evaluations?brand_id=1&user_id=2&start_date=2023-10-01&end_date=2023-10-31', ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('title_test_again')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * delete error. @test
     * @depends index_datatables_ok
     */
    public function delete_forbidden_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->delete('/api/evaluations/' . self::$id, [], ['Authorization' => env('TOKEN_EMP')]);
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
        $response = $this->delete('/api/evaluations/' . self::$id, [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful delete!')
            ->assertStatus(Response::HTTP_OK);
        Evaluation::onlyTrashed()->where('id', self::$id)->forceDelete();
        EvaluationQuestion::onlyTrashed()->where('id', self::$questions_ids)->forceDelete();
    }
}
