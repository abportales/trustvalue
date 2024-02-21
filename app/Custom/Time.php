<?php

namespace App\Custom;

use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class Time
{
    /**
     * Método para obtener la hora, ya sea que sean capturada por el front y enviada, o en caso contrario
     * donde la obtenemos de un tercero para que pueda estar estandarizada y no dependa de las horas de los servidores
     * @param ?string $string_time debera tener el formato: Y-m-d H:i:s, ya validado previamente desde el request || null
     * @return timestamp
     */
    static function getTime(?string $string_time)
    {
        //validamos si viene la hora desde el front ya sea de inicio o fin de jornada
        if (isset($string_time)) {
            return Carbon::createFromFormat('Y-m-d H:i:s', $string_time);
        } else {
            // es porque no proporciono hora el front y debemos sacarla desde un tercero
            $api_time = Http::get('http://worldtimeapi.org/api/timezone/America/Mexico_City')->json();
            //extraemos la hora solamente desde el unixtime
            $hour = date("Y-m-d H:i:s", $api_time['unixtime']);
            //convertimos esa hora en timestamp con carbon
            $time = Carbon::createFromFormat("Y-m-d H:i:s", $hour);
            return $time;
        }
    }
}
