<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo,HasMany};
class UnitVila extends Model {
 protected $table='unit_vila'; protected $fillable=['vila_id','nama_unit','kapasitas','harga_per_malam','keterangan'];
 public function vila(): BelongsTo { return $this->belongsTo(Vila::class,'vila_id'); }
 public function reservasi(): HasMany { return $this->hasMany(Reservasi::class,'unit_vila_id'); }
}
