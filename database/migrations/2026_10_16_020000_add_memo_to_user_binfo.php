<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMemoToUserBinfo extends Migration
{
    public function up()
    {
        if (Schema::hasColumn('user_binfo', 'memo')) {
            return;
        }

        Schema::table('user_binfo', function (Blueprint $table) {
            $table->text('memo')->nullable()->comment('관리자 메모')->after('confirm_yn');
        });
    }

    public function down()
    {
        if (!Schema::hasColumn('user_binfo', 'memo')) {
            return;
        }

        Schema::table('user_binfo', function (Blueprint $table) {
            $table->dropColumn('memo');
        });
    }
}
