<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->json('invoice_items')->nullable();
            $table->timestamp('prepared_at')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
        });

        DB::table('orders')->select('id')->chunkById(250, function ($orders) {
            $items = DB::table('order_items')->leftJoin('products', 'products.id', '=', 'order_items.product_id')
                ->whereIn('order_items.order_id', $orders->pluck('id'))->orderBy('order_items.id')
                ->get(['order_items.order_id', 'order_items.product_id', 'products.name', 'order_items.quantity', 'order_items.price'])
                ->groupBy('order_id');
            foreach ($orders as $order) {
                $lines = $items->get($order->id, collect())->map(fn ($item) => [
                    'name' => $item->name ?: 'Produit #' . $item->product_id,
                    'quantity' => (int) $item->quantity,
                    'price' => (string) $item->price,
                ])->values();
                DB::table('orders')->where('id', $order->id)->update(['invoice_items' => $lines->toJson()]);
            }
        });

        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('admin_notifications_read_id')->default(0);
        });

        Schema::create('customer_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('kind', 24);
            $table->unsignedBigInteger('subject_id');
            $table->string('content');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'id']);
            $table->index(['user_id', 'read_at']);
        });

        Schema::create('support_threads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('subject', 120);
            $table->unsignedBigInteger('customer_read_id')->default(0);
            $table->unsignedBigInteger('staff_read_id')->default(0);
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'updated_at']);
        });

        Schema::create('support_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('support_thread_id')->constrained()->cascadeOnDelete();
            $table->boolean('from_staff');
            $table->text('body')->nullable();
            $table->string('image_path')->nullable();
            $table->string('image_type', 32)->nullable();
            $table->timestamps();
            $table->index(['support_thread_id', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('support_messages');
        Schema::dropIfExists('support_threads');
        Schema::dropIfExists('customer_notifications');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('admin_notifications_read_id'));
        Schema::table('orders', fn (Blueprint $table) => $table->dropColumn(['invoice_items', 'prepared_at', 'shipped_at', 'delivered_at']));
    }
};
