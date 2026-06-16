<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddApiFieldsToFavoritesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
   public function up()
{
    Schema::table('favorites', function (Blueprint $table) {

        $table->string('api_title')->nullable();

        $table->string('api_author')->nullable();

        $table->text('api_cover')->nullable();

        $table->text('api_link')->nullable();

        $table->boolean('is_api')->default(false);

    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('favorites', function (Blueprint $table) {
            //
        });
    }
}
