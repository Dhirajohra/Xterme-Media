<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\FormOne;
use App\Models\Task;
use Illuminate\Http\Request;

class FormOneController extends Controller
{
    /**
     * GET single form by task
     */
    public function show(Task $task)
    {
        return FormOne::where('task_id', $task->id)->first();
    }

    /**
     * GET all FormOne records (REPORT)
     */
    public function index()
    {
        return FormOne::with('task.panel.batch')->latest()->get();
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
            'device_no' => 'required|string',
            'panel_side' => 'nullable|string',
            'faulty_patch' => 'nullable|string',
            'pixel_faulty' => 'nullable|integer',
            'faulty_location' => 'nullable|string',
            'images.*' => 'image|max:2048',
            'is_completed' => 'boolean',
        ]);

        $form = FormOne::firstOrNew(['task_id' => $task->id]);

        // Images
        if ($request->hasFile('images')) {
            $paths = [];

            foreach ($request->file('images') as $img) {
                $paths[] = $img->store('forms/form_one', 'public');
            }

            $form->images = array_merge($form->images ?? [], $paths);
        }

        $form->fill([
            'panel_id' => $task->panel_id,
            'device_no' => $request->device_no,
            'panel_side' => $request->panel_side,
            'faulty_patch' => $request->faulty_patch,
            'pixel_faulty' => $request->pixel_faulty,
            'faulty_location' => $request->faulty_location,
            'is_completed' => $request->boolean('is_completed'),
        ]);

        $form->save();

        return response()->json([
            'message' => 'Form One saved',
            'data' => $form
        ]);
    }
}

