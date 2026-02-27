<?php

namespace App\Http\Controllers;

use App\Mail\AccountUpdatedMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AccountController extends Controller
{
    // アカウント編集ページを表示
    public function edit()
    {
        $user = Auth::user(); // ログインユーザー取得

        return view('account.edit', compact('user'));
    }

    public function confirm(Request $request)
    {
        $user = Auth::user();

        // 必要な入力だけ取得
        $input = $request->only(['new_email', 'new_password', 'new_password_confirmation']);

        // バリデーション
        $data = Validator::make($input, [
            'new_email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'new_password' => ['nullable', 'string', Password::default(), 'confirmed'],
        ])->validate();

        return view('account.confirm', compact('data', 'user'));
    }

    // 更新処理
    public function update(Request $request)
    {
        $user = Auth::user();

        $input = $request->only(['new_email', 'new_password']);

        // バリデーション
        Validator::make($input, [
            'new_email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'new_password' => ['nullable', 'string', Password::default()],
        ])->validate();

        $updateData = [];
        $emailChanged = false;
        $newEmail = null;

        if (! empty($input['new_email']) && $input['new_email'] !== $user->email) {
            $updateData['email'] = $input['new_email'];
            $emailChanged = true;
            $newEmail = $input['new_email'];
        }

        if (! empty($input['new_password'])) {
            $updateData['password'] = Hash::make($input['new_password']);
        }

        if (! empty($updateData)) {
            $user->update($updateData);

            // メール通知
            Mail::to($user->email)->send(new AccountUpdatedMail($user, $newEmail));
        }

        return view('account.complete', compact('emailChanged', 'newEmail'));
    }
}
