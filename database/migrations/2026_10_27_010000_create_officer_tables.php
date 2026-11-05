<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOfficerTables extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('officer_groups')) {
            Schema::create('officer_groups', function (Blueprint $table) {
                $table->id('sid');
                $table->string('kind', 1)->index()->comment('E 임원진, C 위원회');
                $table->string('name', 100)->comment('명칭');
                $table->string('open_yn', 1)->default('Y')->comment('공개 Y, 비공개 N');
                $table->string('space_yn', 1)->default('N')->comment('위원회 공간 사용 Y, 미사용 N');
                $table->unsignedInteger('sort')->default(0)->comment('노출 순서');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('officer_positions')) {
            Schema::create('officer_positions', function (Blueprint $table) {
                $table->id('sid');
                $table->unsignedBigInteger('group_sid')->index()->comment('임원 그룹 sid');
                $table->string('name', 100)->comment('직책');
                $table->unsignedTinyInteger('level')->default(3)->comment('레벨 1, 2, 3');
                $table->unsignedInteger('sort')->default(0)->comment('정렬');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('officer_members')) {
            Schema::create('officer_members', function (Blueprint $table) {
                $table->id('sid');
                $table->unsignedBigInteger('group_sid')->index()->comment('임원 그룹 sid');
                $table->unsignedBigInteger('user_sid')->nullable()->index()->comment('회원 sid');
                $table->string('uid')->nullable()->comment('아이디');
                $table->string('license_number')->nullable()->comment('의사면허번호');
                $table->string('name_kr')->nullable()->comment('성명');
                $table->string('position')->nullable()->comment('직책');
                $table->string('company')->nullable()->comment('소속');
                $table->string('photo_path')->nullable()->comment('사진 경로');
                $table->string('photo_name')->nullable()->comment('사진 원본 파일명');
                $table->unsignedInteger('sort')->default(0)->comment('노출 순서');
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('officer_members');
        Schema::dropIfExists('officer_positions');
        Schema::dropIfExists('officer_groups');
    }
}
