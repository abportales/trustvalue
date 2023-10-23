<?php

namespace Tests\Feature;

use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ApiProductControllerTest extends TestCase
{
    protected static $id = 1;
    protected static $data = [
        'brand_id' => 199,
        'image' => 'image_test',
        'name' => 'name_test',
        'price' => 1112.89,
        'concept' => 'concept_test',
        'ingredients' => 'ingredients_test',
        'keywords' => 'keywords_test',
        'last_message' => 'last_message_test',
        'subbrand' => 'subbrand_test',
    ];

    /**
     * store error. @test
     */
    public function store_error_data_empty()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/products', [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee("El campo brand id es obligatorio.")
            ->assertSee("El campo image es obligatorio.")
            ->assertSee("El campo name es obligatorio.")
            ->assertSee("El campo price es obligatorio.")
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store error. @test
     */
    public function store_foreign_key_does_not_exists()
    {
        self::$data['image'] = UploadedFile::fake()->create('image.jpg');
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/products', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee("El campo brand id seleccionado no existe.")
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store error. @test
     * @depends store_foreign_key_does_not_exists
     */
    public function store_forbidden_for_employee()
    {
        self::$data['brand_id'] = 1;
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/products', self::$data, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertStatus(Response::HTTP_FORBIDDEN);
    }

    /**
     * store normal. @test
     * @depends store_forbidden_for_employee
     */
    public function store_ok()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/products', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful store!')
            ->assertSee(1)
            ->assertSee('image.jpg')
            ->assertSee('name_test')
            ->assertSee(1112.89)
            ->assertSee('concept_test')
            ->assertSee('ingredients_test')
            ->assertSee('keywords_test')
            ->assertSee('last_message_test')
            ->assertSee('subbrand_test')
            ->assertStatus(Response::HTTP_CREATED);
        //almacenados el id de este store
        self::$id = $response->getOriginalContent()['data']['id'];
    }

    /**
     * Show normal. @test
     * @depends store_ok
     */
    public function show_ok()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/products/' . self::$id, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful get!')
            ->assertSee('name_test')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Show ok. @test
     * @depends show_ok
     */
    public function show_ok_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/products/' . self::$id, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful get!')
            ->assertSee('name_test')
            ->assertStatus(Response::HTTP_OK);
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
        $response = $this->post('/api/products/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertSee('name_test_updated')    //campo nuevo
            ->assertSee(1112.89)     //campo anterior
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
        $response = $this->post('/api/products/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_EMP')]);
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
            'brand_id' => 2,
            'image' => UploadedFile::fake()->create('image_updated.jpg'),
            'name' => 'name_test_again',
            'price' => 8911.12,
            'concept' => 'concept_test_updated',
            'ingredients' => 'ingredients_test_updated',
            'keywords' => 'keywords_test_updated',
            'last_message' => 'last_message_test_updated',
            'subbrand' => 'subbrand_test_updated'
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/products/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertSee(2)
            ->assertSee('image_updated.jpg')
            ->assertSee('name_test_again')
            ->assertSee(8911.12)
            ->assertSee('concept_test_updated')
            ->assertSee('ingredients_test_updated')
            ->assertSee('keywords_test_updated')
            ->assertSee('last_message_test_updated')
            ->assertSee('subbrand_test_updated')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables ok. @test
     * @depends update_ok
     * Aqui validamos que el empleado no pueda ver un producto que se cambio de marca
     */
    public function index_datatables_ok_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/products', ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertDontSee('name_test_again')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables normal. @test
     * @depends update_ok
     */
    public function index_datatables_ok()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/products', ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('name_test_again')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables normal. @test
     * @depends update_ok
     */
    public function index_datatables_ok_filter_company()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/products?company_id=2', ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful get!')
            ->assertStatus(Response::HTTP_OK);
    }

        /**
     * Datatables normal. @test
     * @depends update_ok
     */
    public function index_datatables_ok_filter_brand()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/products?brand_id=2', ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful get!')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * delete error. @test
     * @depends index_datatables_ok
     */
    public function delete_forbidden_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->delete('/api/products/' . self::$id, [], ['Authorization' => env('TOKEN_EMP')]);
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
        $response = $this->delete('/api/products/' . self::$id, [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful delete!')
            ->assertStatus(Response::HTTP_OK);
    }
}
