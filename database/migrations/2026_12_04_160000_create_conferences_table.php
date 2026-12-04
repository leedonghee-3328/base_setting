<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConferencesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('conferences', function (Blueprint $table) {
            $table->id('sid');
            $table->string('code', 20)->unique()->comment('행사코드');
            $table->string('name')->comment('행사명');
            $table->dateTime('event_start')->nullable()->comment('행사 시작');
            $table->dateTime('event_end')->nullable()->comment('행사 종료');
            $table->string('place')->nullable()->comment('장소');
            $table->dateTime('reg_start')->nullable()->comment('사전등록 시작');
            $table->dateTime('reg_end')->nullable()->comment('사전등록 종료');
            $table->char('reg_grace_yn', 1)->default('N')->comment('사전등록 유예 사용');
            $table->dateTime('reg_grace_start')->nullable()->comment('사전등록 유예 시작');
            $table->dateTime('reg_grace_end')->nullable()->comment('사전등록 유예 종료');
            $table->char('abs_yn', 1)->default('N')->comment('초록접수 사용');
            $table->dateTime('abs_start')->nullable()->comment('초록접수 시작');
            $table->dateTime('abs_end')->nullable()->comment('초록접수 종료');
            $table->char('abs_grace_yn', 1)->default('N')->comment('초록접수 유예 사용');
            $table->dateTime('abs_grace_start')->nullable()->comment('초록접수 유예 시작');
            $table->dateTime('abs_grace_end')->nullable()->comment('초록접수 유예 종료');
            $table->char('admin_only', 1)->default('N')->comment('관리자만 접근');
            $table->longText('registration_fields')->nullable()->comment('사전등록 항목');
            $table->timestamps();
        });

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            \Illuminate\Support\Facades\DB::statement("ALTER TABLE conferences comment '학술행사'");
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('conferences');
    }
}
