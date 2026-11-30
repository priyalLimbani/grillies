<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSlabEventsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('slab_events', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('slab_id');
            $table->string('event_id')->nullable();
            $table->string('title');
            $table->string('start');
            $table->string('end');
            $table->string('allDay');
            $table->timestamp('mysqlstartdate')->nullable();
            $table->timestamp('mysqlenddate')->nullable();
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
        Schema::dropIfExists('slab_events');
    }
}
