<?php

namespace Tests\Feature;

use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ApiAnnouncementControllerTest extends TestCase
{
    protected static $id = 1;
    protected static $folio = 1;
    protected static $data = [
        'title' => 'title_test',
        'description' => 'description_test',
        'multimedia' => 'multimedia_test',
        'receiver_user_id' => [11000],
        'validity_since' => '2023-01-01',
        'validity_until' => '2023-12-31',
        'all_users' => 0,
    ];

    /**
     * store error. @test
     */
    public function store_error_data_empty()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/announcements', [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('El campo title es obligatorio.')
            ->assertSee('El campo description es obligatorio.')
            ->assertSee('El campo validity since es obligatorio.')
            ->assertSee('El campo validity until es obligatorio.')
            ->assertSee('El campo all users es obligatorio.')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store error. @test
     */
    public function store_error_foreign_key_does_not_exists()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/announcements', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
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
        self::$data['multimedia'] = UploadedFile::fake()->create('multimedia.jpg');
        self::$data['receiver_user_id'] = [3, 4, 5];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/announcements', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful store!')
            ->assertSee('title_test')
            ->assertSee('description_test')
            ->assertSee('multimedia')
            ->assertSee('2023-01-01')
            ->assertSee('2023-12-31')
            ->assertSee(3)
            ->assertSee('false')
            ->assertStatus(Response::HTTP_CREATED);
        // dd($response->getOriginalContent());
        self::$id = $response->getOriginalContent()['data'][0]['id']; //retornara el primero
        self::$folio = $response->getOriginalContent()['data'][0]['folio']; //retornara el folio del conjunto de comunicados
    }

    /**
     * store error. @test
     * @depends store_ok
     */
    public function store_forbidden_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/announcements', self::$data, ['Authorization' => env('TOKEN_EMP')]);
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
        $response = $this->get('/api/announcements/' . self::$id, ['Authorization' => env('TOKEN_ADMIN')]);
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
    public function show_forbidden_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/announcements/' . self::$id, ['Authorization' => env('TOKEN_EMP')]);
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
        //borramos el archivo 
        $updated_data = [
            // 'title' => 'title_test_updated',
            'multimedia' => '',
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/announcements/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertSee('null') //multimedia')    //campo nuevo
            ->assertSee('description_test')     //campo anterior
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
            'description' => 'description_updated',
            'multimedia' => UploadedFile::fake()->create('multimedia.jpg'),
            'receiver_user_id' => 4,
            'validity_since' => '2023-01-02',
            'validity_until' => '2023-12-30',
            'all_users' => 1,
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/announcements/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertSee('title_test_again')
            ->assertSee('description_updated')
            ->assertSee('multimedia')
            ->assertSee('4')
            ->assertSee('true')
            ->assertSee('2023-01-02')
            ->assertSee('2023-12-30')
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
        $response = $this->post('/api/announcements/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_EMP')]);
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
        $response = $this->get('/api/announcements', ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful get!')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables normal. @test
     * @depends update_ok
     */
    public function index_datatables_ok()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/announcements', ['Authorization' => env('TOKEN_ADMIN')]);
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
        $response = $this->delete('/api/announcements/' . self::$id, [], ['Authorization' => env('TOKEN_EMP')]);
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
        $response = $this->delete('/api/announcements/' . self::$id, [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful delete!')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Show error. @test
     * @depends delete_ok
     */
    public function show_error_folio_does_not_exists()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/announcements-by-folio/testing', ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertStatus(Response::HTTP_NOT_FOUND);
    }

    /**
     * Show normal. @test
     * @depends delete_ok
     */
    public function show_ok_by_folio()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/announcements-by-folio/' . self::$folio, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful get!')
            ->assertSee('title_test')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Update error. @test
     * @adepends show_ok_by_folio
     */
    public function update_error_folio_does_not_exists()
    {
        $updated_data = [
            'title' => 'title_test_again',
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/announcements-by-folio/testing', $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertStatus(Response::HTTP_NOT_FOUND);
    }

    /**
     * Update normal. @test
     * @adepends show_ok_by_folio
     */
    public function update_ok_by_folio()
    {
        $updated_data = [
            'title' => 'title_test_again',
            'description' => 'description_updated',
            'multimedia' => UploadedFile::fake()->create('multimedia.jpg'),
            'receiver_user_id' => 4, //verificar q no se haga el cambio, q sea ignorado
            'validity_since' => '2023-01-03',
            'validity_until' => '2023-12-29',
            'all_users' => 0,
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/announcements-by-folio/' . self::$folio, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertSee('title_test_again')
            ->assertSee('description_updated')
            ->assertSee('multimedia')
            ->assertSee('2023-01-03')
            ->assertSee('2023-12-29')
            ->assertSee(false)
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Update normal. @test
     * @adepends show_ok_by_folio
     */
    public function update_ok_by_folio_multimedia_empty()
    {
        $updated_data = [
            'multimedia' => '',
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/announcements-by-folio/' . self::$folio, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertSee('title_test_again')
            ->assertSee('description_updated')
            ->assertSee('null') //'multimedia')
            ->assertSee('2023-01-03')
            ->assertSee('2023-12-29')
            ->assertSee(false)
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * delete normal. @test
     * @depends update_ok_by_folio
     */
    public function delete_error_folio_does_not_exists()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->delete('/api/announcements-by-folio/testing', [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertStatus(Response::HTTP_NOT_FOUND);
    }

    /**
     * delete normal. @test
     * @depends update_ok_by_folio
     */
    public function delete_ok_by_folio()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->delete('/api/announcements-by-folio/' . self::$folio, [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful delete!')
            ->assertStatus(Response::HTTP_OK);
    }
}
