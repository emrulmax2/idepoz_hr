<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserDetail extends Model
{
    use HasFactory;

    protected $table = 'user_details';

    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'date_of_birth',
        'address_line_1',
        'address_line_2',
        'postcode',
        'city',
        'state',
        'country',
        'photo_path',
        'proof_of_identity_photo_front',
        'proof_of_identity_photo_back',
        'created_by',
        'updated_by',
        'current_address_id',
        'permanent_address_id',
        'id_type',
        'id_number',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function currentAddress()
    {
        return $this->belongsTo(Address::class, 'current_address_id');
    }
    public function permanentAddress()
    {
        return $this->belongsTo(Address::class, 'permanent_address_id');
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getPhotoUrlAttribute()
    {
        return $this->photo_path ? \Illuminate\Support\Facades\Storage::url($this->photo_path) : null;
    }
    public function getProofOfIdentityPhotoFrontUrlAttribute()
    {
        return $this->proof_of_identity_photo_1 ? \Illuminate\Support\Facades\Storage::url($this->proof_of_identity_photo_1) : null;
    }
    public function getProofOfIdentityPhotoBackUrlAttribute()
    {
        return $this->proof_of_identity_photo_2 ? \Illuminate\Support\Facades\Storage::url($this->proof_of_identity_photo_2) : null;
    }
}
