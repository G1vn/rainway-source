<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up() {
  Schema::create('ronix_redeem_codes', function (Blueprint $table) {
   $table->id(); $table->string('code',64)->unique(); $table->unsignedInteger('reward_amount');
   $table->unsignedInteger('max_uses')->nullable(); $table->unsignedInteger('uses')->default(0);
   $table->timestamp('expires_at')->nullable(); $table->boolean('is_active')->default(true); $table->timestamps();
  });
  Schema::create('ronix_redeem_code_uses', function (Blueprint $table) {
   $table->id(); $table->unsignedBigInteger('code_id'); $table->unsignedBigInteger('user_id');
   $table->timestamp('created_at')->useCurrent(); $table->unique(['code_id','user_id']);
   $table->foreign('code_id')->references('id')->on('ronix_redeem_codes')->onDelete('cascade');
   $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
  });
 }
 public function down() { Schema::dropIfExists('ronix_redeem_code_uses'); Schema::dropIfExists('ronix_redeem_codes'); }
};