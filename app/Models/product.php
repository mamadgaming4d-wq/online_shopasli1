<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
Use Illuminate\Database\Eloquent\SoftDeletes;
class product extends Model

{
    use SoftDeletes;
    protected $fillable = [
        'name',
        'link',
        'pic',
        'title',
        'SKU',
        'count',
        'weight',
        'material',
        'price',
        'discount_price',
        'description',
        'detail',
        'status',
        'deleted_at',
    ];
}
