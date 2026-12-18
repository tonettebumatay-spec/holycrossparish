<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Confirmation extends Model
{
    protected $table = 'confirmations';

    protected $fillable = [
        'book_number',
        'page_number',
        'line_number',
        'year',
        'month_day',
        'first_name',
        'middle_name',
        'last_name',
        'age',
        'birthplace',
        'place_of_baptism',
        'parish_name',
        'father_name',
        'mother_name',
        'parents_residence',
        'sponsors',
        'godfather_name',
        'godfather_residence',
        'godmother_name',
        'godmother_residence',
        'minister_name',
        'remarks',
        'status',
        'appointment_date',
        'appointment_time',
    ];
}