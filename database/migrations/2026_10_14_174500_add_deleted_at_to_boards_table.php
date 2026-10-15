<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddDeletedAtToBoardsTable extends Migration
{
    public function up()
    {
        Schema::table('boards', function (Blueprint $table) {
            $table->timestamp('deleted_at')->nullable()->comment('삭제 시각. null이면 목록에 표시');
        });

        DB::statement("ALTER TABLE `boards` MODIFY `event_sDate` VARCHAR(255) NULL DEFAULT NULL COMMENT '행사 시작일. 웹진은 선택 년도를 YYYY-01-01로 저장' COLLATE 'utf8mb4_unicode_ci'");
    }

    public function down()
    {
        Schema::table('boards', function (Blueprint $table) {
            $table->dropColumn('deleted_at');
        });

        DB::statement("ALTER TABLE `boards` MODIFY `event_sDate` VARCHAR(255) NULL DEFAULT NULL COMMENT '행사 시작일' COLLATE 'utf8mb4_unicode_ci'");
    }
}
