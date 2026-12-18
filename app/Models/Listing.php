<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Listing extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'category_id',
        'title',
        'slug',
        'description',
        'price',
        'price_type',
        'location',
        'is_approved',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_approved' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function inquiries()
    {
        return $this->hasMany(Inquiry::class);
    }

    public function getPriceLabelAttribute()
    {
        if (!$this->price) {
            return 'Negotiable';
        }

        return 'Rs. ' . number_format($this->price, 2) . match ($this->price_type) {
            'per_hour' => ' / hour',
            'per_project' => ' / project',
            default => '',
        };
    }
}