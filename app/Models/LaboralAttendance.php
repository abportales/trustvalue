<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LaboralAttendance extends Model
{
    use HasFactory, SoftDeletes;

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    function getDistanceBetweenPointsNew($latitude1, $longitude1, $latitude2, $longitude2)
    {
        $theta = $longitude1 - $longitude2;
        $distance =
            (sin(deg2rad($latitude1)) * sin(deg2rad($latitude2)))
            + (cos(deg2rad($latitude1)) * cos(deg2rad($latitude2)) * cos(deg2rad($theta)));
        $distance = acos($distance);
        $distance = rad2deg($distance);
        $distance = $distance * 60 * 1.1515;
        $distance = $distance * 1609.344;
        // $distance = $distance * 1.609344; millas
        return (round($distance, 2));
    }

    // function calcularDistancia($lat1, $lon1, $lat2, $lon2) {
    //     $radioTierra = 6371; // Radio promedio de la Tierra en kilómetros
    //     $dLat = degToRad(lat2 - lat1);
    //     $dLon = degToRad(lon2 - lon1);
    //     $a =
    //       Math.sin(dLat / 2) * Math.sin(dLat / 2) +
    //       Math.cos(degToRad(lat1)) *
    //         Math.cos(degToRad(lat2)) *
    //         Math.sin(dLon / 2) *
    //         Math.sin(dLon / 2);
    //     $c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    //     $distancia = radioTierra * c; // Distancia en kilómetros

    //     return distancia * 1000; // Convertir la distancia a metros
    //   }

    //   // Función para convertir grados a radianes
    //   function degToRad(deg) {
    //     return deg * (Math.PI / 180);
    //   }

    //   // Coordenadas de latitud y longitud de los puntos
    //   $latitudPuntoEspecifico = 52.5200; // Latitud del punto específico
    //   $longitudPuntoEspecifico = 13.4050; // Longitud del punto específico

    //   $latitudDispositivo = 52.5201; // Latitud del dispositivo
    //   $longitudDispositivo = 13.4051; // Longitud del dispositivo

    //   // Calcular la distancia entre el dispositivo y el punto específico
    //   $distancia = calcularDistancia(
    //     latitudDispositivo,
    //     longitudDispositivo,
    //     latitudPuntoEspecifico,
    //     longitudPuntoEspecifico
    //   );

    //   // Definir el radio permitido (200 metros)
    //   $radioPermitido = 200; // en metros

    //   // Verificar si la distancia está dentro del radio permitido
    //   if (distancia <= radioPermitido) {
    //     console.log('El dispositivo está dentro del radio permitido.');
    //   } else {
    //     console.log('El dispositivo está fuera del radio permitido.');
    //   }
}
