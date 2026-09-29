<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_binfo', function (Blueprint $table) {
            $table->id('sid');
            $table->string('uid')->comment('ID');
            $table->string('password')->comment('비밀번호');
            $table->string('level', 10)->comment('회원등급');
            $table->string('email')->comment('이메일');
            $table->string('name_kr')->comment('이름');
            $table->string('license_number')->nullable()->comment('면허번호');
            $table->enum('is_admin', ['N', 'Y'])->default('N')->comment('관리자 유무');
            $table->timestamps();
            $table->timestamp('password_at')->nullable()->comment('비밀번호 변경 시간');
            $table->softDeletes();
        });

        \App\Models\User::create([
            'uid' => 'webmaster',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'level' => '1',
            'email' => 'admin@example.com',
            'name_kr' => '관리자',
            'license_number' => '000000',
            'is_admin' => 'Y',
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('user_binfo');
    }
}
