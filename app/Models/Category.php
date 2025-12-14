<?php

namespace App\Models;

use App\Models\Game;
use App\Models\Participant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $guarded = [];

    public function participants(): HasMany
    {
        return $this->hasMany(Participant::class);
    }

    public function games(): HasMany
    {
        return $this->hasMany(Game::class);
    }
}
