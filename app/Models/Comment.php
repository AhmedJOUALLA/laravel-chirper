<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    protected $fillable = ['content', 'user_id', 'chirp_id'];
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function chirp() : BelongsTo 
    {
        return $this->belongsTo(Chirp::class);
    }
}
