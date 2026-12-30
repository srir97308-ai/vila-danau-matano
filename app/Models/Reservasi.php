<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Reservasi extends Model {
 protected $table='reservasi';
 protected $fillable=['unit_vila_id','kode_reservasi','nama_tamu','email','no_telepon','tanggal_masuk','tanggal_keluar','jumlah_tamu','total_harga','catatan','status'];
 protected function casts(): array { return ['tanggal_masuk'=>'date','tanggal_keluar'=>'date']; }
 public function unit(): BelongsTo { return $this->belongsTo(UnitVila::class,'unit_vila_id'); }
}
