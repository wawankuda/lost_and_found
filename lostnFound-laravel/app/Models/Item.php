<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'Aksesoris',
        'Perlengkapan',
        'Elektronik',
        'Identitas',
        'Tas',
        'Lainnya',
    ];

    protected $fillable = [
        'user_id',
        'name',
        'category',
        'type',
        'location',
        'reported_date',
        'description',
        'status',
        'image',
        'reporter',
        'whatsapp',
    ];

    protected function casts(): array
    {
        return [
            'reported_date' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getFormattedDateAttribute(): string
    {
        return Carbon::parse($this->reported_date)->locale('id')->translatedFormat('d F Y');
    }

    public function getImageUrlAttribute(): string
    {
        if (! $this->image) {
            return 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=800';
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        return asset('storage/' . $this->image);
    }

    public function getWhatsappUrlAttribute(): string
    {
        $number = preg_replace('/[^0-9]/', '', $this->whatsapp);
        if (str_starts_with($number, '0')) {
            $number = '62' . substr($number, 1);
        }

        $message = rawurlencode("Halo {$this->reporter}, saya ingin bertanya mengenai laporan {$this->name} di LostnFound.");

        return "https://wa.me/{$number}?text={$message}";
    }
}
