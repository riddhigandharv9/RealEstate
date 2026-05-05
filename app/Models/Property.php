<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'price',
        'location',
        'city',
        'state',
        'property_type',
        'bedrooms',
        'bathrooms',
        'area',
        'status',
        'featured',
    ];

    protected $appends = ['beds', 'baths', 'sqft', 'type', 'rent_or_sale', 'image', 'agent'];

    public function getBedsAttribute() { return $this->bedrooms; }
    public function getBathsAttribute() { return $this->bathrooms; }
    public function getSqftAttribute() { return $this->area; }
    public function getTypeAttribute() { return 'house'; }
    public function getRentOrSaleAttribute() { return $this->property_type; }
    public function getImageAttribute() { 
        return $this->images->first() ? $this->images->first()->image_path : '/website/images/home-hero.png';
    }
    public function getAgentAttribute() {
        return [
            'name' => $this->user->name ?? 'Owner',
            'role' => $this->user->role ?? 'agent',
            'avatar' => $this->user->profile_image ?? '/website/images/default-avatar.png'
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function images()
    {
        return $this->hasMany(PropertyImage::class);
    }

    public function inquiries()
    {
        return $this->hasMany(Inquiry::class);
    }
}
