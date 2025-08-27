<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rewards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('minigame_id')->constrained('minigames')->onDelete('cascade');
            $table->enum('reward_type', ['account', 'coin', 'item']);
            $table->string('value');   // id acc, số coin, tên item
            $table->decimal('chance', 5, 2); // tỉ lệ %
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
        Schema::dropIfExists('rewards');
    }
};
