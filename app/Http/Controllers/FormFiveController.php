<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\FormFive;
use App\Models\Task;
use Illuminate\Http\Request;

class FormFiveController extends Controller
{
    /**
     * GET single form (by task)
     */
    public function show(Task $task)
    {
        return FormFive::where('task_id', $task->id)->first();
    }

    /**
     * GET all FormFive records (REPORT)
     */
    public function index()
    {
        return FormFive::with('task.panel.batch')->latest()->get();
    }

    /**
     * CREATE or UPDATE
     */
    public function storeOrUpdate(Request $request, Task $task)
    {
        if (in_array($task->status, ['submitted', 'approved'])) {
            return response()->json([
                'message' => 'Task is locked, forms cannot be modified'
            ], 422);
        }
        $user = auth()->user();

        if ($task->status === 'approved') {
            return response()->json(['message' => 'Task is locked'], 422);
        }

        if ($user->isTech() && $task->assigned_to !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'Device_status' => 'required|in:in_debugging',
            'Aging_status' => 'required|in:pending,completed',
            'qc_status' => 'required|in:un_checked,checked',
            'remarks' => 'nullable|string',
            'images.*' => 'image|max:2048',
        ]);

        $form = FormFive::firstOrNew(['task_id' => $task->id]);

        if ($request->hasFile('images')) {
            $paths = [];
            foreach ($request->file('images') as $img) {
                $paths[] = $img->store('forms/form_five', 'public');
            }
            $form->images = array_merge($form->images ?? [], $paths);
        }

        $form->fill([
            'panel_id' => $task->panel_id,
            'Device_status' => $request->Device_status,
            'Aging_status' => $request->Aging_status,
            'qc_status' => $request->qc_status,
            'remarks' => $request->remarks,
            'is_completed' => $request->boolean('is_completed'),
        ]);

        $form->save();

        return response()->json([
            'message' => 'Form Five saved successfully',
            'data' => $form
        ]);
    }
}
