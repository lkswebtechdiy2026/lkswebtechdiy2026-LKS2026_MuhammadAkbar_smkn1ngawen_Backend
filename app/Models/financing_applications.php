<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\User;
use App\Models\business_verifications;
use App\Models\installments;
use App\Models\ApplicationLog;

class financing_applications extends Model
{
    use HasUuids;
    protected $fillable = [
        'user_id',
        'business_verification_id',
        'jumlah_pembiayaan',
        'tenor_bulan',
        'tujuan_pembiayaan',
        'skor_kelayakan',
        'rekomendasi_limit',
        'catatan_analisis',
        'status',
        'submitted_at',
        'approved_at',
        'rejected_reason',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function business_verification(): BelongsTo
    {
        return $this->belongsTo(business_verifications::class, 'business_verification_id');
    }

    public function installments(): HasMany
    {
        return $this->hasMany(installments::class, 'financing_application_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(applications_logs::class, 'financing_application_id');
    }
}
