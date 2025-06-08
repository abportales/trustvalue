<?php

namespace App\Models;

use App\Custom\ErrorRequest;
use App\Custom\File;
use Exception;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, SoftDeletes;

    protected const PATH = 'profile_pictures';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'surnames',
        'username',
        'password',
        'employee_type_id',
        'employee_status_id ',
        'cell_phone_number',
        'birthdate',
        'start_date',
        'branch_office_id',
        'branch_office_number',
        'segment',
        'limited_attendance',
        'region_id',
        'brand_id',
        // GUARDED
        // 'key_phone',
        // 'profile_picture',
        // 'username_verified_at',
        // 'remember_token'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        // 'username_verified_at',
        'key_phone',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'username_verified_at' => 'datetime:Y-m-d H:i:s',
        'birthdate' => 'datetime:Y-m-d',
        'start_date' => 'datetime:Y-m-d',
        'limited_attendance' => 'boolean',
        'employee_type_id' => 'integer',
        'employee_status_id ' => 'integer',
        'branch_office_id' => 'integer',
        'branch_office_number' => 'integer',
        'region_id' => 'integer',
        'brand_id' => 'integer',
    ];

    protected $with = [
        'branch_office',
        'region',
        'brand',
        'employee_type',
        'roles'
    ];

    /**
     * hacer una validación interna de que si es x type de usuario se le van a quitar permisos, 
     * https://spatie.be/docs/laravel-permission/v4/basic-usage/direct-permissions
     */

    /**
     * es posible enviar 4 filtros, aunque solo 1 se tomara en cuenta y según por jerarquía, si no se envía ninguno
     * retorna todos los usuarios paginados.
     */
    static function indexModel(array $data)
    {
        if (!empty($data)) {
            $employees = collect();
            if (array_key_exists('company_id', $data)) {
                $company = Company::find($data['company_id']);
                foreach ($company->brands as $brand) {
                    $employees->add($brand->users);
                    foreach ($brand->regions as $region) {
                        $employees->add($region->users);
                        foreach ($region->branch_offices as $branch_office) {
                            $employees->add($branch_office->users);
                        }
                    }
                }
            }
            if (array_key_exists('brand_id', $data)) {
                $brand = Brand::find($data['brand_id']);
                $employees->add($brand->users);
                foreach ($brand->regions as $region) {
                    $employees->add($region->users);
                    foreach ($region->branch_offices as $branch_office) {
                        $employees->add($branch_office->users);
                    }
                }
            }
            if (array_key_exists('region_id', $data)) {
                $region = Region::find($data['region_id']);
                $employees->add($region->brand->users);
                $employees->add($region->users);
                foreach ($region->branch_offices as $branch_office) {
                    $employees->add($branch_office->users);
                }
            }
            if (array_key_exists('branch_office_id', $data)) {
                $branch_office = BranchOffice::find($data['branch_office_id']);
                $employees->add($branch_office->region->brand->users);
                $employees->add($branch_office->region->users);
                $employees->add($branch_office->users);
            }
            return $employees->collapse()->paginate(50);
        }
        return User::paginate(50);
    }

    /**
     * Se encarga de crear un nuevo registro en la base de datos
     * hay que tener en cuanta que debemos agregar el numero de la sucursal o la region segun sea el caso
     * por la varible de limited_attendance
     */
    public static function store(array $data)
    {
        $user = new User($data);
        if (array_key_exists('profile_picture', $data)) {
            $user->profile_picture = File::createFile($data['profile_picture'], '', $user->fullName, self::PATH);
        }
        if ($user->limited_attendance) { //debe estar relacionado con la sucursal
            $user->branch_office_number = $user->branch_office->number;
            $user->region_id = null;
            $user->brand_id = null;
        } else { //puede estar relacionado con la region o con la marca
            array_key_exists('brand_id', $data) ? $user->region_id = null : $user->brand_id = null;
            $user->branch_office_id = null;
            $user->branch_office_number = null;
        }
        array_key_exists('role', $data) ? $user->assignRole($data['role']) : $user->assignRole('empleado');
        $user->save();
        $user->unsetRelations();
        return $user;
    }

    /**
     * Actualiza el registro en la base de datos
     * hay que tener en cuanta que debemos actualizar el numero de la sucursal o la region segun sea el caso
     * por la varible de limited_attendance
     * 
     * logs temporales:
     * $dataLog = json_encode($this);
     * env('APP_ENV') == 'local' ? logger("In userModel...: $dataLog") : '';
     * (BORRAR CUANDO TERMINEN PRUEBAS POR PARTE DEL FRONT)
     */
    public function updateModel(array $data, array &$msg)
    {
        DB::transaction(function () use ($data, &$msg) {
            $dataLog = json_encode($this);
            env('APP_ENV') == 'local' ? logger("In userModel before fill data: $dataLog") : '';
            $this->fill($data);
            if (array_key_exists('profile_picture', $data)) {
                $this->profile_picture = File::replace_file($data['profile_picture'], '', $this->fullName, self::PATH, $this->profile_picture, $msg);
            }
            //si lo solicita el front reiniciamos el key_phone para que pueda entrar nuevamente con otro dispositivo
            if (array_key_exists('unlink_device', $data) && data_get($data, 'unlink_device') == 1) {
                $this->key_phone =  null;
                $this->username_verified_at =  null;
                $msg[] = 'the device has been unlinked';
            }
            //si las tiene limitadas (porque esta casado con una sucursal)
            if ($this->isDirty('limited_attedance')) {
                if ($this->limited_attendance) { //debe estar relacionado con la sucursal
                    $this->branch_office_number = BranchOffice::find($this->branch_office_id)->number;
                    $this->region_id = null;
                    $this->brand_id = null;
                } else { //cuando limited_attendance = 0
                    array_key_exists('brand_id', $data) ? $this->region_id = null : $this->brand_id = null;
                    $this->branch_office_id = null;
                    $this->branch_office_number = null;
                }
            }
            //esta instruccion elimina los roles anteriores y activa solamente los del array
            array_key_exists('role', $data) ? $this->syncRoles($data['role']) : '';
            $dataLog = json_encode($this);
            env('APP_ENV') == 'local' ? logger("In userModel after fill data: $dataLog") : '';
            $this->save();
            $dataLog = json_encode($this);
            env('APP_ENV') == 'local' ? logger("In userModel after save data in DB: $dataLog") : '';
            //quitamos las relaciones ya que al actualizarlas no coinciden
            $this->unsetRelations();
            $this->refresh();
        });
    }

    /**
     * Elimina el usuario y los archivos relacionados.
     */
    function deleteModel(array &$msg): void
    {
        $msg[] = File::deleteFile($this->profile_picture);
        $msg = array_filter($msg);
        $this->delete();
    }

    /**
     * ATTRIBUTES
     */
    /**
     * Cuando se quiera asignar el password de este modelo, vendra directamente a esta atributo
     * hara la accion de aqui y asignara el valor.
     *********** SI SON VARIAS PALABRAS SEPARAR POR PASCALCASE Y NO USAR GUION BAJO
     * https://laravel.com/docs/9.x/eloquent-mutators#defining-a-mutator
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function password(): Attribute
    {
        return Attribute::make(
            // get: fn ($value) => $value, ?? no afecta si va o no
            set: fn($value) => Hash::make($value),
        );
    }

    /**
     * Assert if the user is admin
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function isAdmin(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $this->getRoleNames()[0] == 'administrador' ?? false,
        );
    }

    /**
     * return full name
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function fullName(): Attribute
    {
        return Attribute::make(
            get: fn($value) => "{$this->name} {$this->surnames}",
        );
    }

    /** 
     * METHODS 
     */
    function assertKeyPhone(string $key_phone): void
    {
        if (is_null($this->username_verified_at)) { // es la primera vez que inicia sesión
            $this->key_phone = $key_phone;
            $this->username_verified_at = now();
            $this->save();
        } else if ($this->key_phone != $key_phone) {
            ErrorRequest::genericErrors([
                'La key de tu dispositivo no coincide con la firmada el primer día de inicio de sesión'
            ], 'Login Error');
        }
    }

    /**
     * busca la ultima asistencia del empleado y regresa su sucursal, en caso contrario retorna un error.
     */
    function getBranchOfficeBasedOnLastCheckIn(): int
    {
        try {
            return LaboralAttendance::where('user_id', $this->id)->latest()->first()->branch_office_id;
        } catch (Exception $e) {
            ErrorRequest::genericErrors(['Debes tener al menos una asistencia para localizar la sucursal a la que perteneces.'], 'simulators.index');
            return 0; //no llega a esta validacion ya que genericErrors termina la ejecucion
        }
    }

    /** 
     * verificamos cuantos dias tiene disponible el empleado 
     * @param int 0 for not happend nothing, different to 0 to ignore that id
     * se hace el ajuste de mas 1, porque la diferencia no cuenta el dia actual, q seria el dia del comienzo de vacaciones.
     **/
    function getRemainingDaysForVacations(int $laboral_absences_id_to_ignore)
    {
        if (is_null($this->start_date)) {
            ErrorRequest::genericErrors(["No es posible proseguir, tu fecha de inicio de trabajo no existe, contacta al administrador."], 'Users.getRemainingDaysForVacations');
        }
        $granted_days = LawHoliday::getGrantedDays($this->start_date);
        $spended_days = 0; //numero de dias concedidos de vacaciones al empleado

        LaboralAbsence::where([['user_id', $this->id], ['reason', LaboralAbsence::REASONS[2]]])
            ->each(function ($laboral_absence) use (&$spended_days, $laboral_absences_id_to_ignore) {
                if ($laboral_absence->id != $laboral_absences_id_to_ignore) {
                    // $spended_days += ($laboral_absence->start_vacation_date->diffInDays($laboral_absence->end_vacation_date) + 1);
                    $spended_days += LawHoliday::calculatedDiffInDaysBetween($laboral_absence->start_vacation_date, $laboral_absence->end_vacation_date);
                }
            });
        return ($granted_days - $spended_days);
    }

    /**
     * Relationships
     */

    /**
     * Get the branch_office that owns the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function branch_office(): BelongsTo
    {
        return $this->belongsTo(BranchOffice::class);
    }

    /**
     * Get the employee_type that owns the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function employee_type(): BelongsTo
    {
        return $this->belongsTo(EmployeeType::class);
    }

    /**
     * Get the region that owns the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    /**
     * Get the brand that owns the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * Get all of the laboral_attendances for the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function laboral_attendances(): HasMany
    {
        return $this->hasMany(LaboralAttendance::class);
    }

    /**
     * Get all of the announcements for the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class, 'receiver_user_id', 'id');
    }

    /**
     * The evaluations that belong to the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function evaluations(): BelongsToMany
    {
        return $this->belongsToMany(Evaluation::class);
    }

    /**
     * Get all of the evaluation_answers for the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function evaluation_answers(): HasMany
    {
        return $this->hasMany(EvaluationAnswer::class);
    }

    /**
     * The surveys that belong to the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function surveys(): BelongsToMany
    {
        return $this->belongsToMany(Survey::class);
    }

    /**
     * Get all of the survey_answers for the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function survey_answers(): HasMany
    {
        return $this->hasMany(SurveyAnswer::class);
    }

    /**
     * Get all of the laboral_absences for the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function laboral_absences(): HasMany
    {
        return $this->hasMany(LaboralAbsence::class);
    }
}
