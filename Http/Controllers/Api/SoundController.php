<?php

namespace Modules\Sounds\Http\Controllers\Api;


use App\Http\Controllers\OrionBaseController;
use Orion\Http\Requests\Request;

use Modules\Sounds\Http\Requests\SoundRequest;

use DataSDK\Categories\Models\Categories;
use Modules\Sounds\Models\Sounds;
use Modules\Sounds\Models\MediaSeen;
use Link;

use User;
use Auth;



class SoundController extends OrionBaseController
{
  
    protected $model = Sounds::class;
    
    protected $request = SoundRequest::class;
    
        

    protected $sortableBy = [
        'id', 
        'name', 
        'sorting'
    ];
   

    protected $includes = [
        'categories', 
        'available', 
        'images', 
        'data'
    ];


    protected $searchableBy = [
        'type',
        'artist',
        'name',
        'slug',
        'description',
        'url',
        'active',
        'sorting',
        'created_at',
    ];
    
    protected $filterableBy = [
        'id',
        'sorting'
    ];

    

    public function store(Request $req){
    
        
        $media = Sounds::create( $req->all()  + ["type" => "sound"] )
        ->setCategories( $req->categories )
        ->addMainImage( $req->image );


        if($req->has("available")){

            $media->set_available([
                "from" => $req->available->from, 
                "to" => $req->available->to
            ]);

        }
        


        return $media;

    }

  
    function update(Request $req, ...$args){
            
        
        $id = $args[0];

        
        $sound = Sounds::findOrFail($id);
    
       
        $sound
        ->setCategories($req->categories)
        ->addMainImage( $req->image )
        ->update($req->only([
            "provider","name","slug","description","url","autostart","active"
        ]) + ["type" => "sound"]);

        return $sound;
        
    }



    public function seen(Request $req,$id){
    

        $seen       = $req->boolean("seen") ? now() : null;
        $user_id    = $req->user()->id;


        return MediaSeen::updateOrCreate([
            "media_id" => $id,
            "user_id" => $user_id,
        ],[
            "seen" => $seen
        ]);

    }
    

}
