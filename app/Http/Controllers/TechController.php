<?php
namespace App\Http\Controllers;
use App\Models\{Registration,InstallReport}; use App\Services\Topsis; use Illuminate\Http\Request;
class TechController extends Controller {
  function index(){ return view('tech.list', ['regs'=>Registration::with('user')->latest()->get()]); }
  function scoreForm(Registration $reg){ return view('tech.score', compact('reg')); }
  function score(Request $r, Registration $reg){
    $d = $r->validate(['jarak'=>'required|numeric|min:0','kabel'=>'required|integer|between:1,5','listrik'=>'required|integer|between:1,5','padat'=>'required|integer|between:1,5']);
    $res = Topsis::hitung($d['jarak'],$d['kabel'],$d['listrik'],$d['padat']);
    $reg->update(['feasibility_score'=>$res['c'],'feasibility'=>$res['layak']?'Layak':'Tidak layak','feasibility_data'=>$res+$d]);
    return redirect()->route('teknisi.status', $reg);
  }
  function status(Registration $reg){ return view('tech.status', ['reg'=>$reg,'res'=>$reg->feasibility_data]); }
  function setStatus(Request $r, Registration $reg){
    $r->validate(['status'=>'required|in:Menunggu,Dikerjakan,Selesai']);
    abort_if($r->status!=='Menunggu' && $reg->feasibility!=='Layak', 422, 'Lokasi belum dinilai layak.');
    $reg->update(['status'=>$r->status]); return back();
  }
  function reportForm(Registration $reg){ return view('tech.report', ['reg'=>$reg,'report'=>$reg->reports()->latest()->first()]); }
  function reportSave(Request $r, Registration $reg){
    $d = $r->validate(['report_date'=>'required|date','content'=>'required','device_data'=>'nullable']);
    InstallReport::updateOrCreate(['registration_id'=>$reg->id],$d+['technician_id'=>auth()->id()]);
    return redirect()->route('teknisi.index');
  }
}
