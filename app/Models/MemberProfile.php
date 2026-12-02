<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemberProfile extends Model
{
    protected $fillable = [
    'user_id',
    'student_number',
    'course_year',
    'section',
    'contact_number',
    'bio',
    'roles',
    'birthdate',
    'student_status',
    'avatar_path'
];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
}
