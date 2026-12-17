<?php

use App\Support\ImageInfo;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Save the stored file's details on upload, instead of reading every file on each page load.
     */
    public function up(): void
    {
        Schema::table('photos', function (Blueprint $table) {
            $table->unsignedInteger('stored_size')->nullable()->after('original_height');
            $table->string('stored_type')->nullable()->after('stored_size');
            $table->unsignedSmallInteger('stored_width')->nullable()->after('stored_type');
            $table->unsignedSmallInteger('stored_height')->nullable()->after('stored_width');
        });

        // Fill them in for photos uploaded before this migration.
        foreach (DB::table('photos')->whereNotNull('image')->get() as $photo) {
            rescue(fn () => DB::table('photos')->where('id', $photo->id)->update(
                collect(ImageInfo::ofStored($photo->image))->mapWithKeys(fn ($value, $key) => ["stored_{$key}" => $value])->all(),
            ), report: false);
        }
    }

    public function down(): void
    {
        Schema::table('photos', function (Blueprint $table) {
            $table->dropColumn(['stored_size', 'stored_type', 'stored_width', 'stored_height']);
        });
    }
};
