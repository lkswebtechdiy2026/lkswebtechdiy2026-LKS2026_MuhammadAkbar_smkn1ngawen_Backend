<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\financing_applications;
use App\Models\User;


class applications_logs extends Model
{
    protected $fillable = [
        'user_id',
        'application_id',
        'action',
        'notes',
    ];

    public function financing_application(): BelongsTo
    {
        return $this->belongsTo(financing_applications::class, 'financing_application_id');
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
