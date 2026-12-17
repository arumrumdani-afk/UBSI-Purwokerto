<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Only update the original order. Preserve an order already customized by an editor.
        $sections = DB::table('home_sections')->whereIn('slug', ['introduction', 'benefits'])->pluck('sort_order', 'slug');
        if ($sections->get('introduction') === 0 && $sections->get('benefits') === 1) {
            DB::table('home_sections')->where('slug', 'benefits')->update(['sort_order' => 0]);
            DB::table('home_sections')->where('slug', 'introduction')->update(['sort_order' => 1]);
        }
    }

    public function down(): void
    {
        // Content order remains an editorial choice; rolling back does not overwrite it.
    }
};
