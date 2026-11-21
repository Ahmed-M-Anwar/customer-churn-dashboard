
<?php

use Illuminate\Database\Migrations\Migration; // Base migration class.
use Illuminate\Database\Schema\Blueprint; // Table column definitions.
use Illuminate\Support\Facades\Schema; // Database schema operations.

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('predictions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('ml_model_id')
                ->constrained('ml_models')
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->decimal('churn_probability', 7, 6);
            $table->boolean('predicted_churn');
            $table->decimal('threshold', 5, 4);

            $table->timestamps();

            $table->index(['predicted_churn', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('predictions');
    }
};
