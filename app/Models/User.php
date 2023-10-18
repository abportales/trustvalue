<?php

namespace App\Models;

use App\Custom\ErrorRequest;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = [
        'key_phone',
        'remember_token',
        'username_verified_at',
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
     * es posible enviar 3 filtros, aunque solo 1 se tomara en cuenta y según por jerarquía, si no se envía ninguno
     * retorna todos los usuarios paginados.
     */
    static function indexModel(array $data)
    {
        if (array_key_exists('company_id', $data)) {
            $employees = collect();
            $company = Company::find($data['company_id']);
            foreach ($company->brands as $brand) {
                ($brand->users->isNotEmpty()) ? self::collectCustomAdd($employees, $brand->users->toArray()) : '';
                foreach ($brand->regions as $region) {
                    ($region->users->isNotEmpty()) ? self::collectCustomAdd($employees, $region->users->toArray()) : '';
                    foreach ($region->branch_offices as $branch_office) {
                        ($branch_office->users->isNotEmpty()) ? self::collectCustomAdd($employees, $branch_office->users->toArray()) : '';
                    }
                }
            }
            return collect(['data' => $employees]); //se uso para tener la misma estructura del paginate
        }
        if (array_key_exists('brand_id', $data)) {
            $employees = collect();
            $brand = Brand::find($data['brand_id']);
            ($brand->users->isNotEmpty()) ? self::collectCustomAdd($employees, $brand->users->toArray()) : '';
            foreach ($brand->regions as $region) {
                ($region->users->isNotEmpty()) ? self::collectCustomAdd($employees, $region->users->toArray()) : '';
                foreach ($region->branch_offices as $branch_office) {
                    ($branch_office->users->isNotEmpty()) ? self::collectCustomAdd($employees, $branch_office->users->toArray()) : '';
                }
            }
            return collect(['data' => $employees]); //se uso para tener la misma estructura del paginate
        }
        if (array_key_exists('region_id', $data)) {
            $employees = collect();
            $region = Region::find($data['region_id']);
            ($region->brand->users->isNotEmpty()) ? self::collectCustomAdd($employees, $region->brand->users->toArray()) : '';
            ($region->users->isNotEmpty()) ? self::collectCustomAdd($employees, $region->users->toArray()) : '';
            foreach ($region->branch_offices as $branch_office) {
                ($branch_office->users->isNotEmpty()) ? self::collectCustomAdd($employees, $branch_office->users->toArray()) : '';
            }
            return collect(['data' => $employees]);
        }
        if (array_key_exists('branch_office_id', $data)) {
            $employees = collect();
            $branch_office = BranchOffice::find($data['branch_office_id']);
            self::collectCustomAdd($employees, $branch_office->region->brand->users->toArray());
            self::collectCustomAdd($employees, $branch_office->region->users->toArray());
            self::collectCustomAdd($employees, $branch_office->users->toArray());
            return collect(['data' => $employees]);
        }
        return User::paginate(50);
    }

    /**
     * método que deja a todos los nuevos empleados en el mismo nivel, y evita q se formen varias arrays
     * dentro de otros arrays o que se deformen por ser de otro nivel de jerarquia.
     */
    static function collectCustomAdd(&$employees, array $new_employees)
    {
        foreach ($new_employees as $new_employee) {
            $employees->add($new_employee);
        }
    }

    /**
     * Se encarga de crear un nuevo registro en la base de datos
     * hay que tener en cuanta que debemos agregar el numero de la sucursal o la region segun sea el caso
     * por la varible de limited_attendance
     */
    public static function store(array $data)
    {
        $user = new User($data);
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
     */
    public function updateModel(array $data)
    {
        $this->fill($data);
        if ($this->limited_attendance) { //debe estar relacionado con la sucursal
            $this->branch_office_number = $this->branch_office->number;
            $this->region_id = null;
            $this->brand_id = null;
        } else {
            array_key_exists('brand_id', $data) ? $this->region_id = null : $this->brand_id = null;
            $this->branch_office_id = null;
            $this->branch_office_number = null;
        }
        //esta instruccion elimina los roles anteriores y activa solamente los del array
        array_key_exists('role', $data) ? $this->syncRoles($data['role']) : '';
        $this->save();
        //quitamos las relaciones ya que al actualizarlas no coinciden
        $this->unsetRelations();
        return $this;
    }

    /**
     * ATTRIBUTES
     */
    /**
     * Cuando se quiera asignar el password de este modelo, vendra directamente a esta atributo
     * hara la accion de aqui y asignara el valor.
     * https://laravel.com/docs/9.x/eloquent-mutators#defining-a-mutator
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function password(): Attribute
    {
        return Attribute::make(
            // get: fn ($value) => $value, ?? no afecta si va o no
            set: fn ($value) => Hash::make($value),
        );
    }

    /**
     * Assert if the user is admin
     * https://laravel.com/docs/9.x/eloquent-mutators#defining-a-mutator
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function isAdmin(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $this->getRoleNames()[0] == 'administrador' ?? false,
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
     * The surveys that belong to the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function surveys(): BelongsToMany
    {
        return $this->belongsToMany(Survey::class); //, 'role_user_table', 'user_id', 'role_id');
    }
}
