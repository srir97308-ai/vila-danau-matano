<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GaleriVila extends Model
{
    protected $table = 'galeri_vila';

    protected $fillable = [
        'vila_id',
        'user_id',
        'judul',
        'berkas',
        'keterangan',
    ];

    public function vila(): BelongsTo
    {
        return $this->belongsTo(Vila::class, 'vila_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
