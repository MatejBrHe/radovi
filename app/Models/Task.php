<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Task extends Model
{
    use HasFactory;

    // Fields that can be mass-assigned
    protected $fillable = [
        'title',
        'title_en',
        'short_description',
        'study_type',
        'professor_id',
    ];

    /**
     * Optional: define relationship to the User (professor)
     */
    public function professor()
    {
        return $this->belongsTo(User::class, 'professor_id');
    }

	public function students()
	{
    	return $this->belongsToMany(User::class, 'student_task', 'task_id', 'student_id')->withPivot('status', 'priority')->withTimestamps();
	}

}
