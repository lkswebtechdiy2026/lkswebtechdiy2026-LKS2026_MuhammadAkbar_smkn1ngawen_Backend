<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\User;
use App\Models\business_verifications;
use App\Models\financing_applications;
use App\Models\applications_logs;

class installments extends Model
{
    use HasUuids;
    protected $fillable = [
        'financing_application_id',
        'amount',
        'due_date',
        'status',
        'paid_at',
    ];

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
