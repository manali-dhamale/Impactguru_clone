<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Campaign;
use App\Models\Donation;
use Razorpay\Api\Api;
use Exception;

class DonationController extends Controller
{
    public function create($id)
    {
        $campaign = Campaign::findOrFail($id);
        return view('donate', ['campaign' => $campaign]);
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:10', 
            'donor_name' => 'nullable|string|max:255'
        ]);

        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

        try {
            $order = $api->order->create([
                'receipt'  => 'order_rcptid_' . time(),
                'amount'   => $request->amount * 100,
                'currency' => 'INR'
            ]);
        } catch (\Exception $e) {
            dd($e->getMessage()); 
        }

        Donation::create([
            'campaign_id' => $id,
            'order_id' => $order->id,
            'donor_name' => $request->donor_name ?? 'Anonymous',
            'amount' => $request->amount,
            'payment_status' => 2 // Pending
        ]);

        return view('checkout', [
            'orderId' => $order->id,
            'amount' => $request->amount * 100
        ]);
    }

    public function verify(Request $request) 
    {
        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

        try {
            $attributes = [
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature
            ];

            $api->utility->verifyPaymentSignature($attributes);

            $donation = Donation::where('order_id', $request->razorpay_order_id)->first();
            if ($donation) {
                $donation->update(['payment_status' => 1]); // Complete
            }

            return redirect()->route('donate.success', $donation->campaign_id)
                             ->with('success', 'Payment successful!');

        } catch (\Exception $e) {
            return redirect()->route('donate.error',  $request->razorpay_order_id);
        }
    }

    public function success($id)
    {
        return view('donation-success', ['campaignId' => $id]);
    }

    public function failed($id, Request $request) 
    {
        // Try to get order_id from POST body or GET query
        
        $orderId = $id ;//$request->input('order_id') ?? $request->query('order_id');
        dd($orderId);
        $donation = Donation::where('order_id', $orderId)->first();
        if ($donation) {
            $donation->update(['payment_status' => 0]); // Failed
        }
        
        return view('donation-failed'); 
    }
}