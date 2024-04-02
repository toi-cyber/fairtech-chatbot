<?php

namespace App\Http\Controllers;

use App\Http\Resources\LoginResource;
use Illuminate\Http\Request;
use App\Repositories\Base\UserRepositoryInterface;
use App\Http\Resources\SimpleResource;
use App\Utils\AppConstants;

class UserController extends Controller
{

    private $userRepository;

    public function __construct(
        UserRepositoryInterface $userRepository
    ) {
        $this->userRepository = $userRepository;
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'email' => 'sometimes|email|unique:users,email,' . $id . ',id',
            'lastname' => ['sometimes', 'max:255', 'string'],
            'firstname' => ['sometimes', 'max:255', 'string'],
        ], [], [
            'email' => 'メールアドレス',
            'lastname' => '氏',
            'firstname' => '名',
        ]);

        \LogService::outInfoLog('ユーザ更新取得処理開始。');

        $this->userRepository->update($data, $id);

        \LogService::outInfoLog('ユーザ更新取得処理完了。');

        return new SimpleResource([AppConstants::RES_JSON_KEY_MSG => "success"]);
    }

    public function getUserDetail()
    {
        $user = $this->userRepository->getUserDetail();
        return new LoginResource($user);
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'password' => ['required', 'max:256', 'string', 'min:8'],
        ], [], ['password' => 'パスワード']);

        $result = $this->userRepository->updatePassword($data["password"]);

        return new SimpleResource([AppConstants::RES_JSON_KEY_MSG => $result["message"]]);
    }

    public function destroy(){
        $result = $this->userRepository->destroy();

        if (isset($result['error'])) {
            return new AppErrorResource(
                [
                    AppConstants::RES_JSON_KEY_MSG => $result['error']
                ]
            );
        }

        return new SimpleResource([AppConstants::RES_JSON_KEY_MSG => $result['message']]);
    }
}
