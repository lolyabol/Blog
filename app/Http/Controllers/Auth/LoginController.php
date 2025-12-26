<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use App\Models\User;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * Метод для редиректа после успешной аутентификации
     */
    protected function authenticated(Request $request, $user)
    {
        // Проверяем роль пользователя
        if ($user->role == User::ROLE_ADMIN) {
            return redirect()->route('admin.main.index');
        }

        // Для обычных пользователей редирект по умолчанию
        return redirect()->intended($this->redirectPath());
    }
}
