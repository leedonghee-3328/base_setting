<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConferenceTables extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('conferences')) {
            Schema::create('conferences', function (Blueprint $table) {
                $table->id('sid');
                $table->string('code', 20)->unique()->comment('행사코드');
                $table->string('name', 200)->comment('행사명');
                $table->dateTime('event_start')->nullable()->comment('행사 시작');
                $table->dateTime('event_end')->nullable()->comment('행사 종료');
                $table->string('place')->nullable()->comment('장소');
                $table->dateTime('reg_start')->nullable()->comment('사전등록 시작');
                $table->dateTime('reg_end')->nullable()->comment('사전등록 종료');
                $table->string('reg_grace_yn', 1)->default('N')->comment('사전등록 유예 사용');
                $table->dateTime('reg_grace_start')->nullable()->comment('사전등록 유예 시작');
                $table->dateTime('reg_grace_end')->nullable()->comment('사전등록 유예 종료');
                $table->string('abs_yn', 1)->default('N')->comment('초록접수 사용');
                $table->dateTime('abs_start')->nullable()->comment('초록접수 시작');
                $table->dateTime('abs_end')->nullable()->comment('초록접수 종료');
                $table->string('abs_grace_yn', 1)->default('N')->comment('초록접수 유예 사용');
                $table->dateTime('abs_grace_start')->nullable()->comment('초록접수 유예 시작');
                $table->dateTime('abs_grace_end')->nullable()->comment('초록접수 유예 종료');
                $table->string('admin_only', 1)->default('N')->comment('등록페이지 관리자만 접근');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('conference_entries')) {
            Schema::create('conference_entries', function (Blueprint $table) {
                $table->id('sid');
                $table->unsignedBigInteger('conference_sid')->index()->comment('행사 sid');
                $table->string('kind', 1)->comment('R 사전등록, A 초록접수');
                $table->string('receipt_no', 30)->comment('접수번호');
                $table->string('member_type', 10)->nullable()->comment('회원구분');
                $table->string('category', 10)->nullable()->comment('등록구분');
                $table->string('certified_yn', 1)->default('N')->comment('회원인증');
                $table->unsignedBigInteger('user_sid')->nullable()->index()->comment('회원 sid');
                $table->string('uid')->nullable()->comment('아이디');
                $table->string('license_number')->nullable()->comment('면허번호');
                $table->string('name_kr')->nullable()->comment('이름');
                $table->string('company')->nullable()->comment('소속');
                $table->string('phone')->nullable()->comment('휴대폰번호');
                $table->unsignedInteger('amount')->default(0)->comment('총금액');
                $table->string('payment_method', 10)->nullable()->comment('결제수단');
                $table->string('payment_status', 10)->default('N')->comment('결제상태');
                $table->string('depositor')->nullable()->comment('입금자명');
                $table->date('deposit_due')->nullable()->comment('송금 예정일');
                $table->dateTime('paid_at')->nullable()->comment('결제완료일');
                $table->string('tid', 100)->nullable()->comment('KCP 거래번호');
                $table->text('memo')->nullable()->comment('메모');
                $table->timestamps();

                $table->unique(['conference_sid', 'kind', 'receipt_no'], 'conference_entry_receipt_unique');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('conference_entries');
        Schema::dropIfExists('conferences');
    }
}
