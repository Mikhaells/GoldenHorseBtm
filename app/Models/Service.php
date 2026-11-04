<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['name', 'description', 'price', 'price_note', 'icon', 'image_path', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected function priceFormatted(): Attribute
    {
        return Attribute::make(get: function () {
            $note = trim((string) $this->price_note);
            $price = $this->price === null ? '' : trim((string) $this->price);

            if ($price === '') {
                return $note !== '' ? $note : '-';
            }

            if ((int) $price === 0 && $note !== '') {
                return $note;
            }

            $formatted = 'Rp ' . number_format((int) $price, 0, ',', '.');

            return $note !== '' ? $formatted . ' ' . $note : $formatted;
        });
    }
}
