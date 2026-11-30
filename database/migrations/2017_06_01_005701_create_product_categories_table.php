<?php
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
class CreateProductCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_categories', function (Blueprint $table) {
            $table->increments('id');
            $table->string('category_name');
            $table->string('actual_name');  
            $table->boolean('hasBun');
            $table->boolean('hasBurritoTortilla');
            $table->boolean('hasTacoTortilla');
            $table->boolean('hasFilling');
            $table->boolean('hasSize');
            $table->boolean('hasPieces');
            $table->boolean('hasproteins');
            $table->boolean('hasDippingSauce');
            $table->boolean('hasType');
            $table->boolean('hasCheese');
            $table->boolean('hasVeggies');
            $table->boolean('hasSauce');
            $table->boolean('hasGrillSauce');
            $table->boolean('hasBeans');
            $table->boolean('hasSalsa');
            $table->boolean('hasCombo');
            $table->boolean('hasFruitToppings');
            $table->boolean('hasIceCream');
            $table->boolean('active')->default('1');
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
        Schema::dropIfExists('product_categories');
    }
}
