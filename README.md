<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400"></a></p>

## TrustValue

Multi-tenancy project, back-end.

## Changes

### v24.02.02
Fix:
- cuando se mandaban los 4 parametros de la busqueda de index, se generaba un error por ambiguedad a nivel base de datos, ya fue corregido especificando la tabla.

Desvincular dispositivo:
- ahora el administrador tiene la opcion de desvincular el dispositivo del empleado, por medio de la peticion 'users.update', tiene un nuevo campo llamado: unlink_device, este puede tomar el valor de 1 para y reinicia los campos de: 'key_phone' y de 'username_verified_at' en null, asi la proxima vez que dicho empleado inicie sesion, se firmara con el nuevo dispositivo.

- ya que es un campo oculto para el front, se notifica por medio de la petición, en el messages:
```
    "msg": [
        "the device has been unlinked",
        "Successful update!"
    ],
```

### v24.02.01

Se optimiza el modulo de asistencias y evidencias para una estandarizacion de los horarios y no existan conflictos entre horarios de hostings, tomando la hora local desde el front y en caso de que no exista, tomará la hora local desde una api de terceros con horario de: /timezone/America/Mexico_City

**Campos nuevos en las apis:**
- LaboralAttendances (store: start_work_day | update: end_work_day)
- Evidences (store: date)

los 3 campos con formatos
- Y-m-d H:i:s (2024-02-21 16:01:09)

**Comandos:**
```
php artisan migrate
```
