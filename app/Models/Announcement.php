<?php

namespace App\Models;

use App\Custom\File;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Announcement extends Model
{
    use HasFactory, SoftDeletes;

    protected const PATH = 'announcements';

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $guarded = ['receiver_user_id', 'multimedia'];

    protected $with = ['receiver_user_id'];

    /**
     * Verifica si el usuario es administrador, si es así, regresa todos comunicados
     * en caso contrario regresa solo los comunicados del empleado que esta logeado
     */
    static function indexModel(User $user)
    {
        $query = (new Announcement)->newQuery();
        if (!$user->isAdmin) {
            $query->where('receiver_user_id', $user->id);
        }
        return $query->paginate(50);
    }

    /**
     * crea un nuevo comunicado, hara un ciclo de todos los empleados a los que se les enviara el comunicado
     * asignando el receiver_user_id
     * como medida de seguridad ante cualquier fallo, se engloba en una transaccion, si no se completa todo correctamente
     * no se guardara nada en la base de datos, se haran 3 intentos.
     */
    static function storeModel(array $data)
    {
        return DB::transaction(function () use ($data) {
            $announcements = [];
            if (array_key_exists('multimedia', $data)) {
                $multimedia_path = File::createFileWithOriginalName($data['multimedia'], '', self::PATH);
            }
            foreach ($data['receiver_user_id'] as $user_id) {
                $announcement = new Announcement($data);
                $announcement->receiver_user_id = $user_id;
                $announcement->multimedia = $multimedia_path ?? null;
                $announcements[] = $announcement;
                $announcement->save();
            }
            return $announcements;
        }, 3);
    }

    /**
     * Actualiza un comunicado.
     */
    function updateModel(array $data, array &$msg)
    {
        $this->fill($data); //set title and description if exists
        if (array_key_exists('multimedia', $data)) {
            //validar si este comunicado es unico
            if (self::isItTheOnlyMultimediaFile($this->multimedia)) {
                $this->multimedia = File::replace_fileWithOriginalName($data['multimedia'], '', self::PATH, $this->multimedia, $msg);
            } else {
                $this->multimedia = File::createFileWithOriginalName($data['multimedia'], '', self::PATH);
            }
        }
        if (array_key_exists('receiver_user_id', $data)) {
            $this->receiver_user_id = $data['receiver_user_id'];
        }
        $this->save();
        return $this;
    }

    /**
     * Elimina el comunicado y el archivo multimedia
     */
    function deleteModel(array &$msg): void
    {
        if (self::isItTheOnlyMultimediaFile($this->multimedia)) {
            $msg[] = File::deleteFile($this->multimedia);
        }
        $msg = array_filter($msg);
        $this->delete();
    }

    /**
     * Verifica si se puede borrar el archivo multimedia, esto solo deberia ser posible cuando ningún otro comunicado
     * tiene relacion a dicho archivo
     * @param $multimedia, nombre del archivo que se buscara
     * @return true si es el unico comunicado ligado a su archivo multimedia
     */
    static function isItTheOnlyMultimediaFile(?string $multimedia): bool
    {
        if (is_null($multimedia))
            return true;
        $count = count(Announcement::where('multimedia', $multimedia)->get()->toArray());
        return ($count == 1) ? true : false;
    }

    /**
     * Get the receiver_user_id that owns the Announcement
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function receiver_user_id(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiver_user_id', 'id');
    }
}
