<?php

namespace App\Http\Controllers;

use App\Services\StripeService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Stripe\Exception\SignatureVerificationException;
use UnexpectedValueException;

class StripeWebhookController extends Controller
{
    public function __invoke(Request $request, StripeService $stripe): Response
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

        $stripe->handleEvent($event);

        return response('ok');
    }
}
