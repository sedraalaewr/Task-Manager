<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Category;
use App\Models\Task;
use App\Models\User;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
  public function addToFavorites($taskId)
  {
    Task::findOrFail($taskId);
    Auth::user()->favoriteTasks()->syncWithoutDetaching($taskId);
    return response()->json(['message'=>'Task added to favorites'],200);
  }

  public function removeFromFavorites($taskId)
  {
    Task::findOrFail($taskId);
    Auth::user()->favoriteTasks()->detach($taskId);
    return response()->json(['message'=>'Task removed from  favorites'],200);
  }

  public function getFavoriteTask(){
    $tasks=Auth::user()->favoriteTasks()->get();
     return response()->json($tasks,200);
  }



  public function getTasksByPriority()
  {
    $tasks=Auth::user()->tasks()->orderByRaw("FIELD(priority,'high','medium','low')")->get();
        return response()->json($tasks,200);
  }
  

  public function getTasksByPriorityRequest(Request $request)
  {
    
   $validated=$request->validate([
    'sort'=>'required|in:asc,desc'
   ]);
   
   if($validated['sort']=='asc'){
     $tasks=Auth::user()->tasks()->orderByRaw("FIELD(priority,'high','medium','low')")->get();
        return response()->json($tasks,200);
   }
   else{
     $tasks=Auth::user()->tasks()->orderByRaw("FIELD(priority,'low','medium','high')")->get();
        return response()->json($tasks,200);
   }
  }

     public function getAllTasks()
     {
      $tasks=Task::all();
        return response()->json($tasks,200);
    } 

    public function getCategoriesTasks($categoryId){
      $tasks=Category::findOrFail($categoryId)->tasks;
      return response()->json($tasks,200);
    }

 
    public function getTaskCategories($taskId){
       $categories= Task::findOrFail($taskId)->categories;
       return response()->json($categories,200);
    }   



    public function addCategoriesToTask(Request $request,$taskId){
       $task=Task::findOrFail($taskId);
       $task->categories()->attach($request->category_id) ; 
       return response()->json('category attached successfully',200);
    }


    public function getTaskUser($id){
       $user_id= Auth::user()->id;
       $task=Task::findOrFail($id);
     if($task->user_id !=$user_id)
       return response()->json(['message'=>'Unauthurized'],403);

       $user=$task->user;
       return response()->json($user,200);
    } 
     public function index(){
      $tasks=Auth::user()->tasks;
        return response()->json($tasks,200);
    } 
    public function store(StoreTaskRequest $request){
         $user_id= Auth::user()->id;
         $validatedData=$request->validated();
         $validatedData['user_id']=$user_id;
            $task= Task::create($validatedData);
        return response()->json($task,201);
    }
    public function upDate(UpdateTaskRequest $request,$id){
         $user_id=Auth::user()->id;
         $task=Task::findOrFail($id);
           if($task->user_id !=$user_id)
               return response()->json(['message'=>'Unauthurized'],403);

                $task->update($request->validated());
           return response()->json($task,200);
    }
    public function stor1(Request $request){
        $task=new Task();
        $task->title=$request->title;
        $task->description=$request->description;
        $task->priority=$request->priority;
        $task->save();
        return response()->json($task,201);
    }
    public function show($id){
      $user_id=Auth::user()->id;
      $task=Task::findOrFail($id);
     if($task->user_id !=$user_id)
       return response()->json(['message'=>'Unauthurized'],403);

    return response()->json($task,200);
    }
    public function destroy($id){
      try{
     // $user_id=Auth::user()->id;
      $task=Task::findOrFail($id);
    // if(!$task->user_id !=$user_id)
      // return response()->json(['message'=>'Unauthurized'],403);
       $task->delete();
       return response()->json('Task deleted successfully',200);
      }
      catch(ModelNotFoundException $m){
                return response()->json([
          'error'=>'Task not found',
          'details'=>$m->getMessage()
        ],404);
      }
      catch(Exception $m){
        return response()->json([
          'error'=>'something went wrong while delating the task',
          'details'=>$m->getMessage()
        ],404);
      }
    }
}
 