<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Task;
use Illuminate\Http\Request;

class CommentController extends Controller
{

    public function index($task_id)
    {
        $comments = Comment::where('task_id',$task_id)->with('user')->get();
        return response()->json($comments);
    }

    public function store(Request $request,$task_id)
    {
        $request->validate(['body'=>'required|string']);
        $task = Task::find($task_id);
        if(!$task) return response()->json(['message'=>'Task not found'],404);

        $comment = Comment::create([
            'body'=>$request->body,
            'task_id'=>$task_id,
            'user_id'=>$request->user()->id,
        ]);

        return response()->json($comment,201);
    }


}
