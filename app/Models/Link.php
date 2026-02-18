<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Link extends Model
{
    protected $table = 'link';

    protected $fillable = [
        'link'
    ];

    protected $casts = [
        'link' => 'string',
    ];

    public static function getLink()
    {
        return self::first()->link ?? null;
    }

    public static function updateLink($link)
    {
        $record = self::first();

        if ($record) {
            $record->link = $link;
            $record->save();
            return $record;
        }

        return self::create(['link' => $link]);
    }
}