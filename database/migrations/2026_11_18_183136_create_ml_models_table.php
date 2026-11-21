
<?php

use Illuminate\Database\Migrations\Migration; // Base migration class.
use Illuminate\Database\Schema\Blueprint; // Table column definitions.
use Illuminate\Support\Facades\Schema; // Database schema operations.

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ml_models', function (Blueprint $table) {
            $table->id();

            $table->string('name'); // Logistic Regression.
            $table->string('version')->unique(); // Model version.
            $table->string('algorithm')->nullable(); // Algorithm name.
            $table->decimal('threshold', 5, 4)->default(0.5);
            $table->json('metrics')->nullable(); // Accuracy, recall, F1, ROC-AUC.
            $table->boolean('is_active')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ml_models');
    }
};
