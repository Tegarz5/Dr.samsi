<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DropUnusedColumnsFromNilaiAndEvaluasi extends Migration
{
    public function up()
    {
        if (Schema::hasTable('nilai')) {
            $this->dropForeignKeyIfExists('nilai', 'verified_by');

            $colsToDrop = array_values(array_filter(
                ['status', 'verified_by', 'verified_at'],
                fn($col) => Schema::hasColumn('nilai', $col)
            ));

            if (!empty($colsToDrop)) {
                Schema::table('nilai', function (Blueprint $table) use ($colsToDrop) {
                    $table->dropColumn($colsToDrop);
                });
            }
        }

        if (Schema::hasTable('evaluasi')) {
            $this->dropForeignKeyIfExists('evaluasi', 'diproses_oleh');

            $colsToDrop = array_values(array_filter(
                ['catatan_admin', 'diproses_oleh', 'diproses_at'],
                fn($col) => Schema::hasColumn('evaluasi', $col)
            ));

            if (!empty($colsToDrop)) {
                Schema::table('evaluasi', function (Blueprint $table) use ($colsToDrop) {
                    $table->dropColumn($colsToDrop);
                });
            }
        }
    }

    public function down()
    {
        if (Schema::hasTable('nilai')) {
            Schema::table('nilai', function (Blueprint $table) {
                if (!Schema::hasColumn('nilai', 'status')) {
                    $table->enum('status', ['menunggu', 'terverifikasi', 'ditolak'])->default('menunggu')->after('catatan');
                }
                if (!Schema::hasColumn('nilai', 'verified_by')) {
                    $table->foreignId('verified_by')->nullable()->after('status');
                }
                if (!Schema::hasColumn('nilai', 'verified_at')) {
                    $table->timestamp('verified_at')->nullable()->after('verified_by');
                }
            });
        }

        if (Schema::hasTable('evaluasi')) {
            Schema::table('evaluasi', function (Blueprint $table) {
                if (!Schema::hasColumn('evaluasi', 'catatan_admin')) {
                    $table->text('catatan_admin')->nullable()->after('status');
                }
                if (!Schema::hasColumn('evaluasi', 'diproses_oleh')) {
                    $table->foreignId('diproses_oleh')->nullable()->constrained('users')->nullOnDelete()->after('catatan_admin');
                }
                if (!Schema::hasColumn('evaluasi', 'diproses_at')) {
                    $table->timestamp('diproses_at')->nullable()->after('diproses_oleh');
                }
            });
        }
    }

    private function dropForeignKeyIfExists(string $table, string $column): void
    {
        $fks = DB::select(
            "SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ? AND REFERENCED_TABLE_NAME IS NOT NULL",
            [$table, $column]
        );

        foreach ($fks as $fk) {
            DB::statement("ALTER TABLE `{$table}` DROP FOREIGN KEY `{$fk->CONSTRAINT_NAME}`");
        }
    }
}
