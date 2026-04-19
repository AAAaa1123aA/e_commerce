<?php

namespace App\Http\Controllers\Api; // مسار واحد فقط هنا

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Stripe\Webhook;
use Stripe\Exception\SignatureVerificationException;

class PaymentController extends Controller
{
    public function createPaymentIntent(Request $request)
    {
        Stripe::setApiKey(config('services.stripe.secret') ?? env('STRIPE_SECRET'));

        try {
            $request->validate([
                'amount' => 'required|numeric|min:1',
                'order_id' => 'required'
            ]);

            $paymentIntent = PaymentIntent::create([
                'amount' => $request->amount * 100,
                'currency' => 'usd',
                'metadata' => [
                    'order_id' => $request->order_id,
                    'user_id' => auth()->id(),
                ],
                'automatic_payment_methods' => [
                    'enabled' => true,
                ],
            ]);

            return response()->json([
                'clientSecret' => $paymentIntent->client_secret,
                'message' => __('messages.payment_intent_created')
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // public function handleWebhook(Request $request)
    // {
    //     $payload = $request->getContent();
    //     $sigHeader = $request->header('Stripe-Signature');
    //     $endpointSecret = env('STRIPE_WEBHOOK_SECRET');

    //     try {
    //         $event = Webhook::constructEvent($payload, $sigHeader, $endpointSecret);
    //     } catch (SignatureVerificationException $e) {
    //         return response()->json(['error' => 'Invalid signature'], 400);
    //     }

    //     if ($event->type === 'payment_intent.succeeded') {
    //         $paymentIntent = $event->data->object;
    //         $orderId = $paymentIntent->metadata->order_id;

    //         // $order = Order::find($orderId);
    //         // $order->update(['status' => 'paid']);

    //         \Log::info("Order $orderId has been paid successfully!");
    //     }

    //     return response()->json(['status' => 'success']);
    // }
}
