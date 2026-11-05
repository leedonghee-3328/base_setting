<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKcpLogsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('kcp_logs')) {
            return;
        }

        Schema::create('kcp_logs', function (Blueprint $table) {
            $table->id('sid');
            $table->unsignedBigInteger('user_sid')->nullable()->index()->comment('회원 sid');
            $table->string('ordr_idxx', 100)->nullable()->index()->comment('주문번호');
            $table->text('fee_sids')->nullable()->comment('회비 sid');
            $table->unsignedInteger('amount')->nullable()->comment('결제금액');
            $table->string('step', 20)->comment('trade, approve, paid, fail');
            $table->string('res_cd', 20)->nullable()->comment('KCP 결과코드');
            $table->string('res_msg')->nullable()->comment('KCP 결과메시지');
            $table->string('tno', 100)->nullable()->index()->comment('KCP 거래번호');
            $table->text('message')->nullable()->comment('처리 메시지');
            $table->json('response')->nullable()->comment('KCP 응답');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('kcp_logs');
    }
}
