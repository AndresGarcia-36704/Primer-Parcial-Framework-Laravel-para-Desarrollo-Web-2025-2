<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    /** @use HasFactory<\Database\Factories\CategoryFactory> */
    use HasFactory;

    protected $table = 'categories';

    protected $fillable = [
        'name_category',
        'tipo_category',
        'description_category',
        'status_category',
    ];

    public function products()
    {
        return $this->hasMany(Product::class, 'fk_category_product', 'id');
    }
}
