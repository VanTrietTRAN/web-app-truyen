<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_settings', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // FK to users.id
            $table->string('background_color', 7)->default('#ffffff'); // Default white
            $table->string('text_color', 7)->default('#000000'); // Default black
            $table->string('font_family', 50)->default('Arial'); // Default Arial
            $table->integer('font_size')->default(16); // Default 16px
            $table->integer('line_height')->default(150); // Default 150%
            $table->timestamps(); // created_at, updated_at
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('user_settings');
    }
}
