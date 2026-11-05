<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMobileToMailAddressDetails extends Migration
{
    public function up()
    {
        if (Schema::hasTable('mail_address_details') && !Schema::hasColumn('mail_address_details', 'mobile')) {
            Schema::table('mail_address_details', function (Blueprint $table) {
                $table->string('mobile', 50)->nullable()->after('email');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('mail_address_details', 'mobile')) {
            Schema::table('mail_address_details', function (Blueprint $table) {
                $table->dropColumn('mobile');
            });
        }
    }
}
