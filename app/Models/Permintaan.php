<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Permintaan extends Model
{
    protected $fillable = ['kode', 'jenis_surat_id', 'catatan'];

    protected static function booted(): void
    {
        static::creating(function (Permintaan $permintaan): void {
            $permintaan->kode ??= 'SR-'.Str::uuid();
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jenisSurat(): BelongsTo
    {
        return $this->belongsTo(JenisSurat::class);
    }
}
