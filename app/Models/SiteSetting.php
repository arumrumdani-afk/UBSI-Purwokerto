<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class SiteSetting extends Model
{
    protected $guarded = ['id'];

    public function getLogoUrlAttribute(): string
    {
        return ! $this->logo_path || str_starts_with($this->logo_path, 'images/')
            ? asset($this->logo_path ?: 'images/logo-bsi.webp')
            : Storage::disk('public')->url($this->logo_path);
    }

    public function getWhatsappUrlAttribute(): string
    {
        return 'https://wa.me/'.preg_replace('/\D/', '', $this->whatsapp);
    }
}
