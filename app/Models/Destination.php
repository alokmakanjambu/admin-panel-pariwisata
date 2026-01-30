<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Destination extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'address',
        'latitude',
        'longitude',
        'price',
        'operating_hours',
        'operating_days',
        'category_id',
        'status',
        'views_count',
        'rating_average',
        'created_by',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'price' => 'decimal:2',
        'operating_hours' => 'array',
        'operating_days' => 'array',
        'views_count' => 'integer',
        'rating_average' => 'decimal:1',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($destination) {
            if (empty($destination->slug)) {
                $destination->slug = Str::slug($destination->name);
            }
        });
    }

    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function galleries()
    {
        return $this->hasMany(Gallery::class)->orderBy('order');
    }

    public function primaryImage()
    {
        return $this->hasOne(Gallery::class)->where('is_primary', true);
    }

    public function facilities()
    {
        return $this->belongsToMany(Facility::class, 'destination_facility')
            ->withTimestamps();
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function approvedReviews()
    {
        return $this->hasMany(Review::class)->where('status', 'approved');
    }

    public function visitors()
    {
        return $this->hasMany(Visitor::class);
    }

    // Accessors
    public function getPrimaryImageUrlAttribute()
    {
        $primary = $this->primaryImage;
        if ($primary) {
            return asset('storage/' . $primary->image_path);
        }
        
        $firstGallery = $this->galleries()->first();
        return $firstGallery ? asset('storage/' . $firstGallery->image_path) : asset('images/placeholder.jpg');
    }

    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopePopular($query)
    {
        return $query->orderByDesc('views_count');
    }

    public function scopeHighRated($query)
    {
        return $query->orderByDesc('rating_average');
    }

    // Methods
    public function incrementViews()
    {
        $this->increment('views_count');
    }

    public function updateRatingAverage()
    {
        $average = $this->approvedReviews()->avg('rating') ?? 0;
        $this->update(['rating_average' => round($average, 1)]);
    }
}
