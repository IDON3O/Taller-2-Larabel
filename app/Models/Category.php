<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    protected $table = 'categories';
    protected $primaryKey = 'id_category';

    protected $fillable = [
        'category_name',
        'category_description',
        'category_order',
        'category_status',
    ];
    public function books()
    {
        return $this->hasMany(Book::class, 'id_category', 'id_category');
    }
}


