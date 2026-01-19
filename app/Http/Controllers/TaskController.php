<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
class TaskController extends Controller
{
    public function index(){
        return Task::latest()->get();
    }

    public function store(Request $request){
        $request->validate([
            'title'=>'required|string'
        ]);

        return Task::create([
        'title'=>$request->title
        ]);
    }

    public function destroy($id){
        Task::findorFail($id)->delete();
        return response()->json(['message'=>'deleted']);
    }

    public function update(Request $request, $id){
        $request->validate([
            'title' => 'required'
        ]);

        $task = Task::findorFail($id);
        $task->update(['title' => $request->title]);
        return $task;
    }
}
