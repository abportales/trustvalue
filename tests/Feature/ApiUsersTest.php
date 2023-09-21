<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ApiUsersTest extends TestCase
{
    const TABLES_NAME = 'users';
    protected static $id = 1;
    protected static $data = [
        'name' => 'name_test',
        'surnames' => 'surnames_test',
        'password' => 'atv',
        'email' => 'email@test.com',
        'birthdate' => '1989-11-12',
        'company' => 'company_test',
        'segment_id' => 50,
        'branch_office_id' => 50,
        'latitude' => '-65.203477',
        'longitude' => '-53.538698',
        'role' => 'administrador',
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
            ->assertSee("El campo segment id es obligatorio.")
            ->assertSee("El campo branch office id es obligatorio.")
            ->assertSee("El campo name es obligatorio.")
            ->assertSee("El campo surnames es obligatorio.")
            ->assertSee("El campo password es obligatorio.")
            ->assertSee("El campo email es obligatorio.")
            ->assertSee("El campo company es obligatorio.")
            ->assertSee("El campo latitude es obligatorio.")
            ->assertSee("El campo longitude es obligatorio.")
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
            ->assertSee('El campo segment id seleccionado no existe.')
            ->assertSee('El campo branch office id seleccionado no existe.')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store normal. @test
     * @depends store_error_foreign_does_not_exists
     */
    public function store_ok()
    {
        self::$data['segment_id'] = 14;
        self::$data['branch_office_id'] = 12;
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/users', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful store!')
            ->assertSee('name_test')
            ->assertSee('surnames_test')
            ->assertSee('email@test.com')
            ->assertSee('1989-11-12')
            ->assertSee('company_test')
            ->assertSee(14)
            ->assertSee(12)
            ->assertSee('-65.203477')
            ->assertSee('-53.538698')
            ->assertSee('administrador')
            ->assertStatus(Response::HTTP_CREATED);
    }

    /**
     * store error. @test
     * @depends store_ok
     */
    public function store_error_email_already_exists()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/users', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('El valor del campo email ya est')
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
            'name' => 'name_test_updated',
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->put('/api/users/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertSee('name_test_updated')    //campo nuevo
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
        $response = $this->put('/api/users/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_EMP')]);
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
            'password' => 'atv',
            'email' => 'email2@test.com',
            'birthdate' => '1989-11-14',
            'company' => 'company_test_updated',
            'segment_id' => 10,
            'branch_office_id' => 11,
            'latitude' => '-65.203488',
            'longitude' => '-53.538677',
            'role' => 'operador',
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->put('/api/users/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertSee('name_test_again')
            ->assertSee('surnames_test_updated')
            ->assertSee('email2@test.com')
            ->assertSee('1989-11-14')
            ->assertSee('company_test_updated')
            ->assertSee(10)
            ->assertSee(11)
            ->assertSee('-65.203488')
            ->assertSee('-53.538677')
            ->assertSee('operador')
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
        $response = $this->get('/api/users', ['Authorization' => env('TOKEN_ADMIN')]);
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
