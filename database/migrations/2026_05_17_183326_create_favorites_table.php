<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFavoritesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
   public function up()
{
    Schema::create('favorites', function (Blueprint $table) {

        $table->id();

        /*
        |--------------------------------------------------------------------------
        | USER
        |--------------------------------------------------------------------------
        */

        $table->unsignedBigInteger('user_id');

        /*
        |--------------------------------------------------------------------------
        | LOCAL BOOK
        |--------------------------------------------------------------------------
        */

        $table->unsignedBigInteger('book_id')
              ->nullable();

        /*
        |--------------------------------------------------------------------------
        | API BOOK DATA
        |--------------------------------------------------------------------------
        */

        $table->string('api_title')
              ->nullable();

        $table->string('api_author')
              ->nullable();

        $table->text('api_cover')
              ->nullable();

        $table->text('api_link')
              ->nullable();

        /*
        |--------------------------------------------------------------------------
        | SOURCE
        |--------------------------------------------------------------------------
        */

        $table->boolean('is_api')
              ->default(false);

        $table->timestamps();

    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('favorites');
    }
}
