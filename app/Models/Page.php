<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Page extends Model
{
    use SoftDeletes;

    public const STATUSES = ['draft', 'published'];
    public const LAYOUTS = ['default', 'landing', 'minimal'];
    public const PAGE_TYPES = ['builder', 'data'];
    public const VISIBILITIES = ['public', 'private', 'role-based'];
    public const VISIBILITY_ROLES = ['admin', 'user', 'guest'];

    protected $fillable = [
        'title',
        'slug',
        'page_type',
        'layout',
        'content',
        'builder_sections',
        'data_schema',
        'data_entries',
        'data_query',
        'status',
        'visibility',
        'visibility_roles',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'open_graph',
        'background_color',
        'published_at',
    ];

    protected $casts = [
        'content' => 'array',
        'builder_sections' => 'array',
        'data_schema' => 'array',
        'data_entries' => 'array',
        'data_query' => 'array',
        'visibility_roles' => 'array',
        'open_graph' => 'array',
        'published_at' => 'datetime',
    ];
}
