<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'company_name',
        'slug',
        'description',
        'registration_no',
        'phone',
        'website',
        'address',
        'city',
        'logo',
        'is_verified',
        'is_active',
        'verified_at',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'is_active' => 'boolean',
        'verified_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function listings()
    {
        return $this->hasMany(Listing::class);
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function inquiries()
    {
        return $this->hasMany(Inquiry::class);
    }

    public function approvedListings()
    {
        return $this->listings()->where('is_approved', true)->where('is_active', true);
    }

    public function getLogoUrlAttribute()
    {
        if ($this->logo) {
            if (file_exists(public_path('images/' . $this->logo))) {
                return asset('images/' . $this->logo);
            }

            return asset('storage/' . $this->logo);
        }
        return asset('images/company-placeholder.svg');
    }
}