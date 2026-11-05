<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConferenceEntry extends Model
{
    protected $primaryKey = 'sid';

    protected $guarded = [
        'sid',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'paid_at' => 'datetime',
        'deposit_due' => 'date',
    ];

    public function conference()
    {
        return $this->belongsTo(Conference::class, 'conference_sid', 'sid');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_sid', 'sid')->withTrashed();
    }
}
