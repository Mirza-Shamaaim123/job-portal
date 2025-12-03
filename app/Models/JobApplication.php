<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JobApplication extends Model
{
    //
    use HasFactory;
    public function job(){
        return $this->belongsTo(Job::class);
    }


   // relation for user name or email
   public function user(){
       return $this->belongsTo(User::class);
   }
   

    public function employer(){
       return $this->belongsTo(User::class,'employer_id');
   }

   protected $fillable = [
    'job_id',
    'user_id',
    'employer_id',
    'name',
    'email',
    'cv',
    'applied_date',
];


     
}
