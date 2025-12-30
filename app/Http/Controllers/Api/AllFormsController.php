<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\{
    FormOne, FormTwo, FormThree, FormFour, FormFive
};

class AllFormsController extends Controller
{
    /**
     * ADMIN REPORT: ALL FORMS TOGETHER
     */
    public function index()
    {
        return response()->json([
            'form_one' => FormOne::with('task.panel.batch')->get(),
            'form_two' => FormTwo::with('task.panel.batch')->get(),
            'form_three' => FormThree::with('task.panel.batch')->get(),
            'form_four' => FormFour::with('task.panel.batch')->get(),
            'form_five' => FormFive::with('task.panel.batch')->get(),
        ]);
    }
}
