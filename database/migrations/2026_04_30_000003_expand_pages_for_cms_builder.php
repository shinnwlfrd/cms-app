<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->string('page_type')->default('builder')->after('slug');
            $table->string('visibility')->default('public')->after('status');
            $table->json('visibility_roles')->nullable()->after('visibility');
            $table->string('meta_title')->nullable()->after('visibility_roles');
            $table->text('meta_description')->nullable()->after('meta_title');
            $table->text('meta_keywords')->nullable()->after('meta_description');
            $table->json('open_graph')->nullable()->after('meta_keywords');
            $table->json('builder_sections')->nullable()->after('content');
            $table->json('data_schema')->nullable()->after('builder_sections');
            $table->json('data_entries')->nullable()->after('data_schema');
            $table->json('data_query')->nullable()->after('data_entries');
        });

        DB::table('pages')
            ->whereNull('builder_sections')
            ->update([
                'page_type' => 'builder',
                'visibility' => 'public',
                'visibility_roles' => json_encode(['guest']),
                'open_graph' => json_encode([
                    'title' => null,
                    'description' => null,
                    'image' => null,
                ]),
                'data_schema' => json_encode([]),
                'data_entries' => json_encode([]),
                'data_query' => json_encode([
                    'filters' => [],
                    'sort_field' => null,
                    'sort_direction' => 'asc',
                    'limit' => null,
                ]),
            ]);
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn([
                'page_type',
                'visibility',
                'visibility_roles',
                'meta_title',
                'meta_description',
                'meta_keywords',
                'open_graph',
                'builder_sections',
                'data_schema',
                'data_entries',
                'data_query',
            ]);
        });
    }
};
