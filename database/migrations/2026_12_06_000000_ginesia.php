<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
  public function up(): void {
    Schema::table('users', function (Blueprint $t) {
      $t->string('role')->default('pelanggan'); // pelanggan|teknisi|admin|superadmin
      $t->string('phone')->nullable(); $t->string('work_area')->nullable();
    });
    Schema::create('registrations', function (Blueprint $t) {
      $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete();
      $t->string('nik', 16); $t->string('phone'); $t->string('ktp_address'); $t->string('install_address');
      $t->decimal('lat', 10, 7); $t->decimal('lng', 10, 7); $t->string('ktp_photo');
      $t->enum('status', ['Menunggu','Disetujui','Ditolak','Dikerjakan','Selesai'])->default('Menunggu');
      $t->decimal('feasibility_score', 4, 3)->nullable(); $t->string('feasibility')->nullable(); // Layak/Tidak layak
      $t->json('feasibility_data')->nullable(); $t->timestamps();
    });
    Schema::create('contracts', function (Blueprint $t) {
      $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete();
      $t->foreignId('registration_id')->constrained()->cascadeOnDelete();
      $t->date('start_date'); $t->date('end_date'); $t->string('status')->default('Aktif'); $t->timestamps();
    });
    Schema::create('invoices', function (Blueprint $t) {
      $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete();
      $t->foreignId('contract_id')->constrained()->cascadeOnDelete();
      $t->string('period', 7); $t->unsignedInteger('amount'); $t->date('due_date');
      $t->string('status')->default('Belum dibayar'); $t->string('reminder_sent_at')->nullable(); $t->timestamps();
    });
    Schema::create('payments', function (Blueprint $t) {
      $t->id(); $t->foreignId('invoice_id')->constrained()->cascadeOnDelete();
      $t->string('trx_number')->unique(); $t->string('method')->default('QRIS'); $t->unsignedInteger('amount');
      $t->string('status')->default('Menunggu'); $t->timestamp('paid_at')->nullable(); $t->timestamps();
    });
    Schema::create('install_reports', function (Blueprint $t) {
      $t->id(); $t->foreignId('registration_id')->constrained()->cascadeOnDelete();
      $t->foreignId('technician_id')->constrained('users'); $t->date('report_date');
      $t->text('content'); $t->string('device_data')->nullable(); $t->timestamps();
    });
  }
};
