<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBoardHitLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('board_hit_logs', function (Blueprint $table) {
            $table->id('sid');
            $table->bigInteger('b_sid')->index()->unsigned()->default(0)->comment('boards.sid');
            $table->bigInteger('u_sid')->index()->unsigned()->default(0)->comment('users.sid');
            $table->string('ip')->comment('접속 ip');
            $table->timestamps();
        });

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            \Illuminate\Support\Facades\DB::statement("ALTER TABLE board_hit_logs comment '게시판 조회 로그'");
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('board_hit_logs');
    }
}
