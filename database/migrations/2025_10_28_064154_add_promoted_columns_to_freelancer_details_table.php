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
        Schema::table('freelancer_details', function (Blueprint $table) {
            $table->decimal('price', 10, 2)->nullable();
            $table->string('cover_picture')->nullable();
            $table->enum('promoted', ['Promoted', 'Not Promoted'])
                ->default('Not Promoted')
                ->after('about');
            $table->string('per_side')->nullable();
            $table->string('per_hour')->nullable();

            $table->timestamp('promoted_date')
                ->nullable()
                ->after('promoted');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('freelancer_details', function (Blueprint $table) {
            $table->dropColumn(['price', 'cover_picture', 'promoted', 'promoted_date','per_side', 'per_hour']);
        });
    }
};
