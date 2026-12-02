<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovernanceDocumentVersion extends Model
{
    protected $fillable = [
        'governance_document_id', 'version_no', 'file_path', 'original_name',
        'file_size', 'change_notes', 'effective_on', 'uploaded_by',
    ];

    protected $casts = ['effective_on' => 'date'];

    public function document()
    {
        return $this->belongsTo(GovernanceDocument::class, 'governance_document_id');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
