<?php
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
class CreateStatementsTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('statements', function (Blueprint $table) {
      $table->increments('id');
      $table->unsignedInteger('restaurant_id');
      $table->date('date');
      //onlines orders
      $table->text('providers');
      $table->float('o_wb', 10, 2);
      $table->float('o_total', 10, 2);
      //cash orders from website
      $table->float('c_sd', 10, 2);
      $table->float('c_wb', 10, 2);
      $table->float('c_pos', 10, 2);
      $table->float('c_total', 10, 2);
      //from pending to complete
      $table->float('f_db', 10, 2);
      $table->float('f_dt', 10, 2);
      $table->float('f_ex', 10, 2);
      $table->float('f_ec', 10, 2);
      $table->float('f_total', 10, 2);
      //cash in total
      $table->float('t_cit', 10, 2);
      $table->float('t_short', 10, 2);
      $table->float('t_actual', 10, 2);
      $table->timestamp('added_at')->nullable();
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
    Schema::dropIfExists('statements');
  }
}
