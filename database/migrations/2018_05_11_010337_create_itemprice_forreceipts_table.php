<?php
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
class CreateItempriceForreceiptsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('itemprice_forreceipts', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('order_id');
            $table->string('type');
            $table->integer('type_id');
            $table->float('price', 8, 2);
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
        Schema::dropIfExists('itemprice_forreceipts');
    }
}
