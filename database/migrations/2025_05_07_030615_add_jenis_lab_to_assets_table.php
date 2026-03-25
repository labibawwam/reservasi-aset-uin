<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddJenisLabToAssetsTable extends Migration
{
    /**
     * Menjalankan migrasi untuk menambahkan kolom jenis_lab.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->string('jenis_lab')->nullable()->after('status');
        });
    }

    /**
     * Membatalkan migrasi yang menambahkan kolom jenis_lab.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropColumn('jenis_lab');
        });
    }
}
