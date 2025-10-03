<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use JetBrains\PhpStorm\NoReturn;

class TestController extends Controller
{
    public function test(): JsonResponse
    {
        return response()->json(['message' => 'Hello World']);
    }
}
