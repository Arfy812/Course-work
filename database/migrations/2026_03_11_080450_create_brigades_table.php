<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('brigades', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->json('members');
            $table->string('contacts');
            $table->string('qualification');
            $table->string('specialization');
            $table->enum('status', ['free', 'busy', 'on_way', 'on_site'])->default('free');
            $table->string('location')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('brigades');
    }
};
