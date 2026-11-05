<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPrintedDatesToFeesTable extends Migration
{
    public function up()
    {
        if (Schema::hasColumn('fees', 'printed_dates')) {
            return;
        }

        Schema::table('fees', function (Blueprint $table) {
            $table->text('printed_dates')->nullable()->comment('영수증 출력일 목록')->after('printed_at');
        });
    }

    public function down()
    {
        if (!Schema::hasColumn('fees', 'printed_dates')) {
            return;
        }

        Schema::table('fees', function (Blueprint $table) {
            $table->dropColumn('printed_dates');
        });
    }
}
