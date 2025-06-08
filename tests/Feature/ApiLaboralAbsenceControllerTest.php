<?php

namespace Tests\Feature;

use App\Models\LaboralAbsence;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ApiLaboralAbsenceControllerTest extends TestCase
{
    protected static $id = 1;
    protected static $id2 = 1;
    protected static $id3 = 1;
    protected static $data = [
        'reason' => 'descansos'
    ];

    /**
     * store error. @test
     */
    public function store_error_data_empty()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/laboral-absences', [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('El campo reason es obligatorio.')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store error. @test
     */
    public function store_error_reason_wrong()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/laboral-absences', self::$data, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('El campo reason es inv')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store normal. @test
     * @depends store_error_reason_wrong
     */
    public function store_ok_rest()
    {
        self::$data['reason'] = 'descanso';
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/laboral-absences', self::$data, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        self::$id = $response->getOriginalContent()['data']['id'];
        $response
            ->assertSee('Successful store!')
            ->assertSee('descanso')
            ->assertStatus(Response::HTTP_CREATED);
    }

    /**
     * store normal. @test
     * @depends store_ok_rest
     */
    public function store_error_rest_already_asked()
    {
        self::$data['reason'] = 'descanso';
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/laboral-absences', self::$data, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Ya has enviado una falta de tipo: descanso el d')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store normal. @test
     * @depends store_error_rest_already_asked
     */
    public function store_error_disability_without_description()
    {
        self::$data['reason'] = 'incapacidad';
        self::$data['evidence'] = UploadedFile::fake()->create('evidence.pdf');
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/laboral-absences', self::$data, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('El campo description es obligatorio cuando el campo reason es incapacidad.')
            ->assertStatus(Response::HTTP_OK);
    }


    /**
     * store normal. @test
     * @depends store_error_disability_without_description
     */
    public function store_ok_disability()
    {
        self::$data['reason'] = 'incapacidad';
        self::$data['description'] = 'description_test';
        self::$data['evidence'] = UploadedFile::fake()->create('evidence.pdf');
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/laboral-absences', self::$data, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        self::$id2 = $response->getOriginalContent()['data']['id'];
        $response
            ->assertSee('Successful store!')
            ->assertSee('incapacidad')
            ->assertStatus(Response::HTTP_CREATED);
    }

    /**
     * store normal. @test
     * @depends store_ok_disability
     */
    public function store_error_disability_already_asked()
    {
        self::$data['reason'] = 'incapacidad';
        self::$data['evidence'] = UploadedFile::fake()->create('evidence.pdf');
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/laboral-absences', self::$data, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Ya has enviado una falta de tipo: incapacidad el d')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store normal. @test
     * @depends store_error_disability_already_asked
     */
    public function store_error_vacations_without_dates()
    {
        self::$data['reason'] = 'vacaciones';
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/laboral-absences', self::$data, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee("El campo start vacation date es obligatorio cuando el campo reason es vacaciones.")
            ->assertSee("El campo end vacation date es obligatorio cuando el campo reason es vacaciones.")
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store normal. @test
     * @depends store_error_vacations_without_dates
     */
    public function store_error_vacations_asking_more_than_earned()
    {
        self::$data['start_vacation_date'] = now()->addDay()->format('Y-m-d');
        self::$data['end_vacation_date'] = now()->addDays(13)->format('Y-m-d');
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/laboral-absences', self::$data, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Estas solicitando 13 d')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store normal. @test
     * @depends store_error_vacations_asking_more_than_earned
     */
    public function store_ok_vacations()
    {
        self::$data['end_vacation_date'] = now()->addDays(12)->format('Y-m-d');
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/laboral-absences', self::$data, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        self::$id3 = $response->getOriginalContent()['data']['id'];
        $response
            ->assertSee('Successful store!')
            ->assertSee('vacaciones')
            ->assertStatus(Response::HTTP_CREATED);
    }

    /**
     * store normal. @test
     * @depends store_ok_vacations
     */
    public function store_error_vacations_already_asked()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/laboral-absences', self::$data, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Ya has enviado una falta de tipo: vacaciones el ')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Show normal. @test
     * @depends store_error_vacations_already_asked
     */
    public function show_ok_rest()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/laboral-absences/' . self::$id, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful get!')
            ->assertSee('descanso')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Show normal. @test
     * @depends show_ok_rest
     */
    public function show_ok_disability()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/laboral-absences/' . self::$id2, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful get!')
            ->assertSee('incapacidad')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Show normal. @test
     * @depends show_ok_disability
     */
    public function show_ok_vacations()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/laboral-absences/' . self::$id3, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful get!')
            ->assertSee('vacaciones')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Show error. @test
     * @depends show_ok_vacations
     */
    public function show_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/laboral-absences/' . self::$id, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful get!')
            ->assertSee('descanso')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Update error. @test
     * @depends show_for_employee
     */
    public function update_ok_rest()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/laboral-absences/' . self::$id, [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Update normal. @test
     * @depends update_ok_rest
     */
    public function update_ok_disability()
    {
        $updated_data = [
            'evidence' => UploadedFile::fake()->create('evidence_up.pdf'),
            'description' => 'description_updated',
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/laboral-absences/' . self::$id2, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertSee('removed')
            ->assertSee('description_updated')
            ->assertSee('evidence')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Update normal. @test
     * @depends update_ok_disability
     */
    public function update_ok_vacations()
    {
        $updated_data = [
            'start_vacation_date' => now()->addMonth(1)->format('Y-m-d'),
            'end_vacation_date' => now()->addMonth(1)->addDays(6)->format('Y-m-d')
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/laboral-absences/' . self::$id3, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables error. @test
     * @depends update_ok_vacations
     */
    public function index_datatables_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/laboral-absences', ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('descanso')
            ->assertSee('vacaciones')
            ->assertSee('incapacidad')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables normal. @test
     * @depends update_ok_vacations
     */
    public function index_datatables_ok_with_filter_brand_id()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/laboral-absences?brand_id=1', ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('operador')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables normal. @test
     * @depends update_ok_vacations
     */
    public function index_datatables_ok_with_filter_user_id()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/laboral-absences?user_id=2', ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('operador')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables normal. @test
     * @depends update_ok_vacations
     */
    public function index_datatables_ok_with_dates_filter()
    {
        $startDate = now()->subDays(15)->toDateString(); // ej. "2025-06-01"
        $endDate = now()->addDays(15)->toDateString();     // ej. "2025-06-30"
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get("/api/laboral-absences?start_date={$startDate}&end_date={$endDate}", ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('operador')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables normal. @test
     * @depends update_ok_vacations
     */
    public function index_datatables_ok_with_all_filter()
    {
        $startDate = now()->subDays(15)->toDateString(); // ej. "2025-06-01"
        $endDate = now()->addDays(15)->toDateString();     // ej. "2025-06-30"
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get("/api/laboral-absences?brand_id=1&user_id=2&start_date={$startDate}&end_date={$endDate}", ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('operador')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * delete error. @test
     * @depends index_datatables_ok_with_all_filter
     */
    public function delete_forbidden_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->delete('/api/laboral-absences/' . self::$id, [], ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertStatus(Response::HTTP_FORBIDDEN);
    }

    /**
     * delete normal. @test
     * @depends delete_forbidden_for_employee
     */
    public function delete_ok()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->delete('/api/laboral-absences/' . self::$id, [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful delete!')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * delete normal. @test
     * @depends delete_forbidden_for_employee
     */
    public function delete_ok_2()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->delete('/api/laboral-absences/' . self::$id2, [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful delete!')
            ->assertSee('removed')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * delete normal. @test
     * @depends delete_forbidden_for_employee
     */
    public function delete_ok_3()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->delete('/api/laboral-absences/' . self::$id3, [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful delete!')
            ->assertStatus(Response::HTTP_OK);
        //eliminamos permanentemente
        LaboralAbsence::withTrashed()
            ->whereIn('id', [self::$id, self::$id2, self::$id3]) // IDs que ya están soft-deleted
            ->forceDelete();
    }
}
