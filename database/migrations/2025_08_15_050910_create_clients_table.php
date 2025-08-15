<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('name');              // 必須は名前だけでOK（後で列追加）
            $table->string('name_kana')->nullable();   // 五十音用（後で使う想定）
            $table->string('name_ascii')->nullable();  // A〜Z用（後で使う想定）
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index('name');
            $table->index('name_kana');
            $table->index('name_ascii');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
