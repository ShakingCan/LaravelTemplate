<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfficerAssignment extends Model
{
    protected $fillable = ['user_id', 'officer_position_id', 'academic_term_id', 'assigned_by', 'notes'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function position()
    {
        return $this->belongsTo(OfficerPosition::class, 'officer_position_id');
    }

    public function term()
    {
        return $this->belongsTo(AcademicTerm::class, 'academic_term_id');
    }

    public function assigner()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
}
