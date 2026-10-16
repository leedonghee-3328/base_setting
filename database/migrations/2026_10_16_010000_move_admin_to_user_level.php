<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MoveAdminToUserLevel extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('user_binfo', 'is_admin')) {
            return;
        }

        DB::table('user_binfo')->where('is_admin', 'Y')->update(['level' => 'M']);

        Schema::table('user_binfo', function (Blueprint $table) {
            $table->dropColumn('is_admin');
        });

        DB::statement("ALTER TABLE `user_binfo` MODIFY `level` VARCHAR(10) NOT NULL COMMENT '회원등급(W:대기자, A:정회원, B:준회원, M:관리자)'");
    }

    public function down()
    {
        if (Schema::hasColumn('user_binfo', 'is_admin')) {
            return;
        }

        Schema::table('user_binfo', function (Blueprint $table) {
            $table->enum('is_admin', ['N', 'Y'])->default('N')->comment('관리자 유무')->after('level');
        });

        DB::table('user_binfo')->update(['is_admin' => 'N']);
        DB::table('user_binfo')->where('level', 'M')->update(['is_admin' => 'Y']);
    }
}
