<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHospitalsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('hospitals')) {
            return;
        }

        Schema::create('hospitals', function (Blueprint $table) {
            $table->id('sid');
            $table->string('name')->comment('병원명');
            $table->string('email')->nullable()->comment('대표 이메일');
            $table->string('zipcode', 10)->nullable()->comment('우편번호');
            $table->string('address')->comment('병원주소');
            $table->string('tel', 30)->comment('대표전화');
            $table->string('office_tel', 30)->nullable()->comment('의국전화');
            $table->string('secretary_tel', 30)->nullable()->comment('비서전화');
            $table->string('clinic_tel', 30)->nullable()->comment('외래전화');
            $table->string('fax', 30)->nullable()->comment('팩스');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('hospitals');
    }
}
