<?php

namespace Modules\Sounds\Models;

use DataSDK\Categories\Models\Categories as OrigCategories;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Sounds\Models\Sounds;


class Playlists extends OrigCategories
{


    protected $table = "categories";


    public function sounds()
    {

        return $this->entries(Sounds::class);

    }

}
