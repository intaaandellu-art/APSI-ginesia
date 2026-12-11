<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
// Tabel Pengguna (ERD) + tabel bawaan Laravel untuk sesi dan reset sandi
return new class extends Migration {
  public function up(): void {
    Schema::create('pengguna', function (Blueprint $t) {
      $t->increments('id_pengguna');
      $t->string('nama', 255);
      $t->string('email', 100)->unique();
      $t->string('kata_sandi', 255);
      $t->string('peran', 20)->default('pelanggan');
      $t->timestamps();
    });
    Schema::create('password_reset_tokens', function (Blueprint $t) {
      $t->string('email')->primary(); $t->string('token'); $t->timestamp('created_at')->nullable();
    });
    Schema::create('sessions', function (Blueprint $t) {
      $t->string('id')->primary(); $t->unsignedInteger('user_id')->nullable()->index();
      $t->string('ip_address', 45)->nullable(); $t->text('user_agent')->nullable();
      $t->longText('payload'); $t->integer('last_activity')->index();
    });
  }
  public function down(): void {
    Schema::dropIfExists('sessions'); Schema::dropIfExists('password_reset_tokens'); Schema::dropIfExists('pengguna');
  }
};
