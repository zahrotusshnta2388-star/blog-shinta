<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Testing\Fluent\Concerns\Has;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use function PHPUnit\Framework\returnArgument;

class Article extends Model
{
    use HasFactory;

    protected $fillable = ['categories_id', 'title', 'slug', 'desc', 'img', 'views', 'status', 'publish_date'];
    // relasi ke categories


    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

}
