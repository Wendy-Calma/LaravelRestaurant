<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class MenuProduct extends Model
{
    protected $table = 'menu_products';
    protected $fillable = [
        'menu_id',
        'product_id',
    ];
    public $timestamps = false;
}