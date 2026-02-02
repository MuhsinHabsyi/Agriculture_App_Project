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
    // 2. Fields
    Schema::create('fields', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('location')->nullable();
        $table->decimal('size_hectares', 8, 2);
        $table->enum('status', ['active', 'resting', 'harvest_ready'])->default('active');
        $table->timestamps();
    });

    // 3. Weather
    Schema::create('weather', function (Blueprint $table) {
        $table->id();
        $table->date('date');
        $table->string('location');
        $table->decimal('temperature_avg', 5, 2)->nullable();
        $table->decimal('humidity_avg', 5, 2)->nullable();
        $table->decimal('rainfall_mm', 8, 2)->nullable();
        $table->string('condition_text')->nullable();
        $table->timestamps();
    });

    // 4. Rice Inventory
    Schema::create('rice_inventory', function (Blueprint $table) {
        $table->id();
        $table->string('variety_name');
        $table->decimal('stock_kg', 10, 2)->default(0);
        $table->decimal('price_per_kg', 12, 2);
        $table->date('last_harvest_date')->nullable();
        $table->timestamps();
    });

    // 5. Price History
    Schema::create('price_history', function (Blueprint $table) {
        $table->id();
        $table->foreignId('rice_inventory_id')->constrained('rice_inventory')->onDelete('cascade');
        $table->decimal('old_price', 12, 2);
        $table->decimal('new_price', 12, 2);
        $table->foreignId('changed_by')->constrained('users');
        $table->timestamp('changed_at')->useCurrent();
    });

    // 6. Activities
    Schema::create('activities', function (Blueprint $table) {
        $table->id();
        $table->foreignId('field_id')->constrained('fields')->onDelete('cascade');
        $table->foreignId('user_id')->constrained('users');
        $table->string('activity_type');
        $table->text('description')->nullable();
        $table->date('activity_date');
        $table->timestamps();
    });

    // 7. Materials
    Schema::create('materials', function (Blueprint $table) {
        $table->id();
        $table->string('name'); 
        $table->string('type'); // fertilizer, seed, tool
        $table->integer('stock')->default(0); 
        $table->string('unit'); // kg, liter, pcs
        $table->timestamps();
    });

    // 8. Operational Costs
    Schema::create('operational_costs', function (Blueprint $table) {
        $table->id();
        $table->string('description');
        $table->decimal('amount', 15, 2);
        $table->date('expense_date');
        $table->string('category')->nullable();
        
        $table->foreignId('created_by')->constrained('users');
        
        $table->foreignId('material_id')->nullable()->constrained('materials')->nullOnDelete();
        $table->integer('quantity')->nullable();

        $table->timestamps();
    });

    // 9. Transactions
    Schema::create('transactions', function (Blueprint $table) {
        $table->id();
        $table->string('invoice_number')->unique();
        $table->foreignId('user_id')->constrained('users');
        $table->string('customer_name')->default('General Customer');
        $table->decimal('total_amount', 15, 2);
        $table->date('transaction_date');
        $table->enum('payment_status', ['paid', 'pending', 'cancelled'])->default('paid');
        $table->timestamps();
    });

    // 10. Transaction Items
    Schema::create('transaction_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('transaction_id')->constrained('transactions')->onDelete('cascade');
        $table->foreignId('rice_inventory_id')->constrained('rice_inventory');
        $table->decimal('quantity_kg', 8, 2);
        $table->decimal('price_at_transaction', 12, 2);
        $table->decimal('subtotal', 15, 2);
    });

    // 11. Audit Logs
    Schema::create('audit_logs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
        $table->string('action');
        $table->text('details')->nullable();
        $table->string('ip_address')->nullable();
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agriculture_tables');
    }
};
