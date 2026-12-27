<?php
namespace App\Services;
use App\Models\{Guest,Room,Reservation};
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
class BookingService {
 public function create(array $data): Reservation {
  return DB::transaction(function() use($data) {
   $room=Room::whereKey($data['room_id'])->lockForUpdate()->firstOrFail();
   abort_unless($room->is_active,404);
   if((int)$data['guest_count']>$room->capacity) throw ValidationException::withMessages(['guest_count'=>'Jumlah tamu melebihi kapasitas kamar.']);
   $busy=Reservation::where('room_id',$room->id)->whereIn('status',['pending','confirmed'])
    ->where('check_in','<',$data['check_out'])->where('check_out','>',$data['check_in'])->count();
   if($busy >= $room->quantity) throw ValidationException::withMessages(['room_id'=>'Kamar tidak tersedia pada tanggal tersebut.']);
   $guest=Guest::updateOrCreate(['email'=>strtolower($data['email'])],array_filter(['full_name'=>$data['full_name'],'phone'=>$data['phone'],'birthday'=>$data['birthday']??null,'preferences'=>$data['preferences']??null,'guest_segment'=>$data['guest_segment']??'dewasa'],fn($value)=>$value!==null));
   $nights=\Carbon\Carbon::parse($data['check_in'])->diffInDays(\Carbon\Carbon::parse($data['check_out']));
   return Reservation::create(['reservation_code'=>'HCR-'.strtoupper(Str::random(8)),'guest_id'=>$guest->id,'room_id'=>$room->id,'check_in'=>$data['check_in'],'check_out'=>$data['check_out'],'guest_count'=>$data['guest_count'],'total_price'=>$nights*$room->price_per_night,'status'=>'pending','special_request'=>$data['special_request']??null]);
  });
 }
}
