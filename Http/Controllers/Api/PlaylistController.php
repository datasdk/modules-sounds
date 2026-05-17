<?php

namespace Modules\Sounds\Http\Controllers\Api;

use App\Http\Controllers\OrionBaseController;
use Modules\Sounds\Models\Sounds;
use Modules\Sounds\Models\Playlists;
use DataSDK\Categories\Http\Controllers\Api\CategoriesController;

class PlaylistController extends CategoriesController
{

    protected $model = Playlists::class;

    protected $alwaysIncludes = [
        "sounds"
    ];


 
}
