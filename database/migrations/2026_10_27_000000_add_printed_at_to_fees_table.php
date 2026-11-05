<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPrintedAtToFeesTable extends Migration
{
    public function up()
    {
        if (Schema::hasColumn('fees', 'printed_at')) {
            return;
        }

        Schema::table('fees', function (Blueprint $table) {
            $table->dateTime('printed_at')->nullable()->comment('영수증 출력 시각')->after('print_count');
        });
    }

    public function down()
    {
        if (!Schema::hasColumn('fees', 'printed_at')) {
            return;
        }

        Schema::table('fees', function (Blueprint $table) {
            $table->dropColumn('printed_at');
        });
    }
}
