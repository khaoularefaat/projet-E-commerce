<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('products', function (Blueprint $table) {
        $table->unsignedBigInteger('categorie_id')->after('id'); 
        $table->foreign('categorie_id')->references('id')->on('categories')->onDelete('cascade');
    });
}

public function down()
{
    Schema::table('products', function (Blueprint $table) {
        $table->dropForeign(['categorie_id']);
        $table->dropColumn('categorie_id');
    });
}
};
