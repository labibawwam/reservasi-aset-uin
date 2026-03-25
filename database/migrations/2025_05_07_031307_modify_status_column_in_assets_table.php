<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyStatusColumnInAssetsTable extends Migration
{
    /**
     * Menjalankan migrasi untuk menambahkan nilai default pada kolom status.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->string('status')->default('tersedia')->change();
        });
    }

    /**
     * Membatalkan migrasi perubahan default pada kolom status.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->string('status')->nullable()->change();
        });
    }
}
