<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFeesTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('fees')) {
            return;
        }

        Schema::create('fees', function (Blueprint $table) {
            $table->id('sid');
            $table->unsignedBigInteger('user_sid')->index()->comment('회원 sid');
            $table->string('level', 10)->nullable()->comment('회비 생성 시점의 회원등급');
            $table->unsignedSmallInteger('year')->comment('회비년도');
            $table->string('category', 10)->comment('회비구분');
            $table->unsignedInteger('price')->default(0)->comment('회비금액');
            $table->string('payment_method', 10)->nullable()->comment('결제방법');
            $table->string('payment_status', 10)->default('N')->comment('결제상태');
            $table->dateTime('payment_date')->nullable()->comment('결제완료일');
            $table->string('depositor')->nullable()->comment('입금자명');
            $table->date('deposit_date')->nullable()->comment('입금예정일');
            $table->text('memo')->nullable()->comment('메모');
            $table->date('sDate')->nullable()->comment('자격 시작일');
            $table->date('eDate')->nullable()->comment('자격 종료일');
            $table->date('deadline')->nullable()->comment('납부 마감일');
            $table->string('tid', 100)->nullable()->index()->comment('거래번호');
            $table->string('resultCode', 20)->nullable()->comment('카드결제 결과코드');
            $table->string('resultMsg')->nullable()->comment('카드결제 결과메세지');
            $table->unsignedInteger('TotPrice')->nullable()->comment('결제금액');
            $table->string('MOID', 100)->nullable()->comment('카드결제 주문번호');
            $table->unsignedInteger('print_count')->default(0)->comment('프린트 횟수');
            $table->enum('del', ['Y', 'N'])->default('N')->comment('삭제여부');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('fees');
    }
}
