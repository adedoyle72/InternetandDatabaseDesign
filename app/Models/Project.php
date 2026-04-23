<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | Table + Primary Key
    |--------------------------------------------------------------------------
    */
    protected $table = 'projects';
    protected $primaryKey = 'pid';
    public $incrementing = true;
    protected $keyType = 'int';

    /*
    |--------------------------------------------------------------------------
    | No Timestamps
    |--------------------------------------------------------------------------
    */
    public $timestamps = false;

    /*
    |--------------------------------------------------------------------------
    | Mass Assignable Fields
    |--------------------------------------------------------------------------
    */
    protected $fillable = [
        'uid',
        'title',
        'short_description',
        'start_date',
        'end_date',
        'phase',
    ];

    /*
    |--------------------------------------------------------------------------
    | Casts
    |--------------------------------------------------------------------------
    */
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */
    public function user()
    {
        return $this->belongsTo(User::class, 'uid', 'uid');
    }
}
