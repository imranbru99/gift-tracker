<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gift_ideas', function (Blueprint $table) {
            $table->id();
            $table->string('person');
            $table->string('occasion');
            $table->string('idea');
            $table->boolean('bought')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gift_ideas');
    }
};
