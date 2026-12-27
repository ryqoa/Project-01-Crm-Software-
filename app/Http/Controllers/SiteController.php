<?php
namespace App\Http\Controllers;
use App\Models\{Room,Promotion};
class SiteController extends Controller {
 public function home(){ $rooms=Room::where('is_active',1)->take(3)->get(); $promos=Promotion::where('is_active',1)->whereDate('start_date','<=',today())->whereDate('end_date','>=',today())->get(); return view('home',compact('rooms','promos')); }
 public function rooms(){ $rooms=Room::where('is_active',1)->paginate(9); return view('rooms',compact('rooms')); }
 public function promotions(){ $promos=Promotion::where('is_active',1)->whereDate('start_date','<=',today())->whereDate('end_date','>=',today())->paginate(9); return view('promotions',compact('promos')); }
}
