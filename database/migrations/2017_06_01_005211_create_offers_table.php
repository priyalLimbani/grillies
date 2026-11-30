<?php
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
class CreateOffersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('offers', function (Blueprint $table) {
            $table->increments('id');
            $table->string('display_name');
            $table->string('deal_type');
            $table->string('offers_detail');
            $table->float('min_spend');
            $table->string('promo_code');
            $table->boolean('pickup');
            $table->integer('delivery');
            $table->boolean('valid_on_all_item');
            $table->timestamp('end_date');
            $table->string('use_type');
            $table->string('limit_per_user')->nullable();
            $table->string('valid_on_category');
            $table->string('valid_on_products');
            $table->string('featured');
            $table->string('times_used');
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
        Schema::dropIfExists('offers');
    }
}
