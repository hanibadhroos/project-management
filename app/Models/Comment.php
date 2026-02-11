<?php

namespace App\Models;

use App\Traits\CommonQueryScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    use CommonQueryScopes;

    protected $fillable =[
        'id', 'body', 'task_id', 'user_id'
    ];


    public function task(){
        return $this->belongsTo(Task::class);
    }

    public function posted_by(){
        return $this->belongsTo(User::class);
    }
}
