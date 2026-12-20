<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login(Request $r): JsonResponse
    {
        $d = $this->cek($r, ['username' => 'required|string|max:40', 'password' => 'required|string|max:200']);
        $user = User::where('username', $d['username'])->first();
        if (! $user || ! Hash::check($d['password'], $user->password)) {
            return response()->json(['ok' => false, 'pesan' => 'Nama pengguna atau kata sandi salah.'], 401);
        }
        $token = Str::random(60);
        $user->forceFill(['api_token' => hash('sha256', $token)])->save();
        return response()->json(['ok' => true, 'token' => $token]);
    }

    public function logout(Request $r): JsonResponse
    {
        $r->user()->forceFill(['api_token' => null])->save();
        return response()->json(['ok' => true]);
    }
}
