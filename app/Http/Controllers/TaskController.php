<?php

namespace App\Http\Controllers;

use App\Models\FormFive;
use App\Models\FormFour;
use App\Models\FormOne;
use App\Models\FormThree;
use App\Models\FormTwo;
use App\Models\Panel;
use App\Models\Task;
use App\Models\UserProgress;
use Illuminate\Http\Request;
class TaskController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Admin sees all tasks
        if ($user->role === 'admin') {
            return Task::with('panel.batch', 'assignedUser')
                ->latest()
                ->get();
        }

        // Tech sees only assigned tasks
        return Task::with('panel.batch')
            ->where('assigned_to', $user->id)
            ->latest()
            ->get();
    }

    public function assign(Request $request)
    {
        $request->validate([
            'panel_id'=>'required|exists:panels,id',
            'tech_id'=>'required|exists:users,id'
        ]);

        $panel = Panel::findOrFail($request->panel_id);

        $task = Task::create([
            'panel_id'   => $panel->id,
            'cycle'      => $panel->current_cycle,
            'assigned_to'=> $request->tech_id,
            'assigned_by'=> auth()->id(),
        ]);

        $panel->update(['status'=>'in_progress']);

        return $task;
    }


    public function submit(Task $task)
    {
        if(!$task->allFormsCompleted()){
            return response()->json(['message'=>'Complete all forms'],422);
        }

        $task->update([
            'status'=>'submitted',
            'submitted_at'=>now()
        ]);

        $task->panel->update(['status'=>'submitted']);

        return response()->json(['message'=>'Task submitted']);
    }
    public function approve(Task $task)
    {
        $task->update([
            'status'=>'approved',
            'approved_at'=>now()
        ]);

        $task->panel->update(['status'=>'approved']);

        // ✅ increment dispatched count
        $task->panel->batch->increment('dispatched_count');

        UserProgress::where('user_id',$task->assigned_to)
            ->increment('completed_tasks');

        return response()->json(['message'=>'Approved']);
    }

    public function allForms(Task $task)
    {
        // Optional safety: tech can only view their own task
        if (auth()->user()->role === 'tech' && $task->assigned_to !== auth()->id()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        return response()->json([
            'task_id' => $task->id,
            'panel_id' => $task->panel_id,

            'form_one' => FormOne::where('task_id', $task->id)->first(),
            'form_two' => FormTwo::where('task_id', $task->id)->first(),
            'form_three' => FormThree::where('task_id', $task->id)->first(),
            'form_four' => FormFour::where('task_id', $task->id)->first(),
            'form_five' => FormFive::where('task_id', $task->id)->first(),
        ]);
    }
    public function reject(Request $request, Task $task)
    {
        // Only admin can reject
        if (auth()->user()->role !== 'admin') {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $request->validate([
            'reason' => 'nullable|string|max:500'
        ]);

        $task->update([
            'status' => 'rejected',
        ]);

        $task->panel->update([
            'status' => 'in_progress',
        ]);

        return response()->json([
            'message' => 'Task rejected',
            'task_id' => $task->id
        ]);
    }

}

