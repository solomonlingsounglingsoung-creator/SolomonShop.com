<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;


class Item extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table='items';
    protected $fillable=[
        'name',
        'code_no',
        'price',
        'discount',
        'description',
        'category_id',
        'image',
        'image_2',
        'image_3',
        'image_4',
    ];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
