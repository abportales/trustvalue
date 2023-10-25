<?php

use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('announcements.{receiver}', function ($user, $receiver) {
    //NO PONER NADA AQUI, GENERA ERROR DE AUTH
    return (int) $user->id === (int) $receiver;
});

Broadcast::channel('surveys.{receiver}', function ($user, $receiver) {
    //NO PONER NADA AQUI, GENERA ERROR DE AUTH
    return (int) $user->id === (int) $receiver;
});

Broadcast::channel('evaluation_questions.{receiver}', function ($user, $receiver) {
    //NO PONER NADA AQUI, GENERA ERROR DE AUTH
    return (int) $user->id === (int) $receiver;
});
