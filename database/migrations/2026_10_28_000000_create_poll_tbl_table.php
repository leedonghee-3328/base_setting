<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreatePollTblTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('poll_tbl')) {
            return;
        }

        Schema::create('poll_tbl', function (Blueprint $table) {
            $table->increments('sid');
            $table->string('hos_name', 255)->nullable();
            $table->string('info01', 20)->nullable();
            $table->string('info02', 20)->nullable();
            $table->string('info03', 20)->nullable();
            $table->string('info04', 20)->nullable();
            $table->string('info05', 20)->nullable();
            $table->string('info06', 20)->nullable();
            $table->string('info07', 20)->nullable();
            $table->string('info08_1', 20)->nullable();
            $table->string('info08_2', 20)->nullable();
            $table->string('info08_3', 20)->nullable();
            $table->string('info08_4', 20)->nullable();
            $table->string('info08_5', 20)->nullable();
            $table->string('info08_6', 20)->nullable();
            $table->string('info08_7', 20)->nullable();
            $table->string('info08_8', 20)->nullable();
            $table->string('info08_9', 20)->nullable();
            $table->string('info08_10', 20)->nullable();
            $table->string('info08_10_etc', 255)->nullable();
            $table->string('info09', 20)->nullable();
            $table->string('info09_1', 20)->nullable();
            $table->string('info10', 20)->nullable();
            $table->string('info10_1', 20)->nullable();
            $table->string('info11', 20)->nullable();
            $table->string('info11_1', 20)->nullable();
            $table->string('info12_1', 20)->nullable();
            $table->string('info12_2', 20)->nullable();
            $table->string('info12_3', 20)->nullable();
            $table->string('info12_4', 20)->nullable();
            $table->string('info12_5', 20)->nullable();
            $table->string('info12_5_etc', 255)->nullable();
            $table->string('info13', 20)->nullable();
            $table->string('info14', 20)->nullable();
            $table->string('info15_1', 20)->nullable();
            $table->string('info15_2', 20)->nullable();
            $table->string('info15_3', 20)->nullable();
            $table->string('info15_4', 20)->nullable();
            $table->string('info15_5', 20)->nullable();
            $table->string('info15_5_etc', 255)->nullable();
            $table->unsignedInteger('signdate')->default(0);
        });

        $this->importDump();
    }

    public function down()
    {
        Schema::dropIfExists('poll_tbl');
    }

    private function importDump()
    {
        $path = public_path('poll/poll_tbl.sql');
        $sql = file_get_contents($path);
        $sql = str_replace('`live_100326`', '`poll_tbl`', $sql);

        if (!preg_match('/INSERT INTO `poll_tbl`[\s\S]+?\);/', $sql, $match)) {
            throw new RuntimeException('poll_tbl.sql 에서 INSERT 문을 찾지 못했습니다.');
        }

        DB::unprepared($match[0]);
    }
}
