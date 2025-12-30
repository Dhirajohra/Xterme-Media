<?php

namespace App\Http\Controllers;

use App\Models\FormTwo;
use App\Models\Task;
use Illuminate\Http\Request;

class FormTwoController extends Controller
{
    public function show(Task $task)
    {
        return FormTwo::where('task_id', $task->id)->first();
    }

    public function index()
    {
        return FormTwo::with('task.panel.batch')->latest()->get();
    }

    public function storeOrUpdate(Request $request, Task $task)
    {
        if (in_array($task->status, ['submitted', 'approved'])) {
            return response()->json([
                'message' => 'Task is locked, forms cannot be modified'
            ], 422);
        }
        if ($task->status === 'approved') {
            return response()->json(['message'=>'Locked'],422);
        }

        $request->validate([
            'barcode'=>'required|string',
            'images.*'=>'image|max:2048',
            'is_completed'=>'boolean'
        ]);

        $form = FormTwo::firstOrNew(['task_id'=>$task->id]);

        if ($request->hasFile('images')) {
            $paths = collect($request->file('images'))
                ->map(fn($i)=>$i->store('forms/form_two','public'))
                ->toArray();

            $form->images = array_merge($form->images ?? [], $paths);
        }

        $form->fill(array_merge(
            $request->except('images'),
            ['panel_id'=>$task->panel_id]
        ))->save();

        return $form;
    }
}

