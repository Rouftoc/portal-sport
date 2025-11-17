<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'team_a_name',
        'team_b_name',
        'team_a_logo',
        'team_b_logo',
        'match_datetime',
        'venue',
        'competition',
        'status',
        'score_a',
        'score_b',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
