<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->string('image_path');
            $table->string('name');
            $table->string('caption', 160)->nullable();
            $table->text('description')->nullable();
            $table->string('location')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->timestamps();
            $table->softDeletes();
        });

        if (Schema::hasTable('permissions')) {
            $timestamp = now();
            $permissions = collect([
                'view facilities',
                'create facilities',
                'edit facilities',
                'delete facilities',
            ])->map(fn (string $name) => [
                'name' => $name,
                'guard_name' => 'web',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ])->all();

            DB::table('permissions')->insertOrIgnore($permissions);
        }

        if (Schema::hasTable('frontend_menus')
            && ! DB::table('frontend_menus')->where('url', '/facilities')->exists()) {
            DB::table('frontend_menus')->where('order', '>=', 7)->increment('order');
            DB::table('frontend_menus')->insert([
                'name' => 'Facilities',
                'url' => '/facilities',
                'is_active' => true,
                'roles' => null,
                'order' => 7,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('frontend_menus')) {
            DB::table('frontend_menus')->where('url', '/facilities')->delete();
            DB::table('frontend_menus')->where('order', '>', 7)->decrement('order');
        }

        if (Schema::hasTable('permissions')) {
            $permissionIds = DB::table('permissions')->whereIn('name', [
                'view facilities',
                'create facilities',
                'edit facilities',
                'delete facilities',
            ])->pluck('id');

            if ($permissionIds->isNotEmpty()) {
                DB::table('role_has_permissions')->whereIn('permission_id', $permissionIds)->delete();
                DB::table('model_has_permissions')->whereIn('permission_id', $permissionIds)->delete();
                DB::table('permissions')->whereIn('id', $permissionIds)->delete();
            }
        }

        Schema::dropIfExists('facilities');
    }
};
