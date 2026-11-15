<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        'payment/sslcommerz/*',
        'api/payment/sslcommerz/*',
        'register/send-otp',
        'register/verify-otp',
        'user/profile/password/send-otp',
        'user/profile/change/password',
    ];
}
