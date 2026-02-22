<?php

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    protected $fillable = ['name','api_key'];
}
