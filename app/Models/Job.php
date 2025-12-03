<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Job extends Model
{
    //
    use HasFactory;
    
    protected $guarded = [];
        public function jobType(){
        return $this->belongsTo(JobType::class);
    }
    
    
    
    
    public function category(){
        return $this->belongsTo(Category::class, 'category_id');
    }
    public function applications(){
        return $this->hasMany(JobApplication::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function employer()
{
    return $this->belongsTo(User::class, 'employer_id'); // or 'user_id' if your employer is stored in users table
}



    
}
