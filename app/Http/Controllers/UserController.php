<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Application;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Показать профиль пользователя
     */
    public function profile()
    {
        return view('user.profile');
    }

    /**
     * Получить заявки текущего пользователя
     */
    public function getApplications()
    {
        $applications = Application::where('user_id', auth()->id())
            ->with('brigade')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($applications);
    }

    /**
     * Обновить профиль пользователя
     */
    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'fio' => 'required',
            'phone' => 'required',
            'email' => 'nullable|email|unique:users,email,' . $user->id,
        ]);

        $user->update($request->only(['fio', 'phone', 'email']));

        return response()->json([
            'success' => true,
            'message' => 'Профиль обновлен'
        ]);
    }

    /**
     * Сменить пароль
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'new_password' => 'required|min:6|confirmed',
        ]);

        auth()->user()->update([
            'password' => bcrypt($request->new_password)
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Пароль успешно изменен'
        ]);
    }
}
