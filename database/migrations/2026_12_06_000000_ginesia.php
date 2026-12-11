<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
// 12 tabel lain sesuai ERD Ginesia (nama tabel dan kolom sama dengan ERD)
return new class extends Migration {
  private function fk(Blueprint $t, string $col, string $tabel, bool $nullable = false, bool $unique = false): void {
    $c = $t->unsignedInteger($col); if ($nullable) $c->nullable(); if ($unique) $c->unique();
    $t->foreign($col)->references($col)->on($tabel)->cascadeOnDelete();
  }
  public function up(): void {
    Schema::create('pelanggan', function (Blueprint $t) {
      $t->increments('id_pelanggan'); $this->fk($t, 'id_pengguna', 'pengguna', false, true);
      $t->string('nik', 16); $t->string('nomor_hp', 15); $t->string('alamat', 100); $t->string('foto_ktp', 100);
      $t->string('sumber_informasi', 50)->nullable(); $t->timestamps();
    });
    Schema::create('teknisi', function (Blueprint $t) {
      $t->increments('id_teknisi'); $this->fk($t, 'id_pengguna', 'pengguna', false, true);
      $t->string('nomor_hp', 15); $t->string('wilayah_kerja', 100); $t->timestamps();
    });
    Schema::create('pendaftaran', function (Blueprint $t) {
      $t->increments('id_pendaftaran'); $this->fk($t, 'id_pelanggan', 'pelanggan');
      $t->date('tanggal_daftar'); $t->string('alamat_pemasangan', 100);
      $t->decimal('latitude', 10, 7); $t->decimal('longitude', 10, 7);
      $t->string('status_pendaftaran', 20)->default('Menunggu'); $t->timestamps();
    });
    Schema::create('pemasangan', function (Blueprint $t) {
      $t->increments('id_pemasangan'); $this->fk($t, 'id_pendaftaran', 'pendaftaran', false, true); $this->fk($t, 'id_teknisi', 'teknisi');
      $t->date('tanggal_pemasangan')->nullable(); $t->string('status_pemasangan', 20)->default('Menunggu'); $t->timestamps();
    });
    Schema::create('laporan_pemasangan', function (Blueprint $t) {
      $t->increments('id_laporan'); $this->fk($t, 'id_pemasangan', 'pemasangan', false, true);
      $t->date('tanggal_laporan'); $t->string('isi_laporan', 255); $t->string('data_perangkat', 255)->nullable(); $t->timestamps();
    });
    Schema::create('kriteria_kelayakan', function (Blueprint $t) {
      $t->increments('id_kriteria'); $t->string('nama_kriteria', 50); $t->string('jenis', 10); $t->decimal('bobot', 3, 2); $t->timestamps();
    });
    Schema::create('penilaian_kelayakan', function (Blueprint $t) {
      $t->increments('id_penilaian'); $this->fk($t, 'id_pendaftaran', 'pendaftaran', false, true);
      $t->date('tanggal_penilaian'); $t->decimal('skor_akhir', 4, 3); $t->string('status_kelayakan', 20); $t->timestamps();
    });
    Schema::create('detail_penilaian', function (Blueprint $t) {
      $this->fk($t, 'id_penilaian', 'penilaian_kelayakan'); $this->fk($t, 'id_kriteria', 'kriteria_kelayakan');
      $t->decimal('nilai', 10, 2); $t->primary(['id_penilaian', 'id_kriteria']);
    });
    Schema::create('kontrak', function (Blueprint $t) {
      $t->increments('id_kontrak'); $this->fk($t, 'id_pelanggan', 'pelanggan');
      $t->date('tanggal_mulai'); $t->date('tanggal_berakhir'); $t->string('status_kontrak', 20)->default('Aktif'); $t->timestamps();
    });
    Schema::create('tagihan', function (Blueprint $t) {
      $t->increments('id_tagihan'); $this->fk($t, 'id_kontrak', 'kontrak');
      $t->string('periode', 7); $t->decimal('jumlah', 12, 2); $t->date('jatuh_tempo'); $t->string('status_tagihan', 20)->default('Belum dibayar'); $t->timestamps();
    });
    Schema::create('pembayaran', function (Blueprint $t) {
      $t->increments('id_pembayaran'); $this->fk($t, 'id_tagihan', 'tagihan');
      $t->date('tanggal_bayar')->nullable(); $t->string('metode', 30); $t->decimal('jumlah_bayar', 12, 2);
      $t->string('status_pembayaran', 20)->default('Menunggu'); $t->string('id_transaksi', 50)->unique(); $t->timestamps();
    });
    Schema::create('pengingat_pembayaran', function (Blueprint $t) {
      $t->increments('id_pengingat'); $this->fk($t, 'id_tagihan', 'tagihan');
      $t->date('tanggal_kirim'); $t->string('saluran', 20); $t->string('status_kirim', 20); $t->timestamps();
    });
  }
  public function down(): void {
    foreach (['pengingat_pembayaran','pembayaran','tagihan','kontrak','detail_penilaian','penilaian_kelayakan','kriteria_kelayakan','laporan_pemasangan','pemasangan','pendaftaran','teknisi','pelanggan'] as $x) Schema::dropIfExists($x);
  }
};
