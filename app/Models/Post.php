<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Content
{
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
