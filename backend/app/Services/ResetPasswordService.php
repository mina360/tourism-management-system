<?php

namespace App\Services;

use App\Mail\PasswordResetCodeMail;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;

class ResetPasswordService
{
    public function __construct(
        protected CodeGenerateServices $codeGenerateServices
    ) {}

    public function sendCodeToEmail($request)
    {
        $randomCode = $this->codeGenerateServices->generateCode();

        Cache::put('reset_code.' . $request['email'], $randomCode, now()->addMinutes(10));

        // * send code in email
        Mail::to($request['email'])->send(new PasswordResetCodeMail($randomCode));
    }

    public function verifyCode($request)
    {
        $resetCode = Cache::get('reset_code.' . $request['email']);

        if (!$resetCode || $resetCode !== $request['code']) {
            return response()->json(['message' => 'Invalid code'], 400);
        }

        $user = User::where('email', $request['email'])->first();
        $token = $user->createToken('reset-token', ['reset-password'])->plainTextToken;

        Cache::forget($request['email']);

        return $token;
    }

    public function resetPassword($request)
    {
        $user = auth()->user();

        $user->password = Hash::make($request['password']);
        $user->save();
    }
}
