<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\{User,Fasilitas,Vila,UnitVila};
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class DatabaseSeeder extends Seeder {
 public function run(): void {
  User::updateOrCreate(['email'=>'admin@vilamatano.test'],['name'=>'Administrator','password'=>Hash::make('admin12345'),'role'=>'admin','no_telepon'=>'']);
  User::updateOrCreate(['email'=>'pengelola@vilamatano.test'],['name'=>'Pengelola Vila','password'=>Hash::make('pengelola123'),'role'=>'pengelola','no_telepon'=>'']);
  foreach(['Wi-Fi','Dapur','AC','Parkir','Dermaga','Area BBQ'] as $f) Fasilitas::firstOrCreate(['nama_fasilitas'=>$f]);
  $owner=User::where('email','pengelola@vilamatano.test')->first();
  $samples=[
   ['Vila Tepi Danau A','Jl. Danau Matano, Sorowako',150,650000,4,'Penginapan nyaman dengan suasana dekat Danau Matano.',['Wi-Fi','Dapur','AC','Parkir']],
   ['Vila Bukit C','Kawasan Sorowako, Nuha',800,500000,4,'Vila bernuansa alam dengan pemandangan hijau.',['Wi-Fi','Parkir']],
   ['Vila Pinus E','Sorowako, Luwu Timur',500,450000,6,'Tempat menginap tenang untuk keluarga dan rombongan.',['Wi-Fi','Dapur','Parkir']]
  ];
  foreach($samples as [$name,$address,$distance,$price,$capacity,$desc,$fac]) {
   $v=Vila::firstOrCreate(['slug'=>Str::slug($name)],['user_id'=>$owner->id,'nama_vila'=>$name,'deskripsi'=>$desc,'alamat'=>$address,'jarak_danau_m'=>$distance,'kontak'=>'081234567890','status'=>'terbit']);
   UnitVila::firstOrCreate(['vila_id'=>$v->id,'nama_unit'=>'Unit Utama'],['kapasitas'=>$capacity,'harga_per_malam'=>$price,'keterangan'=>'Harga contoh untuk demonstrasi.']);
   $v->fasilitas()->sync(Fasilitas::whereIn('nama_fasilitas',$fac)->pluck('id'));
  }
 }
}
