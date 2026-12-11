<?php
namespace App\Services;
// Semua data di sini adalah DUMMY untuk simulasi. Tidak terhubung ke bank, e-wallet, atau gerbang pembayaran sungguhan.
class MetodePembayaran {
  const DAFTAR = [
    'QRIS'                    => ['kelompok'=>'QRIS','tipe'=>'qris'],
    'Virtual Account BCA'     => ['kelompok'=>'Virtual Account','tipe'=>'va','bank'=>'BCA','kode'=>'39201'],
    'Virtual Account BNI'     => ['kelompok'=>'Virtual Account','tipe'=>'va','bank'=>'BNI','kode'=>'8808'],
    'Virtual Account BRI'     => ['kelompok'=>'Virtual Account','tipe'=>'va','bank'=>'BRI','kode'=>'26215'],
    'Virtual Account Mandiri' => ['kelompok'=>'Virtual Account','tipe'=>'va','bank'=>'Mandiri','kode'=>'70012'],
    'GoPay'                   => ['kelompok'=>'E-Wallet','tipe'=>'ewallet','nomor'=>'0812 1000 0001'],
    'OVO'                     => ['kelompok'=>'E-Wallet','tipe'=>'ewallet','nomor'=>'0812 1000 0002'],
    'DANA'                    => ['kelompok'=>'E-Wallet','tipe'=>'ewallet','nomor'=>'0812 1000 0003'],
    'ShopeePay'               => ['kelompok'=>'E-Wallet','tipe'=>'ewallet','nomor'=>'0812 1000 0004'],
    'Transfer Bank Manual'    => ['kelompok'=>'Transfer Bank','tipe'=>'transfer','bank'=>'BCA','norek'=>'1234 5678 90'],
  ];
  static function nama(): array { return array_keys(self::DAFTAR); }
  static function grup(): array { $g = []; foreach (self::DAFTAR as $n => $d) $g[$d['kelompok']][] = $n; return $g; }
  static function detail(string $metode, int $idPelanggan): array {
    $d = self::DAFTAR[$metode] ?? ['kelompok'=>'-','tipe'=>'qris'];
    if ($d['tipe'] === 'va') $d['nomor'] = implode(' ', str_split($d['kode'].str_pad((string)$idPelanggan, 10, '0', STR_PAD_LEFT), 4));
    $d['atas_nama'] = 'PT Giga Network Indonesia (contoh)';
    return $d;
  }
}
