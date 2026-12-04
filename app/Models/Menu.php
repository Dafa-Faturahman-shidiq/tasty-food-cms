<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = ['name', 'description', 'image', 'is_featured'];

    public function casts(): array
    {
        return [
            'is_featured' => 'boolean',
        ];
    }
}
