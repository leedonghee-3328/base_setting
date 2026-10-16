<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateUserOutTable extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('user_binfo', 'out_at')) {
            DB::statement("ALTER TABLE `user_binfo` ADD `out_at` TIMESTAMP NULL DEFAULT NULL COMMENT '탈퇴 신청일'");
        }

        if (Schema::hasTable('user_out')) {
            return;
        }

        Schema::create('user_out', function (Blueprint $table) {
            $table->id('sid');
            $table->unsignedBigInteger('user_sid')->nullable()->comment('user_binfo.sid');
            $table->string('uid')->nullable();
            $table->string('name_kr')->nullable();
            $table->string('name_eng')->nullable();
            $table->string('email')->nullable();
            $table->string('gubun', 10)->nullable();
            $table->string('company_name')->nullable();
            $table->timestamp('requested_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->char('by_admin', 1)->default('N');
            $table->timestamps();
        });

        $this->copyMembers();
    }

    public function down()
    {
        Schema::dropIfExists('user_out');
    }

    private function copyMembers(): void
    {
        $now = date('Y-m-d H:i:s');
        $rows = DB::table('user_binfo')->where(function ($query) {
            $query->whereNotNull('out_at')->orWhereNotNull('deleted_at');
        })->get();

        foreach ($rows as $row) {
            $completed = !empty($row->deleted_at);
            DB::table('user_out')->insert([
                'user_sid' => $row->sid,
                'uid' => $row->uid,
                'name_kr' => $row->name_kr,
                'name_eng' => $row->name_eng ?? null,
                'email' => $row->email ?? null,
                'gubun' => $row->gubun ?? null,
                'company_name' => $row->company_name ?? null,
                'requested_at' => $row->out_at ?: ($row->deleted_at ?: $now),
                'completed_at' => $completed ? $row->deleted_at : null,
                'by_admin' => ($completed && empty($row->out_at)) ? 'Y' : 'N',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        DB::table('user_binfo')->whereNotNull('deleted_at')->delete();
    }
}
