<?php

return [
    'name' => 'Sounds',

    'model' => Modules\Sounds\Models\Sounds::class,

    'category' => 'sounds',  

    'admin' => [

      
        'navigationbar'=>[

            "group" => "Sounds",

            "sorting" => 600,

            "link" => ["name" => "Sounds", "icon" => "fas fa-music", "link" => "", "new_window" => false ],

            "submenu" => [
                
                [ "name" => "Overview", "icon" => "fas fa-music", "link" => "module.sounds.index", "new_window" => false ],
                [ "name" => "Add sound", "icon"=> "fas fa-video", "link" => "module.sounds.create" ],
                [ "name" => "Categories", "icon"=> "fas fa-music", "link" => "categories.index", "params" => [ "type" => "sounds" ] ]
                
            ]
          
            
        ],


    ],

     
    'factory' => [
        "url" => 'https://file-examples.com/storage/feaef0a3ad67b78fd9cc1df/2017/11/file_example_MP3_1MG.mp3',
    ]
];
