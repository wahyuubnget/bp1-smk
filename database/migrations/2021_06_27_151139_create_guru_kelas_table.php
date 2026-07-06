<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGuruKelasTable extends Migration
{
    
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('guru_kelas', function (Blueprint $table) {
            $table->unsignedInteger('guru_id')->constrained('gurus')->onDelete('cascade');
            $table->unsignedInteger('kelas_id')->constrained('kelas')->onDelete('cascade');
            $table->unsignedInteger('mapel_id')->nullable();

            $table->primary(['guru_id','kelas_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('guru_kelas');
    }
}
