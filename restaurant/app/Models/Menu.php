<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Menu extends Model
{
    use SoftDeletes;
    protected $fillable = ['name'];
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'menu_products');
    }
}