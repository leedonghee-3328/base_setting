<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConferenceRegistrationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('conference_registrations', function (Blueprint $table) {
            $table->id('sid');
            $table->unsignedBigInteger('conference_sid')->index()->comment('conferences.sid');
            $table->char('submit_status', 1)->default('W')->comment('작성 상태');
            $table->string('member_type', 10)->nullable()->comment('회원구분');
            $table->string('category', 10)->nullable()->comment('등록구분');
            $table->unsignedBigInteger('user_sid')->nullable()->index()->comment('users.sid');
            $table->string('uid')->nullable()->comment('회원 아이디');
            $table->string('name_kr')->nullable()->comment('이름');
            $table->string('company')->nullable()->comment('소속');
            $table->string('email')->nullable()->comment('이메일');
            $table->string('phone')->nullable()->comment('휴대폰번호');
            $table->char('certified_yn', 1)->default('N')->comment('회원인증');
            $table->char('fee_paid_yn', 1)->nullable()->comment('회비 납부');
            $table->char('license_none', 1)->default('N')->comment('면허번호 없음');
            $table->string('license_number')->nullable()->comment('면허번호');
            $table->char('lunch', 1)->nullable()->comment('점심식사');
            $table->unsignedInteger('amount')->default(0)->comment('등록비');
            $table->char('payment_method', 1)->nullable()->comment('결제수단');
            $table->char('payment_status', 1)->nullable()->comment('결제상태');
            $table->dateTime('paid_at')->nullable()->comment('결제완료일');
            $table->string('depositor')->nullable()->comment('입금자명');
            $table->date('deposit_due')->nullable()->comment('송금 예정일');
            $table->string('receipt_no')->nullable()->index()->comment('접수번호');
            $table->string('tid')->nullable()->comment('결제 거래번호');
            $table->text('memo')->nullable()->comment('메모');
            $table->timestamps();
        });

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            \Illuminate\Support\Facades\DB::statement("ALTER TABLE conference_registrations comment '학술행사 사전등록'");
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('conference_registrations');
    }
}
