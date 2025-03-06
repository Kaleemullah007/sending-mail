<?php

use App\Mail\SendingEmailToOutReach;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    return view('welcome');
});


Route::get('/sending-mails', function () {

    Mail::to('kaleemrao9@gmail.com')->send(new SendingEmailToOutReach('Test'));
    

    dd('sent mails');
});
