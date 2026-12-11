<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;


class Comment extends Model
{
    use HasFactory;
    
    protected $fillable = ['content', 'user_id'];
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function chirp() : BelongsTo 
    {
        return $this->belongsTo(Chirp::class);
    }
    public function likers(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }
    
}
