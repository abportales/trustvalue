<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400"></a></p>

## TrustValue

Multi-tenancy project, back-end.

## Changes

### v25.05.01
Se optimizan agregan nuevos seeds para ejecutar las pruebas automatizadas en un nuevo ambiente.

#### .env
se agrega una bandera para que se envien las notificaciones, para pruebas es mejor desactivarlo ya que puede llegar a su maximo y
empieza a marcar error
| BROADCAST_ACTIVE=false

#### Custom
- Time: se encontro que si falla la petición api guardaba null en la DB, ahora tomará el valor del tiempo del servidor

#### Models
- Evaluation: se agregan validaciones extra para poder agregar registros desde los seeds, sin alterar si flujo normal, se agrega validación para emitir las notificaciones basado en la variable de entorno.

- User: se complementa la validación de time de lado de este modelo.

#### Factories
Se implementan nuevos factories o cambios para estandarizar las pruebas. (Brand, Region, BranchOffice)

#### Seeders
Se implementan nuevos seeders o cambios para estandarizar las pruebas. (Brands, Evaluation, LaboralAttedance, Products, Survey, Users.)

#### Requests
- Se agregan cast del tipo de datos para evitar warnings: Evaluation, LaboralAttendance

#### Test
- Se cambian ids, nombres a los que hacen referencias las busquedas y fechas para que sean mas dinamicos.

### v24.04.02
USERS
- update: ahora se tiene activo cuando el ambiente es 'local' en el .env imprimir logs en el archivo:
> storage\logs\laravel.log

esto con la finalidad de rastrar un error al hacer update en el crud de users.

### v24.04.01
LABORAL ATTENDANCES:
- Ahora la asistencia quedara bloqueada por día, si tiene una sesión activa de otro dia abierta no influira en la sesión del día actual, ya que ahora la consulta se filtra por dia.

### v24.03.02
LABORAL ATTENDANCES:
- Ahora se podra almancenar el numero de piezas que vendió el empleado justo despues de confirmar que desea cerrar la sesión, por esto se enviara en la peticion 'laboral_attendances.update' en el campo 'sold_pieces' solo recibe numero enteros.
- Ahora solamente se puede tener una sesión activa desde el backend, si no ha cerrado sesión no podra iniciar una nueva.

hay cambios a nivel base de datos, usar:
> php artisan migrate

Se modificaron las pruebas de este modelo y se realizan pruebas automatizadas anteriores
> 294/294 passed

### v24.03.01
EVALUATIONS:
- ahora se puede enviar un arreglo de preguntas en el STORE, asi optimizamos a una sola petición por parte del front y se valida en el back que si ocurre algun tipo de error, no se guardara nada, todo debe concluir correctamente para poder ver el registro en la base de datos.
- La forma de enviar el arreglo será: nombre del arreglo, id, campo
- a Nivel logico:
```
    $data = [
        'title' => 'title_test',
        'application_date' => '2024-03-13',
        'elaborated' => 'elaborated_test',
        'receiver_user_id' => [2,3,4],
        'questions' => [
            'question' => 'Qué es Puig 3.1',
            'answer_a' => 'Una región de España',
            'answer_b' => 'Empujar en inglés',
            'answer_c' => 'Un apellido catalán',
            'answer_d' => 'Un juego de letras',
            'correct_answer' => 'A',
            'comment' => 'Es un apellido catalán, el cual nuestra empresa lleva su nombre encargado de comercializar fragancias en México'
        ],
        [
            'question' => 'Qué es Puig 3.2',
            'answer_a' => 'Una región de España',
            'answer_b' => 'Empujar en inglés',
            'answer_c' => 'Un apellido catalán',
            'answer_d' => 'Un juego de letras',
            'correct_answer' => 'B',
            'comment' => 'Es un apellido catalán, el cual nuestra empresa lleva su nombre encargado de comercializar fragancias en México'
        ]
    ];
```
- en postman
```
title:Arrancando con la Aplicacion 10
application_date:2023-10-18
elaborated:Gerardo Nava
receiver_user_id[]:2
receiver_user_id[]:3
questions[0][question]:Qué es Puig 3.1
questions[0][answer_a]:Una región de España
questions[0][answer_b]:Empujar en inglés
questions[0][answer_c]:Un apellido catalán
questions[0][answer_d]:Un juego de letras
questions[0][correct_answer]:A
questions[0][comment]:Es un apellido catalán, el cual nuestra empresa lleva su nombre encargado de comercializar fragancias en México
```

Se modificaron las pruebas de este modelo y se realizan pruebas automatizadas anteriores
> 293/293 passed

### v24.02.02
Fix:
- cuando se mandaban los 4 parametros de la busqueda de index, se generaba un error por ambiguedad a nivel base de datos, ya fue corregido especificando la tabla.

Desvincular dispositivo:
- ahora el administrador tiene la opcion de desvincular el dispositivo del empleado, por medio de la peticion 'users.update', tiene un nuevo campo llamado: unlink_device, este puede tomar el valor de 1, (si se envía en 0, no habrá ningun cambio); reinicia los campos de: 'key_phone' y de 'username_verified_at' en null, asi la proxima vez que dicho empleado inicie sesion, se firmara con el nuevo dispositivo.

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
