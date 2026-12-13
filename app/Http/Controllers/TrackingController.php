<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Support\OrderPdf;

class TrackingController extends Controller
{
    public function show(string $tracking_token)
    {
        $order = Order::where('tracking_token', $tracking_token)
            ->with(['client', 'laundry', 'items'])
            ->firstOrFail();

        return view('tracking.show', compact('order'));
    }

    public function pdf(string $tracking_token)
    {
        $order = Order::where('tracking_token', $tracking_token)
            ->with(['client', 'laundry', 'items'])
            ->firstOrFail();

        $contents = OrderPdf::a4($order);

        return response()->streamDownload(
            fn () => print $contents,
            OrderPdf::a4Filename($order),
            ['Content-Type' => 'application/pdf'],
        );
    }
}