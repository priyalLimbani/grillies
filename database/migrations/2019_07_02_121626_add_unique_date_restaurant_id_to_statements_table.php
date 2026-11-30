<?php
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
class AddUniqueDateRestaurantIdToStatementsTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::table('statements', function (Blueprint $table) {
      $table->unique(['date', 'restaurant_id'], 'statement_date_restaurant_unique');
    });
  }
  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::table('statements', function (Blueprint $table) {
      $table->dropUnique('statement_date_restaurant_unique');
    });
  }
}
