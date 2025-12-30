<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\FormThree;
use App\Models\Task;
use Illuminate\Http\Request;

class FormThreeController extends Controller
{
    /**
     * GET single form (by task)
     */
    public function show(Task $task)
    {
        return FormThree::where('task_id', $task->id)->first();
    }

    /**
     * GET all FormThree records (REPORT)
     */
    public function index()
    {
        return FormThree::with('task.panel.batch')->latest()->get();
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

        // Lock after approval
        if ($task->status === 'approved') {
            return response()->json(['message' => 'Task is locked'], 422);
        }

        // Tech restrictions
        if ($user->isTech() && $task->assigned_to !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'ic_qc' => 'nullable|string',
            'ic_qc_remark' => 'nullable|string',
            'full_fitting' => 'nullable|string',
            'silicon_applying' => 'nullable|string',
            'images.*' => 'image|max:2048',
            'is_completed' => 'boolean',
        ]);

        $form = FormThree::firstOrNew(['task_id' => $task->id]);

        // Handle images
        if ($request->hasFile('images')) {
            $paths = [];
            foreach ($request->file('images') as $img) {
                $paths[] = $img->store('forms/form_three', 'public');
            }
            $form->images = array_merge($form->images ?? [], $paths);
        }

        $form->fill([
            'panel_id' => $task->panel_id,
            'ic_qc' => $request->ic_qc,
            'ic_qc_remark' => $request->ic_qc_remark,
            'full_fitting' => $request->full_fitting,
            'silicon_applying' => $request->silicon_applying,
            'is_completed' => $request->boolean('is_completed'),
        ]);

        $form->save();

        return response()->json([
            'message' => 'Form Three saved successfully',
            'data' => $form
        ]);
    }
}
