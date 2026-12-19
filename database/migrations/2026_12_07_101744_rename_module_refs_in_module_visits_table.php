<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const string LEGACY_PREFIX = 'filament.admin.pages.';

    private const string PREFIX = 'admin.';

    public function up(): void
    {
        DB::table('module_visits')
            ->where('module_ref', 'like', self::LEGACY_PREFIX.'%')
            ->orderBy('id')
            ->each(function (object $visit): void {
                DB::table('module_visits')->where('id', $visit->id)->update([
                    'module_ref' => self::PREFIX.substr($visit->module_ref, strlen(self::LEGACY_PREFIX)),
                ]);
            });
    }

    public function down(): void
    {
        //
    }
};
