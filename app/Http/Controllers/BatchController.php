<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Panel;
use Illuminate\Http\Request;

class BatchController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'batch_number'=>'required|unique:batches',
            'received_count'=>'required|integer'
        ]);

        return Batch::create([
            'batch_number'=>$request->batch_number,
            'received_at'=>now(),
            'received_count'=>$request->received_count
        ]);
    }

    public function index()
    {
        return Batch::withCount('panels')->get();
    }


    public function dashboard()
    {
        $batches = Batch::withCount([
            'panels as received_panels' => function ($q) {
                $q->whereIn('status', ['received', 'in_progress', 'submitted', 'approved']);
            },
            'panels as dispatched_panels' => function ($q) {
                $q->where('status', 'approved');
            },
        ])
        ->latest()
        ->get();

        $data = $batches->map(function ($batch) {

            $pending = $batch->recived_count - $batch->dispatched_count;

            return [
                'batch_id'           => $batch->id,
                'batch_number'       => $batch->batch_number,

                'received_count'     => $batch->recived_count,
                'dispatched_count'   => $batch->dispatched_count,
                'pending_count'      => max($pending, 0),

                'received_at'        => $batch->received_at,
                'dispatched_at'      => $batch->dispatched_at,
            ];
        });

        return response()->json([
            'summary' => [
                'total_batches'   => $batches->count(),
                'total_received'  => $batches->sum('recived_count'),
                'total_dispatched'=> $batches->sum('dispatched_count'),
                'total_pending'   => $batches->sum(fn ($b) =>
                    max($b->recived_count - $b->dispatched_count, 0)
                ),
            ],
            'batches' => $data
        ]);
    }
}
