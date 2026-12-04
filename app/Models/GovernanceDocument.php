<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovernanceDocument extends Model
{
    public const TYPES = ['constitution' => 'Constitution', 'bylaws' => 'Bylaws', 'other' => 'Other'];

    protected $fillable = ['title', 'type', 'description', 'created_by'];

    public function versions()
    {
        return $this->hasMany(GovernanceDocumentVersion::class)->orderByDesc('version_no');
    }

    public function latestVersion()
    {
        return $this->hasOne(GovernanceDocumentVersion::class)->ofMany('version_no', 'max');
    }
}
