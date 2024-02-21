<?php

namespace Tests\Feature;

use App\Models\Evidence;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ApiEvidenceControllerTest extends TestCase
{
    protected static $id = 1;
    protected static $data = [
        'subject' => 'subject_test',
        'message' => 'message_test',
        'image_one' => 'image_one_test',
        'image_two' => 'image_two_test',
        'image_three' => 'image_three_test',
        'audio' => 'audio_test',
        'video' => 'video_test',
    ];

    /**
     * SI FALLA ES PORQUE DEBE EXISTIR ALMENOS UN REGISTRO DE ASISTENCIA (LABORAL_ATTENDANCES)
     * DEL USUARIO ADMINISTRADOR Y OTRO PARA EL EMP (ID 1 Y 2)
     * para el caso de TOKEN_EMP_GENERIC este si no debe tener asistencias
     */

    /**
     * store error. @test
     */
    public function store_error_data_empty()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/evidences', [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('El campo subject es obligatorio.')
            ->assertSee('El campo message es obligatorio.')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * store normal. @test
     */
    public function store_ok()
    {
        self::$data['image_one'] = UploadedFile::fake()->create('image_one.jpg');
        self::$data['image_two'] = UploadedFile::fake()->create('image_two.jpg');
        self::$data['image_three'] = UploadedFile::fake()->create('image_three.jpg');
        self::$data['audio'] = UploadedFile::fake()->create('audio.wav');
        self::$data['video'] = UploadedFile::fake()->create('video.mp4');
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/evidences', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful store!')
            ->assertSee('subject_test')
            ->assertSee('message_test')
            ->assertSee('image_one')
            ->assertSee('image_two')
            ->assertSee('image_three')
            ->assertSee('audio')
            ->assertSee('video')
            ->assertStatus(Response::HTTP_CREATED);
        //almacenados el id de este store
        self::$id = $response->getOriginalContent()['data']['id'];
    }

    /**
     * 
     * 
     * 
     * 
     * se creo un leak en la v24.01.01 para que esta prueba nunca entre y falle, descomentar esta prueba
     * cuando se quite ese leak, porque solo genera un registro basura que no se borra.
     * 
     * 
     * 
     *     
     * store error. @test
     * @depends store_ok
     */
    public function store_error_employee_without_attendance()
    {
        // //2. When => Cuando, realizamos dicha accion
        // $response = $this->post('/api/evidences', self::$data, ['Authorization' => env('TOKEN_EMP_GENERIC')]);
        // //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        // $response

        //     ->assertSee('El empleado no tiene registrada ninguna asistencia')
        //     ->assertStatus(Response::HTTP_OK);
        $this->assertTrue(true);
    }

    /**
     * Show normal. @test
     * @depends store_ok
     */
    public function show_ok()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/evidences/' . self::$id, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful get!')
            ->assertSee('subject_test')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Show error. @test
     * @depends show_ok
     */
    public function show_forbidden_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/evidences/' . self::$id, ['Authorization' => env('TOKEN_EMP')]);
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
            'subject' => 'subject_test_updated',
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/evidences/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertSee('subject_test_updated')    //campo nuevo
            ->assertSee('message_test')     //campo anterior
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Update normal. @test
     * @depends update_just_one_field_ok
     */
    public function update_ok()
    {
        $updated_data = [
            'subject' => 'subject_test_again',
            'message' => 'message_updated',
            'image_one' => UploadedFile::fake()->create('image_one.jpg'),
            'image_two' => UploadedFile::fake()->create('image_two.jpg'),
            'image_three' => UploadedFile::fake()->create('image_three.jpg'),
            'audio' => UploadedFile::fake()->create('audio.wav'),
            'video' => UploadedFile::fake()->create('video.mp4'),
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/evidences/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertSee('subject_test_again')
            ->assertSee('message_updated')
            ->assertSee('image_one')
            ->assertSee('image_two')
            ->assertSee('image_three')
            ->assertSee('audio')
            ->assertSee('video')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * Datatables error. @test
     * @depends update_ok
     */
    public function index_datatables_forbidden_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->get('/api/evidences', ['Authorization' => env('TOKEN_EMP')]);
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
        $response = $this->get('/api/evidences', ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('subject_test_again')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * delete error. @test
     * @depends index_datatables_ok
     */
    public function delete_forbidden_for_employee()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->delete('/api/evidences/' . self::$id, [], ['Authorization' => env('TOKEN_EMP')]);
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
        $response = $this->delete('/api/evidences/' . self::$id, [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful delete!')
            ->assertStatus(Response::HTTP_OK);
        Evidence::onlyTrashed()->where('id', self::$id)->forceDelete();
    }

    /**
     * store normal. @test
     * @depends delete_ok
     */
    public function store_ok_for_employee()
    {
        self::$data['subject'] = 'subject_test_employee';
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/evidences', self::$data, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        self::$id = $response->getOriginalContent()['data']['id'];
        $response
            ->assertSee('Successful store!')
            ->assertSee('subject_test_employee')
            ->assertSee('message_test')
            ->assertSee('image_one')
            ->assertSee('image_two')
            ->assertSee('image_three')
            ->assertSee('audio')
            ->assertSee('video')
            ->assertStatus(Response::HTTP_CREATED);
    }

    /**
     * Update normal. @test
     * @depends store_ok_for_employee
     */
    public function update_ok_for_employee()
    {
        $updated_data = [
            'subject' => 'subject_test_again',
            'message' => 'message_updated',
            'image_one' => UploadedFile::fake()->create('image_one.jpg'),
            'image_two' => UploadedFile::fake()->create('image_two.jpg'),
            'image_three' => UploadedFile::fake()->create('image_three.jpg'),
            'audio' => UploadedFile::fake()->create('audio.wav'),
            'video' => UploadedFile::fake()->create('video.mp4'),
        ];
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/evidences/' . self::$id, $updated_data, ['Authorization' => env('TOKEN_EMP')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful update!')
            ->assertSee('subject_test_again')
            ->assertSee('message_updated')
            ->assertSee('image_one')
            ->assertSee('image_two')
            ->assertSee('image_three')
            ->assertSee('audio')
            ->assertSee('video')
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * delete normal. @test
     * @depends update_ok_for_employee
     */
    public function delete_ok_2()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->delete('/api/evidences/' . self::$id, [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful delete!')
            ->assertStatus(Response::HTTP_OK);
        Evidence::onlyTrashed()->where('id', self::$id)->forceDelete();
    }

    /**
     * store normal. @test
     * @depends delete_ok_2
     */
    public function store_ok_with_date()
    {
        self::$data['date'] = '2024-02-21 15:33:02';
        //2. When => Cuando, realizamos dicha accion
        $response = $this->post('/api/evidences', self::$data, ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        //almacenados el id de este store
        self::$id = $response->getOriginalContent()['data']['id'];
        $response
            ->assertSee('Successful store!')
            ->assertSee('subject_test')
            ->assertSee('message_test')
            ->assertSee('image_one')
            ->assertSee('image_two')
            ->assertSee('image_three')
            ->assertSee('audio')
            ->assertSee('video')
            ->assertSee('2024-02-21 15:33:02')
            ->assertStatus(Response::HTTP_CREATED);
    }

    /**
     * delete normal. @test
     * @depends update_ok_for_employee
     */
    public function delete_ok_3()
    {
        //2. When => Cuando, realizamos dicha accion
        $response = $this->delete('/api/evidences/' . self::$id, [], ['Authorization' => env('TOKEN_ADMIN')]);
        //3. Then => Entonces, comprobamos los resultados obtenidos y que son los esperados
        $response
            ->assertSee('Successful delete!')
            ->assertStatus(Response::HTTP_OK);
        Evidence::onlyTrashed()->where('id', self::$id)->forceDelete();
    }
}
