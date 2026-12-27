<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder; use App\Models\{User,Room,Promotion};
class DatabaseSeeder extends Seeder {
 public function run():void {
  User::updateOrCreate(['email'=>'admin@hotelcrm.test'],['name'=>'Administrator','password'=>'Admin123!','is_admin'=>true]);
  foreach([
   ['name'=>'Deluxe Room','description'=>'Kamar nyaman dengan tempat tidur queen dan kamar mandi pribadi.','capacity'=>2,'price_per_night'=>650000,'quantity'=>8,'image_url'=>'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=1200&q=80','is_active'=>true],
   ['name'=>'Executive Suite','description'=>'Suite luas dengan ruang duduk terpisah dan fasilitas premium.','capacity'=>3,'price_per_night'=>1250000,'quantity'=>4,'image_url'=>'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=1200&q=80','is_active'=>true],
   ['name'=>'Family Room','description'=>'Kamar keluarga yang lega dengan kapasitas hingga empat orang.','capacity'=>4,'price_per_night'=>980000,'quantity'=>3,'image_url'=>'https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=1200&q=80','is_active'=>true]
  ] as $room) Room::firstOrCreate(['name'=>$room['name']],$room);
  foreach ([
   ['title'=>'Christmas & New Year Escape','description'=>'Rayakan liburan akhir tahun dengan pengalaman menginap spesial dan suasana meriah.','discount_percent'=>20,'start_date'=>today(),'end_date'=>today()->addWeeks(3)],
   ['title'=>'Early Booking Special','description'=>'Pesan lebih awal untuk tanggal pilihan dan dapatkan harga istimewa.','discount_percent'=>15,'start_date'=>today(),'end_date'=>today()->addMonths(12)],
   ['title'=>'Family Staycation','description'=>'Paket keluarga dengan kenyamanan ekstra untuk waktu berkualitas bersama.','discount_percent'=>18,'start_date'=>today(),'end_date'=>today()->addMonths(12)],
   ['title'=>'Weekday Recharge','description'=>'Nikmati suasana lebih tenang dan harga spesial untuk menginap di hari kerja.','discount_percent'=>12,'start_date'=>today(),'end_date'=>today()->addMonths(12)],
   ['title'=>'Long Stay Privilege','description'=>'Menginap lebih lama dengan harga spesial untuk perjalanan bisnis dan liburan.','discount_percent'=>25,'start_date'=>today(),'end_date'=>today()->addMonths(12)],
   ['title'=>'Birthday Treat','description'=>'Rayakan hari spesial dengan penawaran ulang tahun untuk member.','discount_percent'=>15,'start_date'=>today(),'end_date'=>today()->addMonths(12)],
  ] as $promotion) {
   Promotion::firstOrCreate(['title'=>$promotion['title']],$promotion+['is_active'=>true]);
  }
 }
}
