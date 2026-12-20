<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // A vendor is both the store (shown in the app) and its dashboard login.
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('name_en')->nullable();
            $table->text('description')->nullable();
            $table->text('description_en')->nullable();
            $table->string('logo')->nullable();
            $table->string('cover')->nullable();
            $table->string('phone', 20)->unique();
            $table->string('email')->nullable();
            $table->string('address')->nullable();
            $table->string('password')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('vendor_id')->nullable()->after('id')->constrained('vendors')->cascadeOnDelete();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('vendor_id')->nullable()->after('user_id')->constrained('vendors')->nullOnDelete();
        });

        // Existing catalogue becomes the first (house) vendor so nothing disappears from the app.
        $id = DB::table('vendors')->insertGetId([
            'name'       => 'جرين كير',
            'name_en'    => 'Green Care',
            'phone'      => '0000000000',
            'is_active'  => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('products')->update(['vendor_id' => $id]);
        DB::table('orders')->update(['vendor_id' => $id]);
    }

    public function down(): void
    {
        Schema::table('orders', fn (Blueprint $t) => $t->dropConstrainedForeignId('vendor_id'));
        Schema::table('products', fn (Blueprint $t) => $t->dropConstrainedForeignId('vendor_id'));
        Schema::dropIfExists('vendors');
    }
};
