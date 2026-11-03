<?php

namespace App\Http\Controllers;

use App\Support\MathCaptcha;
use Illuminate\Http\JsonResponse;

class CaptchaController extends Controller
{
    public function refresh(): JsonResponse
    {
        return response()->json(MathCaptcha::challenge());
    }
}
