<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConferenceAbstractsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('conference_abstracts', function (Blueprint $table) {
            $table->id('sid');
            $table->unsignedBigInteger('conference_sid')->index()->comment('conferences.sid');
            $table->char('submit_status', 1)->default('W')->comment('작성 상태');
            $table->string('present_type', 10)->nullable()->comment('발표 형태');
            $table->string('subject')->nullable()->comment('초록제목');
            $table->string('presenter_name')->nullable()->comment('접수자');
            $table->string('presenter_org')->nullable()->comment('접수자 소속');
            $table->string('presenter_email')->nullable()->comment('접수자 이메일');
            $table->string('presenter_phone')->nullable()->comment('접수자 연락처');
            $table->string('corresponding_name')->nullable()->comment('교신저자');
            $table->string('corresponding_org')->nullable()->comment('교신저자 소속');
            $table->string('corresponding_email')->nullable()->comment('교신저자 이메일');
            $table->string('corresponding_phone')->nullable()->comment('교신저자 연락처');
            $table->longText('content1')->nullable()->comment('목적');
            $table->longText('content2')->nullable()->comment('방법');
            $table->longText('content3')->nullable()->comment('결과');
            $table->longText('content4')->nullable()->comment('결론');
            $table->longText('affiliations')->nullable()->comment('소속 목록');
            $table->longText('authors')->nullable()->comment('저자 목록');
            $table->string('password')->nullable()->comment('조회 비밀번호');
            $table->string('receipt_no')->nullable()->index()->comment('접수번호');
            $table->text('memo')->nullable()->comment('메모');
            $table->timestamps();
        });

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            \Illuminate\Support\Facades\DB::statement("ALTER TABLE conference_abstracts comment '학술행사 초록접수'");
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('conference_abstracts');
    }
}
