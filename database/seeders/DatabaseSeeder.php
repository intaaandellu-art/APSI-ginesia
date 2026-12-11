<?php
namespace Database\Seeders;
use App\Models\{User,Teknisi,Pelanggan,Pendaftaran,Pemasangan,LaporanPemasangan,KriteriaKelayakan,PenilaianKelayakan,DetailPenilaian,Kontrak,Tagihan,Pembayaran,PengingatPembayaran};
use App\Services\Topsis;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\{Hash,Storage};
use Illuminate\Support\Str;
class DatabaseSeeder extends Seeder {
  function run(): void {
    $pw = Hash::make('password123');
    $mk = fn($n,$e,$r) => User::create(['nama'=>$n,'email'=>$e,'kata_sandi'=>$pw,'peran'=>$r]);
    foreach ([['Jarak ke tiang','Cost',0.40],['Kemudahan tarik kabel','Benefit',0.25],['Listrik memadai','Benefit',0.20],['Kepadatan penduduk','Cost',0.15]] as [$n,$j,$b])
      KriteriaKelayakan::create(['nama_kriteria'=>$n,'jenis'=>$j,'bobot'=>$b]);
    $kri = KriteriaKelayakan::orderBy('id_kriteria')->get();
    $mk('Super Admin','superadmin@contoh.com','superadmin'); $mk('Administrator Ginesia','admin@contoh.com','admin');
    $t = [
      Teknisi::create(['id_pengguna'=>$mk('Teknisi Contoh','teknisi@contoh.com','teknisi')->id_pengguna,'nomor_hp'=>'081200000001','wilayah_kerja'=>'Cianjur Kota']),
      Teknisi::create(['id_pengguna'=>$mk('Teknisi Dua','teknisi2@contoh.com','teknisi')->id_pengguna,'nomor_hp'=>'081200000002','wilayah_kerja'=>'Cianjur Selatan']),
    ];
    Storage::disk('public')->put('ktp/contoh.svg','<svg xmlns="http://www.w3.org/2000/svg" width="480" height="300"><rect width="480" height="300" fill="#eee"/><text x="50%" y="50%" text-anchor="middle" font-size="28" font-family="sans-serif">FOTO KTP CONTOH</text></svg>');
    // nama, email, nik, hp, alamat, lat, lng, tgl daftar, status pendaftaran, status pemasangan, [jarak,kabel,listrik,padat], laporan, teknisi, sumber
    $data = [
      ['Budi Santoso','budi@contoh.com','3203010101010001','081234567890','Jl. Contoh No. 1, Cianjur',-6.8200,107.1400,'2025-12-12','Disetujui','Selesai',[150,3,5,3],true,0,'Instagram'],
      ['Siti Aminah','siti@contoh.com','3203010202020002','081298765432','Perum Contoh Blok B, Cianjur',-6.8230,107.1450,'2026-11-24','Menunggu',null,null,false,null,'Teman atau keluarga'],
      ['Dewi Lestari','dewi@contoh.com','3203010303030003','081311112222','Kp. Lingkungsari RT 02 RW 05, Cianjur',-6.8150,107.1380,'2026-11-10','Disetujui','Dikerjakan',[120,4,4,2],true,0,'Sales'],
      ['Andi Pratama','andi@contoh.com','3203010404040004','081322223333','Jl. Dr. Muwardi No. 8, Cianjur',-6.8260,107.1420,'2026-11-28','Disetujui','Menunggu',null,false,1,'Website'],
      ['Rina Marlina','rina@contoh.com','3203010505050005','081333334444','Kp. Cibeber RT 04 RW 01, Cianjur',-6.8400,107.1700,'2026-11-18','Disetujui','Menunggu',[450,2,3,1],false,1,'Instagram'],
      ['Joko Susilo','joko@contoh.com','3203010606060006','081344445555','Jl. Siliwangi No. 21, Cianjur',-6.8180,107.1500,'2026-12-03','Menunggu',null,null,false,null,'Teman atau keluarga'],
      ['Fitri Handayani','fitri@contoh.com','3203010707070007','081355556666','Perum Griya Asri Blok C, Cianjur',-6.8120,107.1360,'2026-10-05','Disetujui','Selesai',[80,5,5,3],true,1,'Spanduk atau brosur'],
    ];
    foreach ($data as [$nama,$email,$nik,$hp,$alamat,$lat,$lng,$tgl,$sp,$spas,$nilai,$lapor,$ti,$sumber]) {
      $u = $mk($nama,$email,'pelanggan');
      $pel = Pelanggan::create(['id_pengguna'=>$u->id_pengguna,'nik'=>$nik,'nomor_hp'=>$hp,'alamat'=>$alamat,'foto_ktp'=>'ktp/contoh.svg','sumber_informasi'=>$sumber]);
      $reg = Pendaftaran::create(['id_pelanggan'=>$pel->id_pelanggan,'tanggal_daftar'=>$tgl,'alamat_pemasangan'=>$alamat,'latitude'=>$lat,'longitude'=>$lng,'status_pendaftaran'=>$sp]);
      if ($sp === 'Disetujui') {
        $pas = Pemasangan::create(['id_pendaftaran'=>$reg->id_pendaftaran,'id_teknisi'=>$t[$ti]->id_teknisi,'tanggal_pemasangan'=>$spas==='Selesai'?'2026-11-14':null,'status_pemasangan'=>$spas]);
        $mulai = $email==='budi@contoh.com' ? '2025-12-12' : $tgl;
        $akhir = $email==='budi@contoh.com' ? '2026-12-31' : date('Y-m-d', strtotime("$tgl +1 year"));
        $k = Kontrak::create(['id_pelanggan'=>$pel->id_pelanggan,'tanggal_mulai'=>$mulai,'tanggal_berakhir'=>$akhir,'status_kontrak'=>'Aktif']);
        foreach (['2026-10'=>'Lunas','2026-11'=>'Lunas','2026-12'=>($email==='fitri@contoh.com'?'Lunas':'Belum dibayar')] as $per=>$st) {
          $tg = Tagihan::create(['id_kontrak'=>$k->id_kontrak,'periode'=>$per,'jumlah'=>200000,'jatuh_tempo'=>"$per-10",'status_tagihan'=>$st]);
          if ($st === 'Lunas') Pembayaran::create(['id_tagihan'=>$tg->id_tagihan,'tanggal_bayar'=>"$per-08",'metode'=>'QRIS','jumlah_bayar'=>200000,'status_pembayaran'=>'Berhasil','id_transaksi'=>'TRX-'.strtoupper(Str::random(12))]);
          else PengingatPembayaran::create(['id_tagihan'=>$tg->id_tagihan,'tanggal_kirim'=>'2026-12-07','saluran'=>'WhatsApp','status_kirim'=>'Terkirim']);
        }
        if ($lapor) LaporanPemasangan::create(['id_pemasangan'=>$pas->id_pemasangan,'tanggal_laporan'=>$spas==='Selesai'?'2026-11-14':'2026-11-18',
          'isi_laporan'=>$spas==='Selesai'?'Perangkat terpasang dan diuji stabil.':'Kabel ditarik, menunggu aktivasi.','data_perangkat'=>'Router contoh, SN '.str_pad($pas->id_pemasangan,4,'0',STR_PAD_LEFT)]);
      }
      if ($nilai) {
        $map = []; foreach ($kri as $i=>$kk) $map[$kk->id_kriteria] = $nilai[$i];
        $res = Topsis::hitung($kri,$map);
        $pn = PenilaianKelayakan::create(['id_pendaftaran'=>$reg->id_pendaftaran,'tanggal_penilaian'=>$tgl,'skor_akhir'=>$res['c'],'status_kelayakan'=>$res['layak']?'Layak':'Tidak layak']);
        foreach ($map as $kid=>$val) DetailPenilaian::create(['id_penilaian'=>$pn->id_penilaian,'id_kriteria'=>$kid,'nilai'=>$val]);
      }
    }
  }
}
