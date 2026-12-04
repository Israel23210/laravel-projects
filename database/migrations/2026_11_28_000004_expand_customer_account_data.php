<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 40)->nullable()->unique()->after('name');
            $table->json('notification_preferences')->nullable()->after('avatar_path');
        });

        DB::table('users')->orderBy('id')->get(['id', 'name'])->each(function ($user) {
            $base = Str::limit(Str::slug($user->name), 28, '');
            DB::table('users')->where('id', $user->id)->update([
                'username' => ($base !== '' ? $base : 'customer').'-'.$user->id,
                'notification_preferences' => json_encode(['order_updates' => true, 'style_notes' => false]),
            ]);
        });

        Schema::create('customer_addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('label', 50)->default('Home');
            $table->string('recipient_name', 120);
            $table->string('phone', 30);
            $table->string('address_line');
            $table->string('city', 100);
            $table->string('postal_code', 20)->nullable();
            $table->string('country', 100);
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });

        Schema::create('recently_viewed_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->timestamp('viewed_at')->index();
            $table->unique(['user_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recently_viewed_products');
        Schema::dropIfExists('customer_addresses');
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn(['username', 'notification_preferences']);
        });
    }
};
