<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400"></a></p>

## TrustValue

Multi-tenancy project, back-end.

## Versions
### v24.02.01

Se optimiza el modulo de asistencias y evidencias para una estandarizacion de los horarios y no existan conflictos entre horarios de hostings, tomando la hora local desde el front y en caso de que no exista, tomará la hora local desde una api de terceros con horario de: /timezone/America/Mexico_City

- Campos nuevos en las apis:
> LaboralAttendances (store: start_work_day | update: end_work_day)
> Evidences (store: date)
los 3 campos con formatos
> Y-m-d H:i:s (2024-02-21 16:01:09)

- comandos:
```
php artisan migrate
```
