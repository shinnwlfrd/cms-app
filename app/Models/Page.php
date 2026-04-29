<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Page extends Model
{
    use SoftDeletes;

    public const STATUSES = ['draft', 'published'];
    public const LAYOUTS = ['default', 'landing', 'minimal'];

    protected $fillable = [
        'title',
        'slug',
        'layout',
        'content',
        'status',
    ];

    protected $casts = [
        'content' => 'array',
    ];
}
