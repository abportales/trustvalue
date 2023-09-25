<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\Response;
use Tests\TestCase;

class ApiAuthControllerTest extends TestCase
{
    protected static $token = 1;
    protected static $data = [
        'username' => 'bechtelar.audra',
        'password' => 'atv2',
        'key_phone' => '6969',
    ];

    /**
     * store error. @test
     */
    public function login_error_data_empty()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/login', []);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee("El campo username es obligatorio.")
            ->assertSee("El campo password es obligatorio.")
            ->assertSee("El campo key phone es obligatorio.")
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store error. @test
     * @depends login_error_data_empty
     */
    public function login_error_wrong_password()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/login', self::$data);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Fallo la autentificaci')
            ->assertStatus(Response::HTTP_UNAUTHORIZED);
    }

    /**
     * store error. @test
     * @depends login_error_data_empty
     */
    public function login_error_wrong_key_phone()
    {
        self::$data['password'] = 'atv';
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/login', self::$data);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('La key de tu dispositivo no coincide con la firmada el primer d')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store error. @test
     * @depends login_error_wrong_password
     */
    public function login_ok_password()
    {
        self::$data['key_phone'] = 'abc';
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/login', self::$data);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        self::$token = $response->getOriginalContent()['bearer_token'];
        $response
            ->assertSee('exitosa')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store error. @test
     * @depends login_ok_password
     */
    public function logout_error()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/logout', ['Authorization' => 'Bearer ']);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertStatus(Response::HTTP_UNAUTHORIZED);
    }

    /**
     * store error. @test
     * @depends logout_error
     */
    public function logout_ok()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/logout', ['Authorization' => 'Bearer ' . self::$token]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('correctamente')
            ->assertStatus(Response::HTTP_OK);
    }
}
