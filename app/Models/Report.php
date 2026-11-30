<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    public const TYPES = [
        'members' => 'Member Roster',
        'documents' => 'Document Inventory',
        'announcements' => 'Announcement History',
    ];

    protected $fillable = ['generated_by', 'title', 'type', 'date_from', 'date_to', 'row_count', 'data'];

    protected $casts = ['data' => 'array', 'date_from' => 'date', 'date_to' => 'date'];

    public function generator()
    {
        return $this->belongsTo(User::class, 'generated_by');
    }
}
