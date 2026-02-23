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
        // ==================== CORE & AUTH ====================
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->foreignUuid('user_id')->constrained()->onDelete('cascade')->primary();
            $table->string('full_name');
            $table->text('avatar_url')->nullable();
            $table->string('city')->nullable();
            $table->text('address')->nullable();
            $table->string('language')->default('fr');
            $table->jsonb('metadata')->nullable();
            $table->timestamps();
        });

        Schema::create('kyc_documents', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained()->onDelete('cascade');
            $table->string('document_type');
            $table->text('document_url');
            $table->string('status')->default('pending');
            $table->timestamps();
        });

        // ==================== VENDORS & BRANDS ====================
        Schema::create('brands', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('vendor_id')->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('logo_url')->nullable();
            $table->char('primary_color', 7)->nullable();
            $table->char('secondary_color', 7)->nullable();
            $table->text('slogan')->nullable();
            $table->text('description')->nullable();
            $table->jsonb('design_settings')->nullable();
            $table->boolean('is_approved')->default(false);
            $table->timestamp('approved_at')->nullable();
            $table->foreignUuid('approved_by')->nullable()->constrained('users');
            $table->string('status')->default('active');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('brand_bank_accounts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('brand_id')->constrained()->onDelete('cascade');
            $table->string('bank_name');
            $table->string('rib_account');
            $table->string('ice_number')->nullable();
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
        });

        // ==================== PRODUCT CATALOG ====================
        Schema::create('categories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name_ar');
            $table->string('name_fr');
            $table->string('name_en');
            $table->foreignUuid('parent_id')->nullable()->constrained('categories');
            $table->string('slug')->unique();
            $table->text('image_url')->nullable();
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('sku')->unique();
            $table->string('name_ar');
            $table->string('name_fr');
            $table->text('description')->nullable();
            $table->foreignUuid('category_id')->constrained();
            $table->decimal('base_cost_mad', 10, 2);
            $table->decimal('retail_price_mad', 10, 2);
            $table->boolean('is_customizable')->default(true);
            $table->integer('min_production_days')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('product_variants', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('product_id')->constrained()->onDelete('cascade');
            $table->string('variant_name');
            $table->string('sku')->unique();
            $table->decimal('price_adjustment_mad', 10, 2)->default(0);
            $table->integer('stock_quantity')->default(0);
            $table->timestamps();
        });

        Schema::create('product_images', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('product_id')->constrained()->onDelete('cascade');
            $table->text('image_url');
            $table->boolean('is_primary')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('brand_product_customizations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('brand_id')->constrained()->onDelete('cascade');
            $table->foreignUuid('product_id')->constrained()->onDelete('cascade');
            $table->decimal('custom_price_mad', 10, 2)->nullable();
            $table->jsonb('design_data')->nullable();
            $table->text('preview_image_url')->nullable();
            $table->timestamps();
        });

        // ==================== LEADS & CRM ====================
        Schema::create('lead_import_batches', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('vendor_id')->constrained('users');
            $table->string('file_name');
            $table->integer('total_rows');
            $table->integer('valid_rows');
            $table->integer('duplicate_rows');
            $table->string('status');
            $table->timestamps();
        });

        Schema::create('leads', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('vendor_id')->constrained('users');
            $table->foreignUuid('brand_id')->constrained();
            $table->foreignUuid('import_batch_id')->nullable()->constrained('lead_import_batches');
            $table->string('full_name');
            $table->string('phone');
            $table->string('whatsapp')->nullable();
            $table->string('city');
            $table->text('address')->nullable();
            $table->string('status');
            $table->foreignUuid('assigned_agent_id')->nullable()->constrained('users');
            $table->decimal('conversion_probability', 3, 2)->nullable();
            $table->text('notes')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestamps();
        });

        Schema::create('lead_status_history', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('lead_id')->constrained()->onDelete('cascade');
            $table->string('old_status')->nullable();
            $table->string('new_status');
            $table->foreignUuid('changed_by')->constrained('users');
            $table->timestamps();
        });

        Schema::create('call_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('lead_id')->constrained()->onDelete('cascade');
            $table->foreignUuid('agent_id')->constrained('users');
            $table->integer('call_duration_seconds')->nullable();
            $table->string('outcome');
            $table->text('recording_url')->nullable();
            $table->timestamps();
        });

        Schema::create('call_scripts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('product_id')->constrained();
            $table->text('script_ar');
            $table->text('script_fr');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('lead_assignments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('lead_id')->constrained()->onDelete('cascade');
            $table->foreignUuid('agent_id')->constrained('users');
            $table->timestamp('assigned_at')->useCurrent();
            $table->timestamp('unassigned_at')->nullable();
            $table->timestamps();
        });

        // ==================== ORDERS ====================
        Schema::create('orders', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('order_number')->unique();
            $table->foreignUuid('vendor_id')->constrained('users');
            $table->foreignUuid('brand_id')->constrained();
            $table->foreignUuid('lead_id')->constrained();
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->string('customer_city');
            $table->text('customer_address');
            $table->decimal('total_amount_mad', 10, 2);
            $table->decimal('vendor_earning_mad', 10, 2);
            $table->decimal('platform_fee_mad', 10, 2);
            $table->string('status');
            $table->string('payment_method');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('order_id')->constrained()->onDelete('cascade');
            $table->foreignUuid('product_id')->constrained();
            $table->foreignUuid('customization_id')->nullable()->constrained('brand_product_customizations');
            $table->integer('quantity');
            $table->decimal('unit_price_mad', 10, 2);
            $table->decimal('total_price_mad', 10, 2);
            $table->timestamps();
        });

        Schema::create('order_status_history', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('order_id')->constrained()->onDelete('cascade');
            $table->string('old_status')->nullable();
            $table->string('new_status');
            $table->foreignUuid('changed_by')->constrained('users');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('order_returns', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('order_id')->constrained()->onDelete('cascade');
            $table->string('reason');
            $table->string('status');
            $table->decimal('refund_amount_mad', 10, 2);
            $table->timestamps();
        });

        // ==================== WAREHOUSE & PRODUCTION ====================
        Schema::create('warehouses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->text('address');
            $table->string('city');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('production_batches', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('batch_number')->unique();
            $table->foreignUuid('warehouse_id')->constrained();
            $table->string('status');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('production_jobs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('batch_id')->constrained('production_batches')->onDelete('cascade');
            $table->foreignUuid('order_id')->constrained();
            $table->string('status');
            $table->foreignUuid('assigned_to')->nullable()->constrained('users');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('inventory', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('warehouse_id')->constrained();
            $table->foreignUuid('product_id')->constrained();
            $table->integer('quantity')->default(0);
            $table->integer('reserved_quantity')->default(0);
            $table->timestamps();
        });

        // ==================== WALLET & FINANCE ====================
        Schema::create('wallets', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained()->onDelete('cascade');
            $table->decimal('balance_mad', 15, 2)->default(0);
            $table->decimal('total_earned_mad', 15, 2)->default(0);
            $table->decimal('total_withdrawn_mad', 15, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('wallet_transactions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('wallet_id')->constrained()->onDelete('cascade');
            $table->foreignUuid('order_id')->nullable()->constrained();
            $table->string('type');
            $table->decimal('amount_mad', 15, 2);
            $table->decimal('balance_after_mad', 15, 2);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('payout_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('vendor_id')->constrained('users');
            $table->decimal('amount_mad', 15, 2);
            $table->string('status')->default('pending');
            $table->string('bank_name');
            $table->string('bank_ice')->nullable();
            $table->string('rib_account');
            $table->foreignUuid('approved_by')->nullable()->constrained('users');
            $table->timestamp('processed_at')->nullable();
            $table->text('receipt_url')->nullable();
            $table->timestamps();
        });

        Schema::create('commissions_rules', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('role_type');
            $table->decimal('percentage', 5, 2)->default(0);
            $table->decimal('flat_fee_mad', 10, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // ==================== COURIER & LOGISTICS ====================
        Schema::create('couriers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->text('api_base_url')->nullable();
            $table->text('api_key')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('shipments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('order_id')->constrained()->onDelete('cascade');
            $table->foreignUuid('courier_id')->constrained();
            $table->string('tracking_number')->nullable();
            $table->string('status');
            $table->date('estimated_delivery')->nullable();
            $table->date('actual_delivery')->nullable();
            $table->decimal('cod_collected_mad', 10, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('shipment_tracking_events', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('shipment_id')->constrained()->onDelete('cascade');
            $table->string('status');
            $table->string('location')->nullable();
            $table->timestamp('event_time');
            $table->timestamps();
        });

        Schema::create('delivery_proofs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('shipment_id')->constrained()->onDelete('cascade');
            $table->text('photo_url')->nullable();
            $table->text('signature_url')->nullable();
            $table->timestamps();
        });

        // ==================== NOTIFICATIONS ====================
        Schema::create('notification_templates', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('channel');
            $table->string('event_type');
            $table->text('template_ar');
            $table->text('template_fr');
            $table->timestamps();
        });

        // ==================== MASTER DATA ====================
        Schema::create('moroccan_cities', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name_ar');
            $table->string('name_fr');
            $table->string('name_en');
            $table->string('region')->nullable();
            $table->boolean('is_major')->default(false);
            $table->timestamps();
        });

        // ==================== AUDIT ====================
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->nullable()->constrained();
            $table->string('action');
            $table->string('model_type');
            $table->uuid('model_id');
            $table->jsonb('changes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('moroccan_cities');
        Schema::dropIfExists('notification_templates');
        Schema::dropIfExists('delivery_proofs');
        Schema::dropIfExists('shipment_tracking_events');
        Schema::dropIfExists('shipments');
        Schema::dropIfExists('couriers');
        Schema::dropIfExists('commissions_rules');
        Schema::dropIfExists('payout_requests');
        Schema::dropIfExists('wallet_transactions');
        Schema::dropIfExists('wallets');
        Schema::dropIfExists('inventory');
        Schema::dropIfExists('production_jobs');
        Schema::dropIfExists('production_batches');
        Schema::dropIfExists('warehouses');
        Schema::dropIfExists('order_returns');
        Schema::dropIfExists('order_status_history');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('lead_assignments');
        Schema::dropIfExists('call_scripts');
        Schema::dropIfExists('call_logs');
        Schema::dropIfExists('lead_status_history');
        Schema::dropIfExists('leads');
        Schema::dropIfExists('lead_import_batches');
        Schema::dropIfExists('brand_product_customizations');
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('product_variants');
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('brand_bank_accounts');
        Schema::dropIfExists('brands');
        Schema::dropIfExists('kyc_documents');
        Schema::dropIfExists('user_profiles');
    }
};
