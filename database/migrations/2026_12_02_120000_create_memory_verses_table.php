<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('memory_verses', function (Blueprint $table) {
            $table->id();
            $table->string('verse_ref');
            $table->date('clean_on')->nullable();
            $table->string('translation');
            $table->unsignedInteger('attempts')->default(0);
            $table->boolean('clean')->default(false);
            $table->string('pack_name');
            $table->text('stumble')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('memory_verses');
    }
};
