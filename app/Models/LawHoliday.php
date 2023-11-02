<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class LawHoliday extends Model
{
    use HasFactory;

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    /**
     * calculamos los años trabajados en base al dia de inicio de trabajo, 
     * si no ha cumplido 1 año de trabajo, no tiene dias disponibles y retornamos 0 directamente
     * en caso contrario se coteja con la tabla y se obtiene el numero de dias que ha ganado.
     */
    static function getGrantedDays(Carbon $start_date): int
    {
        $worked_years = $start_date->diffInYears(today());
        return ($worked_years == 0) ? 0 : LawHoliday::where('worked_years', $worked_years)->first()->days_granted;
    }

    /**
     * Ajustamos esta funcion un poco, ya que necesitamos que cuente desde el primer dia
     * y la operacion diffInDays no lo hace, le sumamos 1.
     */
    static function calculatedDiffInDaysBetween(Carbon $start_date, Carbon $end_date): int
    {
        return ($start_date->diffInDays($end_date) + 1);
    }
}
