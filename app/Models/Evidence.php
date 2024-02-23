<?php

namespace App\Models;

use App\Custom\ErrorRequest;
use App\Custom\File;
use App\Custom\Queries;
use App\Custom\Time;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Evidence extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'evidences';

    protected $hidden = [
        'updated_at',
        'deleted_at',
    ];

    protected $with = ['branch_office', 'user'];

    protected $fillable = [
        'subject',
        'message'
    ];

    protected $casts = [
        'created_at' => 'datetime:Y-m-d H:i:s',
        'date' => 'datetime:Y-m-d H:i:s',
    ];

    protected const PATH = 'evidences';

    /**filtros para la busqueda de evidencia */
    static function indexModel(array $data)
    {
        if (!empty($data)) {
            $query = (new Evidence)->newQuery();
            if (array_key_exists('brand_id', $data)) {
                $query->join('branch_offices', 'branch_offices.id', '=', 'evidences.branch_office_id')
                    ->join('regions', 'regions.id', '=', 'branch_offices.region_id')
                    ->join('brands', 'brands.id', '=', 'regions.brand_id')
                    ->where('brands.id', $data['brand_id']);
            }
            if (array_key_exists('user_id', $data)) {
                $query->where('user_id', $data['user_id']);
            }
            Queries::betweenDates($query, $data, 'evidences.created_at');
            return $query->latest('evidences.created_at')->paginate(50);
        } else {
            return Evidence::latest()->paginate(50);
        }
    }

    /**
     * Store
     * Crea un nuevo registro y verifica que archivo viene en el request para almacenarlo
     */
    static function storeModel(array $data, int $id, string $title): Evidence
    {
        $evidence = new Evidence($data);
        $evidence->user_id = $id;
        //hacemos el optional por si algun caso extraño donde no tenga registrado ninguna asistencia, por lo tanto abortamos
        /**
         * v24.01.01
         * se hace un "leak" en el ambiente local, para que se puedan hacer pruebas con empleados que no tengan asistencias ni
         * sucursales asignadas, esta validación se activara cuando el ambiente sea production. 
         */
        if (config('constants.enviroment.status') == 'production') {
            $evidence->branch_office_id = optional($evidence->user->laboral_attendances())->latest()->first()->branch_office_id
                ?? ErrorRequest::genericErrors(['El empleado no tiene registrada ninguna asistencia'], $title);
        }
        if (array_key_exists('image_one', $data)) {
            $evidence->image_one = File::createFile($data['image_one'], '', "employee_$id" . '_image_one', self::PATH);
        }
        if (array_key_exists('image_two', $data)) {
            $evidence->image_two = File::createFile($data['image_two'], '', "employee_$id" . '_image_two', self::PATH);
        }
        if (array_key_exists('image_three', $data)) {
            $evidence->image_three = File::createFile($data['image_three'], '', "employee_$id" . '_image_three', self::PATH);
        }
        if (array_key_exists('audio', $data)) {
            $evidence->audio = File::createFile($data['audio'], '', "employee_$id" . '_audio', self::PATH);
        }
        if (array_key_exists('video', $data)) {
            $evidence->video = File::createFile($data['video'], '', "employee_$id" . '_video', self::PATH);
        }
        //asignamos la hora, ya sea por front o internet
        $evidence->date = Time::getTime(data_get($data, 'date'));
        $evidence->save();
        $evidence->unSetRelations();
        return $evidence;
    }

    /**
     * Update
     * Actualiza un registro y verifica si algun archivo debe ser reemplazado.
     */
    function updateModel(array $data, array &$msg): Evidence
    {
        $this->fill($data);
        if (array_key_exists('image_one', $data)) {
            $this->image_one = File::replace_file($data['image_one'], '', "employee_{$this->id}" . '_image_one', self::PATH, $this->image_one, $msg);
        }
        if (array_key_exists('image_two', $data)) {
            $this->image_two = File::replace_file($data['image_two'], '', "employee_{$this->id}" . '_image_two', self::PATH, $this->image_two, $msg);
        }
        if (array_key_exists('image_three', $data)) {
            $this->image_three = File::replace_file($data['image_three'], '', "employee_{$this->id}" . '_image_three', self::PATH, $this->image_three, $msg);
        }
        if (array_key_exists('audio', $data)) {
            $this->audio = File::replace_file($data['audio'], '', "employee_{$this->id}" . '_audio', self::PATH, $this->audio, $msg);
        }
        if (array_key_exists('video', $data)) {
            $this->video = File::replace_file($data['video'], '', "employee_{$this->id}" . '_video', self::PATH, $this->video, $msg);
        }
        $this->save();
        return $this;
    }

    /**
     * Elimina la evidencia y los archivos relacionados.
     */
    function deleteModel(array &$msg): void
    {
        $msg[] = File::deleteFile($this->image_one);
        $msg[] = File::deleteFile($this->image_two);
        $msg[] = File::deleteFile($this->image_three);
        $msg[] = File::deleteFile($this->audio);
        $msg[] = File::deleteFile($this->video);
        $msg = array_filter($msg);
        $this->delete();
    }

    /**
     * Get the user that owns the Evidence
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the branch_office that owns the Evidence
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function branch_office(): BelongsTo
    {
        return $this->belongsTo(BranchOffice::class);
    }
}
