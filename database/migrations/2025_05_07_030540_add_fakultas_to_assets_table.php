<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFakultasToAssetsTable extends Migration
{
    /**
     * Menjalankan migrasi untuk menambahkan kolom fakultas.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->string('fakultas')->nullable()->after('status');
        });
    }

    /**
     * Membatalkan migrasi yang menambahkan kolom fakultas.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropColumn('fakultas');
        });
    }
}
