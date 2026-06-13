<?php

namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\ResendNotificationRequest;
use App\Mail\ResendVerificationCodeMail;
use App\Models\User;
use App\Services\CodeGenerateServices;
use Illuminate\Support\Facades\Mail;

class ResendVerificationCodeController extends Controller
{
    public function __construct(
        protected CodeGenerateServices $codeGenerateServices
    ) {}
    public function resendVerificationCode(ResendNotificationRequest $request)
    {
        $user = User::where('email', $request->email)->first();

        $code = $this->codeGenerateServices->generateCode();
        $this->codeGenerateServices->storeCodeInCache($user->email, $code);

        // * send email with new code
        Mail::to($user->email)->send(new ResendVerificationCodeMail($code));

        return response()->json(['message' => 'Verification code sent successfully']);
    }
}
