<?php
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
class CreateVendorItemsTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('vendor_items', function (Blueprint $table) {
      $table->increments('id');
      $table->unsignedInteger('vendor_id');
      $table->string('name', 100);
      $table->string('unit', 20);
      $table->decimal('avg_price', 10, 2)->default(0);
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
    Schema::dropIfExists('vendor_items');
  }
}
