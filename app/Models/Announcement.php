<?php

namespace App\Models;

use App\Custom\File;
use App\Events\AnnouncementCreated;
use App\Events\AnnouncementDeleted;
use App\Events\AnnouncementUpdated;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Announcement extends Model
{
    use HasFactory, SoftDeletes;

    protected const PATH = 'announcements';

    protected $hidden = [
        'deleted_at',
    ];

    protected $guarded = ['receiver_user_id', 'multimedia', 'folio'];

    protected $with = ['receiver_user'];

    protected $casts = [
        'validity_since' => 'datetime:Y-m-d',
        'validity_until' => 'datetime:Y-m-d',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
        'all_users' => 'boolean'
    ];

    /**
     * detonar eventos
     */
    protected $dispatchesEvents = [
        'created' => AnnouncementCreated::class,
        'updated' => AnnouncementUpdated::class,
        'deleted' => AnnouncementDeleted::class,
    ];

    /**
     * Verifica si el usuario es administrador, si es así, regresa todos comunicados
     * en caso contrario regresa solo los comunicados del empleado que esta logeado
     */
    static function indexModel(User $user)
    {
        $today = now()->format('Y-m-d');
        $query = (new Announcement)->newQuery();
        if (!$user->isAdmin) {
            $query->where('receiver_user_id', $user->id)
                ->whereDate('validity_since', '<=', $today)
                ->whereDate('validity_until', '>=', $today);
        }
        return $query->latest('validity_until')->paginate(50);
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
            $randomString = Str::random(20);
            $announcements = [];
            if (array_key_exists('multimedia', $data)) {
                $multimedia_path = File::createFileWithOriginalName($data['multimedia'], '', self::PATH);
            }
            foreach ($data['receiver_user_id'] as $user_id) {
                $announcement = new Announcement($data);
                $announcement->receiver_user_id = $user_id;
                $announcement->folio = $randomString;
                $announcement->multimedia = $multimedia_path ?? null;
                $announcements[] = $announcement;
                $announcement->save();
            }
            return $announcements;
        }, 3);
    }

    /**
     * Actualiza un comunicado.
     * debemos de tener en cuenta 2 escenarios, cuando envia el archivo y cuando 2, y a su vez esos 2 escenarios
     * tienen 2 posibles opciones, q ese archivo del comunicado sea el ultimo o que aun haya varios comunicados
     * que dependen de este archivo.
     */
    function updateModel(array $data, array &$msg)
    {
        $this->fill($data); //set title and description if exists
        if (array_key_exists('multimedia', $data)) {
            if (is_null($data['multimedia'])) { //borrar el archivo solamente
                if (self::isItTheOnlyMultimediaFile($this->multimedia)) {
                    $msg[] = File::deleteFile($this->multimedia);
                }
                $this->multimedia = null;
            } else {
                //validar si este comunicado es unico
                if (self::isItTheOnlyMultimediaFile($this->multimedia)) {
                    $this->multimedia = File::replace_fileWithOriginalName($data['multimedia'], '', self::PATH, $this->multimedia, $msg);
                } else {
                    $this->multimedia = File::createFileWithOriginalName($data['multimedia'], '', self::PATH);
                }
            }
        }
        if (array_key_exists('receiver_user_id', $data)) {
            $this->receiver_user_id = $data['receiver_user_id'];
        }
        $this->save();
        return $this;
    }

    /**
     * Actualiza un conjunto de comunicados.
     * Debemos tener en cuenta que no podemos editar el receiver_user_id, 
     * ya que estamos modificando el conjunto de datos comunes, que serian:
     * title, description, multimedia
     */
    function updateModelGroup(array $data, array &$msg)
    {
        $response = [];
        $multimedia = null;
        $announcements_group = self::getAnnouncementsByFolio($this->folio)->get();
        if (array_key_exists('multimedia', $data)) {
            if (isset($data['multimedia'])) { //si existe es porq se tiene que eliminar el multimedia alterior
                $multimedia = File::replace_fileWithOriginalName($data['multimedia'], '', self::PATH, $this->multimedia, $msg);
            } else { //si es null es porque no quieren enviar ningun archivo al comunicado
                $msg[] = File::deleteFile($this->multimedia);
            }
        }
        foreach ($announcements_group as $announcement) {
            $announcement->fill($data); //set title and description if exists
            if (array_key_exists('multimedia', $data)) {
                $announcement->multimedia = $multimedia;
            }
            $announcement->save();
            $response[] = $announcement;
        }
        return $response;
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
     * Scope que retorna todos los comunicados con el folio proporcionado
     */
    static function getAnnouncementsByFolio(string $folio)
    {
        return Announcement::where('folio', $folio);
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
    public function receiver_user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiver_user_id', 'id');
    }
}
