<?php

namespace Tests\Feature;

use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ApiUserControllerTest extends TestCase
{
    const TABLES_NAME = 'users';
    protected static $id = 1;
    protected static $data = [
        'name' => 'name_test',
        'surnames' => 'surnames_test',
        'username' => 'username_test',
        'password' => 'atv',
        'employee_type_id' => 9,
        'cell_phone_number' => '1245788956',
        'birthdate' => '1989-11-12',
        'start_date' => '2023-09-20',
        'segment' => 'segmento_test',
        'role' => 'empleado',
        'limited_attendance' => 1,
        'branch_office_id' => 999,
    ];

    /**
     * store error. @test
     */
    public function store_error_data_empty()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/users', [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee("El campo limited attendance es obligatorio.")
            ->assertSee("El campo employee type id es obligatorio.")
            ->assertSee("El campo name es obligatorio.")
            ->assertSee("El campo surnames es obligatorio.")
            ->assertSee("El campo username es obligatorio.")
            ->assertSee("El campo password es obligatorio.")
            ->assertSee("El campo cell phone number es obligatorio.")
            ->assertSee("El campo start date es obligatorio.")
            ->assertSee("El campo segment es obligatorio.")
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * error. @test
     * @depends store_error_data_empty
     */
    public function store_error_foreign_does_not_exists()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/users', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('El campo branch office id seleccionado no existe.')
            ->assertSee('El campo employee type id seleccionado no existe.')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * error. @test
     * @depends store_error_foreign_does_not_exists
     */
    public function store_error_foreign_does_not_exists_2()
    {
        self::$data['limited_attendance'] = 0;
        self::$data['branch_office_id'] = 1;
        self::$data['employee_type_id'] = 1;
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/users', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('El campo region id es obligatorio.')
            ->assertSee('El campo brand id es obligatorio.')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store normal. @test
     * @depends store_error_foreign_does_not_exists_2
     */
    public function store_ok()
    {
        self::$data['region_id'] = 1;
        self::$data['brand_id'] = 1;
        self::$data['profile_picture'] = UploadedFile::fake()->create('profile.jpg');
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/users', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful store!')
            ->assertSee('name_test')
            ->assertSee('surnames_test')
            ->assertSee('username_test')
            ->assertSee('1245788956')
            ->assertSee('1989-11-12')
            ->assertSee('2023-09-20')
            ->assertSee('segmento_test')
            ->assertSee('null') //de la sucursal y region
            ->assertStatus(Response::HTTP_CREATED);
    }

    /**
     * store error. @test
     * @depends store_ok
     */
    public function store_error_username_already_exists()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/users', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('El valor del campo username ya est')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store error. @test
     */
    public function store_forbidden_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/users', self::$data, ['Authorization' => env('TOKEN_EMP')]);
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
        self::$id = DB::table(self::TABLES_NAME)->latest()->first()->id;
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/users/' . self::$id, ['Authorization' => env('TOKEN_ADMIN')]);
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
        $response = $this->get('/api/users/' . self::$id, ['Authorization' => env('TOKEN_EMP')]);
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
            'profile_picture' => UploadedFile::fake()->create('profile.jpg')
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/users/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertSee('removed')    //campo nuevo
            ->assertSee('surnames_test')        //campo anterior
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Update error. @test
     * @depends show_ok
     */
    public function update_forbidden_for_employee()
    {
        $updated_data = [
            'name' => 'name_test_updated',
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/users/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_EMP')]);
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
            'surnames' => 'surnames_test_updated',
            'username' => 'username_test_updated',
            'password' => 'atv2',
            'employee_type_id' => 2,
            'cell_phone_number' => '124578895669',
            'birthdate' => '1989-10-14',
            'start_date' => '2023-09-21',
            'region_id' => 2,
            'segment' => 'segmento_test_updated',
            'limited_attendance' => 0,
            'role' => 'administrador',
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/users/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertSee('name_test_again')
            ->assertSee('surnames_test_updated')
            ->assertSee('username_test_updated')
            ->assertSee('124578895669')
            ->assertSee('1989-10-14')
            ->assertSee('2023-09-21')
            ->assertSee('segmento_test_updated')
            ->assertSee('null') //de la sucursal & numero de suc. & brand
            ->assertStatus(Response::HTTP_OK);
    }


    /**
     * Datatables error. @test
     * @depends update_ok
     */
    public function index_datatables_forbidden_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/users', ['Authorization' => env('TOKEN_EMP')]);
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
        $response = $this->get('/api/users?page=201', ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('name_test_again')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables normal. @test
     * @depends update_ok
     */
    public function index_datatables_ok_by_company()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/users?company_id=1', ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Trust_Value_Administrador')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables normal. @test
     * @depends update_ok
     */
    public function index_datatables_ok_by_brand()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/users?brand_id=1', ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Trust_Value_Administrador')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables normal. @test
     * @depends update_ok
     */
    public function index_datatables_ok_by_region()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/users?region_id=3', ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Trust_Value_Administrador')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables normal. @test
     * @depends update_ok
     */
    public function index_datatables_ok_by_branch_office()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/users?branch_office_id=2', ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Trust_Value_Administrador')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * delete error. @test
     * @depends index_datatables_ok
     */
    public function delete_forbidden_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->delete('/api/users/' . self::$id, [], ['Authorization' => env('TOKEN_EMP')]);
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
        $response = $this->delete('/api/users/' . self::$id, [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful delete!')
            ->assertStatus(Response::HTTP_OK);
    }
}
