<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    /**
     * Les attributs qui sont assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'borrower_name',
        'borrower_email',
        'book_title',
        'borrowed_at',
        'due_date',
        'returned',
        'status',
    ];

    /**
     * Les attributs qui doivent être convertis.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'borrowed_at' => 'date',
        'due_date' => 'date',
        'returned' => 'boolean',
    ];
}
