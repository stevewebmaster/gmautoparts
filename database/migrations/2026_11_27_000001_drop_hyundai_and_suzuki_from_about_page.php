<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * G&M no longer dismantle Hyundai or Suzuki. The About page's stored text
     * (shown under "More Information") listed both makes and their models.
     * Any list item naming either make is removed, so the text is corrected
     * even if it was reworded in the admin, and nothing else in it changes.
     *
     * Not reversed on rollback: the makes should not come back.
     */
    public function up(): void
    {
        $page = DB::table('pages')->where('key', 'about')->first(['id', 'content']);

        if (! $page || $page->content === null) {
            return;
        }

        $content = preg_replace(
            '#\s*<li\b[^>]*>(?:(?!</li>).)*?\b(?:Hyundai|Suzuki)\b(?:(?!</li>).)*</li>#is',
            '',
            $page->content
        );

        if ($content !== null && $content !== $page->content) {
            DB::table('pages')->where('id', $page->id)->update(['content' => $content]);
        }
    }

    public function down(): void
    {
        //
    }
};
