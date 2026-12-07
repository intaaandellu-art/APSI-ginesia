<?php
namespace Database\Seeders;
use App\Models\{User,Registration,Contract,Invoice,InstallReport};
use App\Services\Topsis;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\{Hash,Storage};
class DatabaseSeeder extends Seeder {
  function run(): void {
    $pw = Hash::make('password123');
    foreach ([['Super Admin','superadmin@contoh.com','superadmin'],['Administrator Ginesia','admin@contoh.com','admin']] as [$n,$e,$r])
      User::create(['name'=>$n,'email'=>$e,'role'=>$r,'password'=>$pw]);
    $tek = User::create(['name'=>'Teknisi Contoh','email'=>'teknisi@contoh.com','role'=>'teknisi','password'=>$pw,'phone'=>'081200000001','work_area'=>'Cianjur Kota']);
    Storage::disk('public')->put('ktp/contoh.svg','<svg xmlns="http://www.w3.org/2000/svg" width="480" height="300"><rect width="480" height="300" fill="#eee"/><text x="50%" y="50%" text-anchor="middle" font-size="28" font-family="sans-serif">FOTO KTP CONTOH</text></svg>');
    $data = [
      ['Budi Santoso','budi@contoh.com','3203010101010001','081234567890','Jl. Contoh No. 1, Cianjur',-6.8200,107.1400,'2025-12-12','Selesai',[150,3,5,3],true],
      ['Siti Aminah','siti@contoh.com','3203010202020002','081298765432','Perum Contoh Blok B, Cianjur',-6.8230,107.1450,'2026-11-24','Menunggu',null,false],
      ['Dewi Lestari','dewi@contoh.com','3203010303030003','081311112222','Kp. Lingkungsari RT 02 RW 05, Cianjur',-6.8150,107.1380,'2026-11-10','Dikerjakan',[120,4,4,2],true],
      ['Andi Pratama','andi@contoh.com','3203010404040004','081322223333','Jl. Dr. Muwardi No. 8, Cianjur',-6.8260,107.1420,'2026-11-28','Disetujui',null,false],
      ['Rina Marlina','rina@contoh.com','3203010505050005','081333334444','Kp. Cibeber RT 04 RW 01, Cianjur',-6.8400,107.1700,'2026-11-18','Disetujui',[450,2,3,1],false],
      ['Joko Susilo','joko@contoh.com','3203010606060006','081344445555','Jl. Siliwangi No. 21, Cianjur',-6.8180,107.1500,'2026-12-03','Menunggu',null,false],
      ['Fitri Handayani','fitri@contoh.com','3203010707070007','081355556666','Perum Griya Asri Blok C, Cianjur',-6.8120,107.1360,'2026-10-05','Selesai',[80,5,5,3],true],
    ];
    foreach ($data as [$nama,$email,$nik,$hp,$alamat,$lat,$lng,$tgl,$status,$nilai,$lapor]) {
      $u = User::create(['name'=>$nama,'email'=>$email,'role'=>'pelanggan','password'=>$pw,'phone'=>$hp]);
      $f = ['feasibility_score'=>null,'feasibility'=>null,'feasibility_data'=>null];
      if ($nilai) { $r = Topsis::hitung(...$nilai);
        $f = ['feasibility_score'=>$r['c'],'feasibility'=>$r['layak']?'Layak':'Tidak layak',
              'feasibility_data'=>$r+['jarak'=>$nilai[0],'kabel'=>$nilai[1],'listrik'=>$nilai[2],'padat'=>$nilai[3]]]; }
      $reg = Registration::create(['user_id'=>$u->id,'nik'=>$nik,'phone'=>$hp,'ktp_address'=>$alamat,'install_address'=>$alamat,
        'lat'=>$lat,'lng'=>$lng,'ktp_photo'=>'ktp/contoh.svg','status'=>$status,'created_at'=>$tgl,'updated_at'=>$tgl]+$f);
      if ($status !== 'Menunggu') {
        $mulai = $email==='budi@contoh.com' ? '2025-12-12' : $tgl;
        $akhir = $email==='budi@contoh.com' ? '2026-12-31' : date('Y-m-d', strtotime("$tgl +1 year"));
        $c = Contract::create(['user_id'=>$u->id,'registration_id'=>$reg->id,'start_date'=>$mulai,'end_date'=>$akhir]);
        foreach (['2026-10'=>'Lunas','2026-11'=>'Lunas','2026-12'=>($email==='fitri@contoh.com'?'Lunas':'Belum dibayar')] as $per=>$st)
          Invoice::create(['user_id'=>$u->id,'contract_id'=>$c->id,'period'=>$per,'amount'=>200000,'due_date'=>"$per-10",'status'=>$st]);
      }
      if ($lapor) InstallReport::create(['registration_id'=>$reg->id,'technician_id'=>$tek->id,
        'report_date'=>$status==='Selesai'?'2026-11-14':'2026-11-18',
        'content'=>$status==='Selesai'?'Perangkat terpasang dan diuji stabil.':'Kabel ditarik, menunggu aktivasi.','device_data'=>'Router contoh, SN '.str_pad($reg->id,4,'0',STR_PAD_LEFT)]);
    }
  }
}