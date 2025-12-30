<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\FormFour;
use App\Models\Task;
use Illuminate\Http\Request;

class FormFourController extends Controller
{
    /**
     * GET single form (by task)
     */
    public function show(Task $task)
    {
        return FormFour::where('task_id', $task->id)->first();
    }

    /**
     * GET all FormFour records (REPORT)
     */
    public function index()
    {
        return FormFour::with('task.panel.batch')->latest()->get();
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
            'half_faulty_patch' => 'nullable|string',
            'half_pixel_faulty' => 'nullable|string',
            'half_fault_location' => 'nullable|string',
            'full_faulty_patch' => 'nullable|string',
            'full_pixel_faulty' => 'nullable|string',
            'full_fault_location' => 'nullable|string',
            'images.*' => 'image|max:2048',
            'is_completed' => 'boolean',
        ]);

        $form = FormFour::firstOrNew(['task_id' => $task->id]);

        // Images
        if ($request->hasFile('images')) {
            $paths = [];
            foreach ($request->file('images') as $img) {
                $paths[] = $img->store('forms/form_four', 'public');
            }
            $form->images = array_merge($form->images ?? [], $paths);
        }

        $form->fill([
            'panel_id' => $task->panel_id,
            'half_faulty_patch' => $request->half_faulty_patch,
            'half_pixel_faulty' => $request->half_pixel_faulty,
            'half_fault_location' => $request->half_fault_location,
            'full_faulty_patch' => $request->full_faulty_patch,
            'full_pixel_faulty' => $request->full_pixel_faulty,
            'full_fault_location' => $request->full_fault_location,
            'is_completed' => $request->boolean('is_completed'),
        ]);

        $form->save();

        return response()->json([
            'message' => 'Form Four saved successfully',
            'data' => $form
        ]);
    }
}
