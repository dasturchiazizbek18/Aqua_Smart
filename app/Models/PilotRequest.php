<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PilotRequest extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'organization_type',
        'note',
        'status',
    ];

    public function organizationLabel(): string
    {
        return match ($this->organization_type) {
            'school' => "Maktab / O'quv markazi",
            'home' => 'Xususiy xonadon',
            'investor' => 'Investor / Hamkorlik',
            default => 'Boshqa',
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'new' => 'yangi',
            'contacted' => "bog'lanildi",
            'approved' => 'tasdiqlandi',
            default => $this->status,
        };
    }
}
