<?php

use Illuminate\Database\Migrations\Migration; // Base migration class.
use Illuminate\Database\Schema\Blueprint; // Table column definitions.
use Illuminate\Support\Facades\Schema; // Database schema operations.

return new class extends Migration {
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id(); // Internal primary key.

            $table->string('customer_id')->unique(); // Original IBM customer ID.

            $table->string('gender', 10);
            $table->boolean('senior_citizen');
            $table->boolean('partner');
            $table->boolean('dependents');

            $table->unsignedSmallInteger('tenure');

            $table->boolean('phone_service');
            $table->string('multiple_lines', 30);
            $table->string('internet_service', 30);
            $table->string('online_security', 30);
            $table->string('online_backup', 30);
            $table->string('device_protection', 30);
            $table->string('tech_support', 30);
            $table->string('streaming_tv', 30);
            $table->string('streaming_movies', 30);

            $table->string('contract', 30);
            $table->boolean('paperless_billing');
            $table->string('payment_method', 50);

            $table->decimal('monthly_charges', 10, 2);
            $table->decimal('total_charges', 10, 2);

            $table->boolean('actual_churn');

            $table->timestamps();

            $table->index('actual_churn');
            $table->index('contract');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
