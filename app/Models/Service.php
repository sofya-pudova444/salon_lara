<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    
    protected $table = 'services';

    // Разрешённые поля
    protected $fillable = [
        'title',        // название услуги
        'description',    // описание услуги
        'cost',       // цена
        'photo'        // ссылка на изображение
    ];
}
