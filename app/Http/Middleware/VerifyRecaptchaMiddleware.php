<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;
use Symfony\Component\HttpFoundation\Response;

class VerifyRecaptchaMiddleware
{
    private const MINIMUM_SCORE = 0.5;

    /**
     * Verify the Google reCAPTCHA token.
     *
     * @param Request $request
     * @param Closure $next
     * @param string $action
     *
     * @return Response
     */
    public function handle(Request $request, Closure $next, string $action): Response
    {
        $token = $request->input('g-recaptcha-response');

        if (!is_string($token) || empty($token)) {
            return back()->withErrors([
                'recaptcha' => 'Неуспешна проверка за сигурност.',
            ]);
        }

        /** Verify the token through Google's API. */
        try {

            $response = Http::asForm()->timeout(10)->post(
                'https://www.google.com/recaptcha/api/siteverify',
                [
                    'secret' => env('RECAPTCHA_SECRET_KEY'),
                    'response' => $token,
                    'remoteip' => $request->ip(),
                ]
            );

        } catch (ConnectionException $exception) {

            return back()->withErrors([
                'recaptcha' => 'Проверката за сигурност е временно недостъпна.',
            ]);
        }

        $result = $response->json();

        /** Validate the reCAPTCHA response. */
        if (
            $response->failed() ||
            !($result['success'] ?? false) ||
            ($result['score'] ?? 0) < self::MINIMUM_SCORE ||
            ($result['action'] ?? null) !== $action ||
            ($result['hostname'] ?? null) !== env('RECAPTCHA_HOSTNAME', 'hostfox.net')
        ) {
            return back()->withErrors([
                'recaptcha' => 'Неуспешна проверка за сигурност. Моля, опитайте отново.',
            ]);
        }

        return $next($request);
    }
}
