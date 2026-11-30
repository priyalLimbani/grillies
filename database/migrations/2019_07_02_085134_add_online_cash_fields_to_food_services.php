<?php
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
class AddOnlineCashFieldsToFoodServices extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::table('food_services', function (Blueprint $table) {
      $table->boolean('online')->default(false);
      $table->boolean('cash')->default(false);
    });
  }
  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::table('food_services', function (Blueprint $table) {
      $table->dropColumn('online');
      $table->dropColumn('cash');
    });
  }
}
