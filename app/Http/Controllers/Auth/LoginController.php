<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Utils\AppConstants;
use App\Repositories\Base\SubscriptionRepositoryInterface;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    private $subscriptionRepository;
    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = "/";

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(SubscriptionRepositoryInterface $subscriptionRepository)
    {
        // $this->middleware('guest')->except('logout');
        $this->subscriptionRepository = $subscriptionRepository;
    }

    /**
     * The user has been authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function authenticated(Request $request, $user)
    {
        // ログイン後にここが呼び出される
        // メールでの認証が済んでいるかをチェックする
        if (!$user->hasVerifiedEmail()) {
            // メールでの認証が済んでいないので強制ログアウト
            $this->guard()->logout();
            $request->session()->invalidate();
            return response()->json(
                [
                    AppConstants::RES_JSON_KEY_STATUS => AppConstants::RES_JSON_STATUS_APP_ERROR,
                    AppConstants::RES_JSON_KEY_MSG => "メールの確認をしてください。"
                ]
            );
        }

        if ($request->isXmlHttpRequest()) {
            return response()->json(
                [
                    AppConstants::RES_JSON_KEY_STATUS => AppConstants::RES_JSON_STATUS_NORMAL,
                    AppConstants::RES_JSON_KEY_MSG => "ログインしました。"
                ]
            );
        }
    }
}
