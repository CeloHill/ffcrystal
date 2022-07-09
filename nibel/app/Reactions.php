<?php

namespace App;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\DB;

class Reactions extends Authenticatable
{

    protected $table = 'reactions';

    public function getAllReactions()
    {
        return $this::select(DB::raw('COUNT(reaction) as reactions'))->get(['total']);
    }

    
}
