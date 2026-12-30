<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo,HasMany,BelongsToMany};
class Vila extends Model {
 protected $table='vila';
 protected $fillable=['user_id','nama_vila','slug','deskripsi','alamat','jarak_danau_m','kontak','gambar_sampul','status'];
 public function pengelola(): BelongsTo { return $this->belongsTo(User::class,'user_id'); }
 public function units(): HasMany { return $this->hasMany(UnitVila::class,'vila_id'); }
 public function galeri(): HasMany { return $this->hasMany(GaleriVila::class,'vila_id'); }
 public function fasilitas(): BelongsToMany { return $this->belongsToMany(Fasilitas::class,'vila_fasilitas','vila_id','fasilitas_id'); }
}
