<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'employee_code',
        'position',
        'salary',
    
    ];
    
    protected function casts(): array{
        return [
            'salary' => 'decimal:2',

        ];

    }

    public function fullName(): Attribute{

        return Attribute::make(
            get: fn () => $this->first_name . ' ' . $this->last_name
        );

    }




}
