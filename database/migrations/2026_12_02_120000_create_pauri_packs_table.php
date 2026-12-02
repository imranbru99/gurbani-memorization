<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pauri_packs', function (Blueprint $table) {
            $table->id();
            $table->string('bani_part');
            $table->date('clean_on')->nullable();
            $table->string('listener_name');
            $table->unsignedInteger('pauris')->default(0);
            $table->boolean('clean')->default(false);
            $table->unsignedInteger('attempts')->default(0);
            $table->text('stumble')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pauri_packs');
    }
};
