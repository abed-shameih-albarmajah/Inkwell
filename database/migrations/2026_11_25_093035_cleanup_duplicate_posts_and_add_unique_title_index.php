<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The exact post IDs approved for deletion.
     * ID 5 (hiiiii, with image) is intentionally absent — it must be retained.
     */
    private const IDS_TO_DELETE = [6, 8, 9, 10, 11, 12, 13, 14];

    /**
     * The post ID that must be present and untouched after the migration.
     */
    private const ID_TO_RETAIN = 5;

    public function up(): void
    {
        // ----------------------------------------------------------------
        // Step 1: Verify the retained post exists — only when the duplicate
        //         data we are cleaning up is actually present. On a fresh
        //         database (e.g. test environments) this whole block is a
        //         safe no-op because there are no duplicates to clean up.
        // ----------------------------------------------------------------
        $duplicatesExist = ! empty(DB::select(
            'SELECT title FROM posts GROUP BY title HAVING COUNT(*) > 1'
        ));

        if ($duplicatesExist) {
            $retained = DB::table('posts')->where('id', self::ID_TO_RETAIN)->first();

            if (! $retained) {
                throw new \RuntimeException(
                    'Migration aborted: post ID ' . self::ID_TO_RETAIN . ' was not found. '
                    . 'The retained record must exist before cleanup can proceed.'
                );
            }

            // ----------------------------------------------------------------
            // Step 2: Verify none of the IDs to delete have acquired images.
            // ----------------------------------------------------------------
            $withImages = DB::table('posts')
                ->whereIn('id', self::IDS_TO_DELETE)
                ->whereNotNull('image')
                ->pluck('id')
                ->all();

            if (! empty($withImages)) {
                throw new \RuntimeException(
                    'Migration aborted: the following post IDs were approved for deletion '
                    . 'but now have images: [' . implode(', ', $withImages) . ']. '
                    . 'Review these records before proceeding.'
                );
            }

            // ----------------------------------------------------------------
            // Step 3: Warn about any approved IDs already absent from the DB.
            // ----------------------------------------------------------------
            $found   = DB::table('posts')->whereIn('id', self::IDS_TO_DELETE)->pluck('id')->all();
            $missing = array_diff(self::IDS_TO_DELETE, $found);

            if (! empty($missing)) {
                Log::warning(
                    'Cleanup migration: the following IDs were already absent: ['
                    . implode(', ', $missing) . ']. Continuing.'
                );
            }

            // ----------------------------------------------------------------
            // Step 4: Delete the approved records.
            // ----------------------------------------------------------------
            DB::table('posts')
                ->whereIn('id', self::IDS_TO_DELETE)
                ->delete();

            // ----------------------------------------------------------------
            // Step 5: Verify no duplicates remain.
            // ----------------------------------------------------------------
            $remaining = DB::select(
                'SELECT title, COUNT(*) as cnt FROM posts GROUP BY title HAVING cnt > 1'
            );

            if (! empty($remaining)) {
                $titles = implode(', ', array_map(fn ($r) => '"' . $r->title . '"', $remaining));

                throw new \RuntimeException(
                    'Migration aborted: duplicate titles still exist after cleanup: '
                    . $titles . '. Resolve these manually before the unique index can be added.'
                );
            }
        }

        // ----------------------------------------------------------------
        // Step 6: Add the unique index — always, whether we cleaned up
        //         duplicates or started from a fresh database.
        // ----------------------------------------------------------------
        Schema::table('posts', function (Blueprint $table) {
            $table->unique('title', 'posts_title_unique');
        });
    }

    public function down(): void
    {
        // Remove the unique index only — deleted records are not restored.
        Schema::table('posts', function (Blueprint $table) {
            $table->dropUnique('posts_title_unique');
        });
    }
};
