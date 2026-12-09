<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'contact-messages', 'as' => 'contact_messages.'], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'ContactMessageController@index']);
    Route::get('archive', ['as' => 'archive', 'uses' => 'ContactMessageController@archive']);
    Route::post('archive', ['uses' => 'ContactMessageController@restore']);
    Route::delete('/', ['uses' => 'ContactMessageController@delete']);
});
