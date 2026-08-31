<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use App\Services\StripeService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Stripe\Exception\SignatureVerificationException;
use UnexpectedValueException;

class StripeWebhookController extends Controller
{
    public function __invoke(Request $request, StripeService $stripe, CartService $cart): Response
    {
        if (! $stripe->isConfigured()) {
            return response('Stripe non configure.', 404);
        }

        $payload = $request->getContent();
        $signature = (string) $request->header('Stripe-Signature', '');

        try {
            $event = $stripe->parseWebhook($payload, $signature);
        } catch (SignatureVerificationException|UnexpectedValueException) {
            return response('Signature webhook invalide.', 400);
        }

        if ($event->type === 'checkout.session.completed') {
            $session = $event->data->object;
            $orderRef = (string) ($session->metadata->order_ref ?? $session->client_reference_id ?? '');
            if ($orderRef !== '' && ($session->payment_status ?? '') === 'paid') {
                $intent = is_string($session->payment_intent ?? null) ? $session->payment_intent : null;
                $stripe->markOrderPaid($orderRef, $session->id ?? null, $intent);
            }
        }

        return response('ok');
    }
}
