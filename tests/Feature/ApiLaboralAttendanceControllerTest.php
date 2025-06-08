<?php

namespace Tests\Feature;

use App\Models\BranchOffice;
use App\Models\LaboralAttendance;
use Illuminate\Http\Response;
use Tests\TestCase;

class ApiLaboralAttendanceControllerTest extends TestCase
{
    protected static $id = 1;
    protected static $data = [
        'latitude' => '-20.671827',
        'longitude' => '129.488593',
    ];
    protected static $branch_office = null;

    /**
     * store error. @test
     */
    public function store_error_data_empty()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/laboral-attendances', [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('El campo latitude es obligatorio.')
            ->assertSee('El campo longitude es obligatorio.')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store error. @test
     */
    public function store_error_out_of_range_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/laboral-attendances', self::$data, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('No se puede registrar la petici')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store error. @test
     */
    public function store_error_out_of_range_supervisor()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/laboral-attendances', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('No se puede registrar la petici')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store normal. @test
     * @depends store_error_out_of_range_employee
     */
    public function store_ok_employee()
    {
        self::$branch_office = BranchOffice::find(1);
        self::$data = [
            'latitude' => self::$branch_office->latitude,
            'longitude' => self::$branch_office->longitude,
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/laboral-attendances', self::$data, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        self::$id = $response->getOriginalContent()['data']['id'];
        $response
            ->assertSee('Successful store!')
            ->assertSee('Asistencia')
            ->assertStatus(Response::HTTP_CREATED);
    }

    /**
     * store normal. @test
     * @depends store_error_out_of_range_employee
     * 
     **** se elimino ya que no permitía reportar asistencia al dia siguiente porque habia dejado una o varias sesiones abiertas
     * esto era un requisito del cliente, pero en futuras entregas solicito quitarlo
     * esto a su vez, anula una de las pruebas automatizadas (store_error_duplicate_attendance_employee)
     */
    // public function store_error_duplicate_attendance_employee()
    // {
    //     //2. When => Cuando, realizamos dicha accion
    //     $response = $this->post('/api/laboral-attendances', self::$data, ['Authorization' => env('TOKEN_EMP')]);
    //     //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
    //     $response
    //         ->assertSee('Ya tienes una sesi')
    //         ->assertStatus(Response::HTTP_OK);
    // }

    /**
     * Show normal. @test
     * @depends store_ok_employee
     */
    public function show_ok()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/laboral-attendances/' . self::$id, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful get!')
            ->assertSee('Asistencia')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Show error. @test
     * @depends show_ok
     */
    public function show_forbidden_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/laboral-attendances/' . self::$id, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertStatus(Response::HTTP_FORBIDDEN);
    }

    /**
     * Update error. @test
     * @depends show_ok
     */
    public function update_error_out_of_range()
    {
        $updated_data = [
            'latitude' => '-20.671828',
            'longitude' => '129.488593',
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->put('/api/laboral-attendances/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('No se puede registrar la petici')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Update normal. @test
     * @depends update_error_out_of_range
     */
    public function update_ok()
    {
        $updated_data = [
            'latitude' => self::$branch_office->latitude,
            'longitude' => self::$branch_office->longitude,
            'sold_pieces' => 14,
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->put('/api/laboral-attendances/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertSee('Asistencia')
            ->assertSee(14)
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables error. @test
     * @depends update_ok
     */
    public function index_datatables_forbidden_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/laboral-attendances', ['Authorization' => env('TOKEN_EMP')]);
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
        $startDate = now()->startOfMonth()->toDateString(); // ej. "2025-06-01"
        $endDate = now()->endOfMonth()->toDateString();     // ej. "2025-06-30"

        //2. When => Cuando, realizamos dicha accion
        $response = $this->get(
            "/api/laboral-attendances?user_id=2&start_date={$startDate}&end_date={$endDate}",
            ['Authorization' => env('TOKEN_ADMIN')]
        );

        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('operador')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * delete error. @test
     * @depends index_datatables_ok
     */
    public function delete_forbidden_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->delete('/api/laboral-attendances/' . self::$id, [], ['Authorization' => env('TOKEN_EMP')]);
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
        $response = $this->delete('/api/laboral-attendances/' . self::$id, [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful delete!')
            ->assertStatus(Response::HTTP_OK);
        LaboralAttendance::onlyTrashed()->where('id', self::$id)->forceDelete();
    }

    /**
     * store normal. @test
     * @depends delete_ok
     */
    public function store_ok_supervisor()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/laboral-attendances', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        self::$id = $response->getOriginalContent()['data']['id'];
        $response
            ->assertSee('Successful store!')
            ->assertSee('Asistencia')
            ->assertStatus(Response::HTTP_CREATED);
    }

    /**
     * Update error. @test
     * @depends store_ok_supervisor
     */
    public function update_error_out_of_range_supervisor()
    {
        $updated_data = [
            'latitude' => '-20.671828',
            'longitude' => '129.488593',
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->put('/api/laboral-attendances/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('No se puede registrar la petici')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Update normal. @test
     * @depends update_error_out_of_range_supervisor
     */
    public function update_ok_supervisor()
    {
        $updated_data = [
            'latitude' => self::$branch_office->latitude,
            'longitude' => self::$branch_office->longitude,
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->put('/api/laboral-attendances/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertSee('Asistencia')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * delete normal. @test
     * @depends update_ok_supervisor
     */
    public function delete_ok_supervisor()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->delete('/api/laboral-attendances/' . self::$id, [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful delete!')
            ->assertStatus(Response::HTTP_OK);
        LaboralAttendance::onlyTrashed()->where('id', self::$id)->forceDelete();
    }

    /**
     * store normal. @test
     * @depends delete_ok_supervisor
     */
    public function store_ok_supervisor_with_date()
    {
        self::$data['start_work_day'] = '2024-02-21 14:22:23';
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/laboral-attendances', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        self::$id = $response->getOriginalContent()['data']['id'];
        $response
            ->assertSee('Successful store!')
            ->assertSee('Asistencia')
            ->assertSee('2024-02-21 14:22:23')
            ->assertStatus(Response::HTTP_CREATED);
    }

    /**
     * Update normal. @test
     * @depends update_error_out_of_range_supervisor
     */
    public function update_ok_supervisor_with_date()
    {
        $updated_data = [
            'latitude' => self::$branch_office->latitude,
            'longitude' => self::$branch_office->longitude,
            'end_work_day' => '2024-02-21 16:09:02',
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->put('/api/laboral-attendances/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertSee('Asistencia')
            ->assertSee('2024-02-21 16:09:02')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * delete normal. @test
     * @depends update_ok_supervisor
     */
    public function delete_ok_supervisor_with_date()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->delete('/api/laboral-attendances/' . self::$id, [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful delete!')
            ->assertStatus(Response::HTTP_OK);
        LaboralAttendance::onlyTrashed()->where('id', self::$id)->forceDelete();
    }
}
