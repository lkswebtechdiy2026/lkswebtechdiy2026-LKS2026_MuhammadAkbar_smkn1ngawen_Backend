<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class business_verifications extends Model
{
    use HasFactory  ,HasUuids; 
    protected $fillable = [
        'user_id',
        'nama_usaha',
        'nib',
        'npwp',
        'omset_bulanan',
        'jumlah_karyawan',
        'lama_usaha_tahun',
        'status',
        'reject_reason',
        'verified_by',
        'verified_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

        public function financing_applications()
        {
            return $this->hasMany(financing_applications::class, 'business_verification_id');
        }

}
