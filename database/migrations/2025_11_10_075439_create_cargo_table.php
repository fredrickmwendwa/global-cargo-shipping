<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCargoTable extends Migration
{
    public function up()
    {
        Schema::create('cargo', function (Blueprint $table) {
            $table->id();
            $table->text('description')->nullable();
            $table->decimal('weight', 10, 2)->default(0); // kg or tonnes - enforce >0 in validation
            $table->decimal('volume', 10, 2)->nullable();
            $table->foreignId('client_id')->nullable()->constrained('clients')->nullOnDelete();
            $table->enum('cargo_type', ['perishable','dangerous','general','other'])->default('general');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('cargo');
    }
}
