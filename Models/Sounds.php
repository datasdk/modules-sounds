<?php

namespace Modules\Sounds\Models;

use ActionModel;
use Purify;
use Spatie\Tags\HasTags;
use Modules\Sounds\Models\MediaSeen;
use Modules\Media\Traits\InteractsWithMedia;
use Modules\Media\Contracts\HasMedia;


class Sounds extends ActionModel implements HasMedia
{
    use HasTags;
    use InteractsWithMedia;

    
    public $translatable = ['name', 'description','slug'];
    public $appends = ["image"];


    protected $casts = [
        'name' => Purify::class,
        'content' => Purify::class,
    ];


    public $sluggable = 'name';

    protected $fillable = [
        'type',
        'name',
        'description',
        'url',
        'sorting',
        'autostart',
        'access',
        'active',
    ];

    protected $hidden = [
        "_lft",
        "_rgt",
        "pivot",
    ];

    public function set_content($content)
    {
        $this->content = urlencode($content);
        $this->save();
        return $this;
    }

    public function get_content()
    {
        $this["content"] = urldecode($this->content);
    }

    public function data($seen = null)
    {
        return $this->hasOne(MediaSeen::class, "media_id");
    }
}
