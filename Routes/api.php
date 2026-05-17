<?php

Route::group([
    'as' => 'api.sounds.',
    'prefix' => 'sounds'
], function ($router) {
   
    
    Route::middleware(['auth.both:api'])->group(function () {

        Orion::resource('sounds', 'Api\SoundController',['only' => ['index', 'show', 'search']]);

        Orion::resource('playlists', 'Api\PlaylistController',['only' => ['index', 'show', 'search']]);

    });


    Route::middleware(['auth:api'])->group(function () {

        Orion::resource('sounds', 'Api\SoundController',['except' => ['index', 'show', 'search']]); 
        
        Orion::resource('playlists', 'Api\PlaylistController',['except' => ['index', 'show', 'search']]);

        Route::post('sounds/{id}/seen', 'Api\SoundController@seen')->name("seen");

    });


});