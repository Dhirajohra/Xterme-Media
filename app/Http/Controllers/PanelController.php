<?php

namespace App\Http\Controllers;

use App\Models\Panel;
use Illuminate\Http\Request;
class PanelController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'batch_id'=>'required|exists:batches,id',
            'panel_code'=>'required'
        ]);

        $panel = Panel::create([
            'batch_id'=>$request->batch_id,
            'panel_code'=>$request->panel_code
        ]);

        // ✅ increment received count
        $panel->batch->increment('recived_count');

        return $panel;
    }


    public function reReceive(Panel $panel)
    {
        // Allow re-receive only after completion
        if (!in_array($panel->status, ['approved', 'returned'])) {
            return response()->json([
                'message' => 'Panel cannot be re-received in current state'
            ], 422);
        }

        $panel->increment('current_cycle');
        $panel->update(['status' => 'received']);

        // ✅ IMPORTANT: increment batch received count
        $panel->batch->increment('recived_count');

        return response()->json([
            'message' => 'Panel re-received successfully',
            'current_cycle' => $panel->current_cycle
        ]);
    }



}

