<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Orchid\Filters\Filterable;
use Orchid\Filters\Types\Like;
use Orchid\Filters\Types\Where;
use Orchid\Screen\AsSource;

class Todo extends Model {
    use AsSource, Filterable;

    // Valikuline
    protected $table = 'todos';

    protected $fillable = [
        'name',
        'description',
        'is_done',
        'due_at'
    ];

    // Määrab kuidas andmeid PHP käsitleda
    protected $casts = [
        'is_done' => 'boolean',
        'due_at' => 'datetime',
    ];

    protected $allowedSorts = [
        'name',
        'is_done',
        'due_at',
        'created_at',
        'updated_at',
    ];

    protected $allowedFilters = [
        'name' => Like::class,      // LIKE %...%
        'is_done' => Where::class,  // where (0/1)
    ];
}
