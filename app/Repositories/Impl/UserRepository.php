<?php

namespace App\Repositories\Impl;

use App\Models\User;
use App\Repositories\Base\BaseRepository;
use App\Repositories\Base\UserRepositoryInterface;
use App\Repositories\Base\SubscriptionRepositoryInterface;
use App\Repositories\Base\LawyerRepositoryInterface;
use App\Models\Lawyer;
use App\Models\Company;
use App\Models\KUser;
use App\Utils\AppConstants;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use DB;
use Auth;

class UserRepository extends BaseRepository
implements UserRepositoryInterface
{
    protected $subscriptionRepository;
    protected $lawyerRepository;

    public function __construct(SubscriptionRepositoryInterface $subscriptionRepository,
        LawyerRepositoryInterface $lawyerRepository)
    {
        $this->subscriptionRepository = $subscriptionRepository;
        $this->lawyerRepository = $lawyerRepository;
    }

    public function getUserDetail()
    {
        if (Auth::user()->hasRole('lawyer')||Auth::user()->hasRole('admin')) {
            $user = User::where('id', Auth::id())
                ->with(['lawyer.company'])
                ->first();
        }else{
            $user = Auth::user();
        }

        $sub = $this->subscriptionRepository->getSubscribedByUserId($user->id);

        if(empty($sub)){
            $is_sub=false;
            $plan_name = '';
            $plan_type = '';
            $plan_period='';
        }else{
            $plan_name = $sub->plan->name;
            $is_sub = true;
            $plan_type = $sub->plan->type;
            $plan_period=$sub->plan->period;
        }

        $array = [
            'id' => $user->id,
            'email' => $user->email,
            'lastname' => $user->lastname,
            'firstname' => $user->firstname,
            'role' => $user->getRoleNames()[0],
            'permissions' => $user->allPermissions,
            'plan_name' => $plan_name,
            'is_sub' => $is_sub,
            'plan_type'=>$plan_type,
            'plan_period'=>$plan_period
        ];

        if (Auth::user()->hasAnyRole(['lawyer', 'admin'])) {
            $array = array_merge($array, $this->getLawyerCompanyInfo($user));
        } else {
            $array = array_merge($array, $this->getGeneralUserInfo());
        }

        return $array;
    }

    public function update($data, $id)
    {
        $userModel = User::where('id', $id)->first();

        $userModel->update($data);
    }

    protected function getLawyerCompanyInfo($user): array
    {
        return [
            'company_name' => $user->lawyer->company->company_name,
            'company_id' => $user->lawyer->company->company_id,
            'company_code' => $user->lawyer->company->uniq_code,
            'lawyer_id' => $user->lawyer->lawyer_id,
        ];
    }

    protected function getGeneralUserInfo(): array
    {
        $lawyer = Lawyer::whereHas('company')
        ->whereNotNull('verified_at')
        ->first();
        
        $company = Company::where('company_id', $lawyer->company_id)->firstOrFail();

        return [
            'company_code' => $company->uniq_code,
            'lawyer_id' => $lawyer->lawyer_id,
        ];
    }

    public function createUser($attributes, $attributesDetail)
    {
        //如果已经存在用户但是邮箱没有认证，则删除该用户相关数据，重新创建
        $this->deleteUserBeforeCreationIfUnverified($attributes);
        $this->deleteSoftDeletedUsers($attributes);
        $user = User::where('email', $attributes['email'])->first();
        if ($user) {
            $user->subscription()->forceDelete();

            if ($user->lawyer) {
                if ($user->lawyer->company) {
                    $user->lawyer->company()->forceDelete();
                }
                $user->lawyer()->forceDelete();
            }

            $user->forceDelete();
        }


        $user = DB::transaction(function () use ($attributes, $attributesDetail) {
            $user = new User();

            $this->simpleCreate($user, $attributes, false);
            $user->assignRole(
                $attributesDetail[AppConstants::KEY_ROLES_NAME]
            );

            //为用户追加免费的plan
            $this->subscriptionRepository->createFreeSubByLogin($user->id);

            //发送邮件，进行用户认证
            event(new Registered($user));
            return $user;
        });
        
        return $user;
    }

    public function kcreateUser($attributes){
        $cnt = KUser::count();

        if($cnt<=99){
            $k_user = new KUser();
            $this->simpleCreate($k_user, $attributes, false);

            return [
                "is_created" => true,
                "msg" => "登録が完了しました！"
            ];
        }else{
            return [
                "is_created" => false,
                "msg" => "申し訳ございません、登録者が10名に達した為、登録することができません。"
            ];
        }
    }

    public function updatePassword($passowrd){
        $user = Auth::user();
        $user->password = Hash::make($passowrd);
        $user->save();

        return ["message"=> "パスワードが更新されました。"];
    }

    public function destroy(){
        $user = Auth::user();
        if (!$user->hasRole(AppConstants::FLG_ROLE_GENDERAL_USER)) {
            \Log::debug("律师用户删除开始了");
            $lawyer_id = $user->lawyer->lawyer_id;
            $result = $this->lawyerRepository->destroy($lawyer_id);
            if (isset($result['error'])) {
                return $result;
            }
            \Log::debug("律师用户删除完了");
            return ["message" => "ユーザを削除しました。"];
        } else {
            \Log::debug("普通用户删除开始了");

            $is_actived = $this->subscriptionRepository->isAutoSubscribed($user->id);
            if ($is_actived) {
                //サブスクリプションをキャンセル
                $is_cancelled = $this->subscriptionRepository->cancelAutoSubscribed($user->id);
                if (!$is_cancelled) {
                    return ["error" => "サブスクリプションのキャンセルに失敗しました。"];
                }
            }

            $is_deleted = DB::transaction(
                function () use ($user) {
                    $is_deleted = $user->delete();
                    return  $is_deleted;
                }
            );

            if ($is_deleted) {
                \Log::debug("普通用户删除完了");
                return ["message" => "ユーザを削除しました。"];
            } else {
                return ["message" => "ユーザ退会処理が失敗しました。"];
            }
        }
    }

    public function deleteUserBeforeCreationIfUnverified(array $attributes)
    {

        $user = User::where('email', $attributes['email'])->whereNull('email_verified_at')->first();
        if (!empty($user)) {
            $this->forceDeleteUser($user);
        }
    }

    public function deleteSoftDeletedUsers(array $attributes){
        $user = User::withTrashed()->where('email', $attributes['email'])->first();
        if (!empty($user)) {
            $this->forceDeleteUser($user);
        }
    }

    private function forceDeleteUser(User $user)
    {
        DB::transaction(function () use ($user) {
            $user->subscription()->forceDelete();
            if ($user->lawyer) {
                if ($user->lawyer->company) {
                    $company = $user->lawyer->company;
                }
                $user->lawyer()->forceDelete();
                $count = $company->lawyers->count();
                if ($count == 0) {
                    $company->forceDelete();
                }
            }
            $user->forceDelete();
        });
    }
}
