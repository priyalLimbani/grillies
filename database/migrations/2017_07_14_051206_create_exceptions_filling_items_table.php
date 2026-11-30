<?php
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
class CreateExceptionsFillingItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('exceptions_filling_items', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('item_id');
            $table->integer('has_filling')->nullable();
            $table->integer('has_cheese')->nullable();
            $table->integer('has_size')->nullable();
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
        Schema::dropIfExists('exceptions_filling_items');
    }
}
