<?php

namespace App\Http\Controllers\Api\Orders;

use App\Dispatchers\JobDispatcher;
use App\Http\Controllers\Controller;
use App\Jobs\IntellicareCreateTransactionJob;
use App\Models\Order;
use Illuminate\Http\Request;

class IntellicareRerunController extends Controller
{
    public function re_createIntellicareTransaction(Request $request)
    {
        $orders = Order::where('intellicare_status', 'TRXN_ERROR')
            ->where('created_at', '>=', '2026-11-09')
            ->orderBy('created_at', 'asc')
            ->limit(100)
            ->get(['id']);
        
        foreach ($orders as $order) {
            JobDispatcher::dispatch(
                new IntellicareCreateTransactionJob($order->id)
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Intellicare transaction recovery jobs dispatched.',
            'total_dispatched' => $orders->count(),
        ]);
    }
}
