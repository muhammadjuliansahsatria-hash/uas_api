<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    protected $dontFlash = ['current_password', 'password', 'password_confirmation'];

    public function register(): void
    {
        // Semua galat di /api/* berbentuk JSON {"ok":false,"pesan":"..."}.
        $this->renderable(function (ValidationException $e, Request $r) {
            if ($r->is('api/*')) {
                return response()->json(['ok' => false,
                    'pesan' => collect($e->errors())->flatten()->first(), 'galat' => $e->errors()], 422);
            }
        });
        $this->renderable(function (NotFoundHttpException $e, Request $r) {
            if ($r->is('api/*')) {
                return response()->json(['ok' => false, 'pesan' => 'Data atau endpoint tidak ditemukan.'], 404);
            }
        });
    }

    protected function shouldReturnJson($request, Throwable $e)
    {
        return $request->is('api/*') || $request->expectsJson();
    }
}
