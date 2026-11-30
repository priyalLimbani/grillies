<?php
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
class CreateVendorRestaurantsTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('vendor_restaurants', function (Blueprint $table) {
      $table->increments('id');
      $table->unsignedInteger('restaurant_id');
      $table->unsignedInteger('vendor_id');
      $table->timestamps();
      $table->unique(['restaurant_id', 'vendor_id']);
    });
  }
  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::dropIfExists('vendor_restaurants');
  }
}
