<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRoleToUsersTable extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['admin', 'guru', 'murid'])->default('guru')->after('email');
            }
            if (!Schema::hasColumn('users', 'nip')) {
                $table->string('nip')->nullable()->after('role');
            }
            if (!Schema::hasColumn('users', 'nisn')) {
                $table->string('nisn')->nullable()->after('nip');
            }
            if (!Schema::hasColumn('users', 'jabatan')) {
                $table->string('jabatan')->nullable()->after('nisn');
            }
            if (!Schema::hasColumn('users', 'foto')) {
                $table->string('foto')->nullable()->after('jabatan');
            }
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('foto');
            }
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $cols = array_filter(['role', 'nip', 'nisn', 'jabatan', 'foto', 'is_active'], function ($col) {
                return Schema::hasColumn('users', $col);
            });
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
}
