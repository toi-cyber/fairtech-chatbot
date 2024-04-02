<?php

namespace App\Repositories\Impl;

use App\Models\Lawyer;
use App\Models\User;
use App\Repositories\Base\BaseRepository;
use App\Repositories\Base\LawyerRepositoryInterface;
use App\Repositories\Base\CompanyRepositoryInterface;
use App\Repositories\Base\SubscriptionRepositoryInterface;
use Illuminate\Support\Facades\Storage;
use App\Utils\TableConstants;
use Illuminate\Support\Str;
use DB;
use App\Jobs\getAvatarAnimationService;
use App\Utils\CommonFunc;

class LawyerRepository extends BaseRepository
implements LawyerRepositoryInterface
{
    protected $companyRepository;

    protected const LAWYER_INFO = "lawyer_info.";

    public function __construct(CompanyRepositoryInterface $companyRepository, SubscriptionRepositoryInterface $subscriptionRepository)
    {
        $this->companyRepository = $companyRepository;
        $this->subscriptionRepository = $subscriptionRepository;
    }

    public function getLawyersById($lawyer_id)
    {
        $lawyer = Lawyer::where(TableConstants::KEY_LAWYERS_LAWYER_ID, $lawyer_id)->first();
        return $lawyer;
    }

    public function getLawyerByIdAndCompanyId($lawyer_id, $company_id)
    {
        $lawyer = Lawyer::where(TableConstants::KEY_LAWYERS_LAWYER_ID, $lawyer_id)->where(TableConstants::KEY_COMPANY_ID, $company_id)->first();
        return $lawyer;
    }

    public function getLawyerIdByUserId($user_id)
    {
        $lawyer = Lawyer::where(TableConstants::KEY_LAWYERS_USER_ID, $user_id)->first();
        return $lawyer;
    }
    /**
     * 创建律师
     *
     * @param Request $request 请求对象，包含创建律师所需的数据
     * @param int $company_id 律师所属的公司ID
     * @return array 包含操作结果信息的数组
     */
    public function store($request, $company_id)
    {
        $lawyer = new Lawyer();
        $this->setBaseInsParam($lawyer);

        //律师的自我介绍不能数据为空，设置为空字符
        if ($request->filled(self::LAWYER_INFO . TableConstants::KEY_LAWYERS_LAWYER_INTRO)) {
            $lawyer[TableConstants::KEY_LAWYERS_LAWYER_INTRO] = $request->input(self::LAWYER_INFO . TableConstants::KEY_LAWYERS_LAWYER_INTRO);
        } else {
            $lawyer[TableConstants::KEY_LAWYERS_LAWYER_INTRO] = "";
        }

        $columns = [
            TableConstants::KEY_LAWYERS_LAWYER_NAME,
            TableConstants::KEY_LAWYERS_LAWYER_JOB,
            TableConstants::KEY_LAWYERS_LAWYER_GENDER,
        ];

        foreach ($columns as $column) {
            if ($request->filled(self::LAWYER_INFO . $column)) {
                $lawyer[$column] = $request->input(self::LAWYER_INFO . $column);
            }
        }

        // 律师的头像保存
        if ($request->hasfile(TableConstants::KEY_LAWYERS_LAWYER_AVATAR)) {
            $path = Storage::disk('public')->putFile('lawyer-avatar', $request->file(TableConstants::KEY_LAWYERS_LAWYER_AVATAR));
            if (!$path) {
                return ["error" => "法律業務資格者アイコンのアップロードに失敗しました。"];
            }
        } elseif (!$request->filled(self::LAWYER_INFO . TableConstants::KEY_LAWYERS_LAWYER_AVATAR) && !$request->hasfile(TableConstants::KEY_LAWYERS_LAWYER_AVATAR)) {
            $path = "";
        }
        if (isset($path)) {
            $lawyer[TableConstants::KEY_LAWYERS_LAWYER_AVATAR] = $path;
        }

        //律师的AI头像保存
        // if ($request->hasfile(TableConstants::KEY_LAWYERS_LAWYER_AI_AVATAR)) {
        //     $path = Storage::disk('public')->putFile('lawyer-ai-avatar', $request->file(TableConstants::KEY_LAWYERS_LAWYER_AI_AVATAR));
        //     if (!$path) {
        //         return ["error" => "法律業務資格者のAIアバターのアップロードに失敗しました。"];
        //     }
        // } elseif (!$request->filled(self::LAWYER_INFO . TableConstants::KEY_LAWYERS_LAWYER_AI_AVATAR) && !$request->hasfile(TableConstants::KEY_LAWYERS_LAWYER_AI_AVATAR)) {
        //     $path = "";
        // }
        // if (isset($path)) {
        //     $data[TableConstants::KEY_LAWYERS_LAWYER_AI_AVATAR] = $path;
        // }

        $company = $this->companyRepository->getCompanyInfoById($company_id);

        if (empty($company)) {
            return ["error" => "事務所情報がありませんでした。"];
        } else {
            $lawyer[TableConstants::KEY_COMPANIES_COMPANY_ID] = $company_id;
        }

        $lawyer[TableConstants::KEY_LAWYERS_LAWYER_ID] = "l-" . substr((string) Str::uuid(), 0, 13);

        $is_saved = $lawyer->save();

        if (!$is_saved) {
            return ["error" => "保存処理が失敗しました。"];
        }

        return [
            "message" => "法律業務資格者の作成が完了しました",
            "lawyer_id" => $lawyer[TableConstants::KEY_LAWYERS_LAWYER_ID]
        ];
    }

    /**
     * 更新律师信息
     *
     * @param Request $request 请求对象，包含更新律师信息所需的数据
     * @param int $company_id 律师所属的公司ID
     * @return array 包含操作结果信息的数组
     */
    public function update($request, $company_id)
    {
        $data = [];
        $company = $this->companyRepository->getCompanyInfoById($company_id);
        if (empty($company)) {
            return ["error" => "会社情報が見つかりませんでした。"];
        }
        $lawyer = Lawyer::where(TableConstants::KEY_LAWYERS_LAWYER_ID, $request->input(self::LAWYER_INFO . TableConstants::KEY_LAWYERS_LAWYER_ID))->where(TableConstants::KEY_COMPANY_ID, $company_id)->first();

        if (empty($lawyer)) {
            return ["error" => "法律業務資格者が見つかりませんでした。"];
        }

        //律师的AI头像更新
        $is_avatar_update = false;
        if ($request->hasfile(TableConstants::KEY_LAWYERS_LAWYER_AVATAR)) {
            $path = Storage::disk('s3')->putFile('lawyer-avatar', $request->file(TableConstants::KEY_LAWYERS_LAWYER_AVATAR));
            \Log::debug("upload-path:" . $path);
            if (!$path) {
                return ["error" => "法律業務資格者のAIアバターのアップロードに失敗しました。"];
            }else{
                $is_avatar_update = true;
            }
        } elseif (!$request->filled(self::LAWYER_INFO . TableConstants::KEY_LAWYERS_LAWYER_AI_AVATAR) && !$request->hasfile(TableConstants::KEY_LAWYERS_LAWYER_AVATAR)) {
            $path = "";
        }

        if (isset($path)) {
            $data[TableConstants::KEY_LAWYERS_LAWYER_AI_AVATAR] = $path;
        }

        //律师的自我介绍不能数据为空，设置为空字符
        if ($request->filled(self::LAWYER_INFO . TableConstants::KEY_LAWYERS_LAWYER_INTRO)) {
            $data[TableConstants::KEY_LAWYERS_LAWYER_INTRO] = $request->input(self::LAWYER_INFO . TableConstants::KEY_LAWYERS_LAWYER_INTRO);
        } else {
            $data[TableConstants::KEY_LAWYERS_LAWYER_INTRO] = "";
        }

        if ($request->filled(self::LAWYER_INFO . "verified_status")) {
            $verified_status = $request->input(self::LAWYER_INFO . "verified_status");
            if ($verified_status == "public") {
                $data[TableConstants::KEY_LAWYERS_VERIFIED_AT] = now();
            } elseif ($verified_status == "private") {
                $data[TableConstants::KEY_LAWYERS_VERIFIED_AT] = null;
            }
        }

        //必填字短处理
        $columns = [
            // TableConstants::KEY_LAWYERS_LAWYER_NAME,
            TableConstants::KEY_LAWYERS_LAWYER_JOB,
            // TableConstants::KEY_LAWYERS_LAWYER_GENDER,
            TableConstants::KEY_LAWYERS_LAWYER_IS_AI_AVATAR,
            TableConstants::KEY_LAWYERS_LAWYER_PLAN,
            TableConstants::KEY_LAWYERS_LAWYER_NUMBER,
            TableConstants::KEY_LAWYERS_LAWYER_URL,
            TableConstants::KEY_LAWYERS_JOB_TITLE,
            TableConstants::KEY_LAWYERS_LAWYER_PHONE,
            TableConstants::KEY_LAWYERS_LAWYER_LINE,
        ];

        foreach ($columns as $column) {
            if ($request->filled(self::LAWYER_INFO . $column)) {
                $data[$column] = $request->input(self::LAWYER_INFO . $column);
            }
        }

        $data[TableConstants::KEY_LAWYERS_LAWYER_SPECIALTY] = $request->input("checkedMajors");
        $data[TableConstants::KEY_LAWYERS_LAWYER_GOOD_SPECIALTY] = $request->input("checkedGoodat");

        // $user = Auth::user();
        $user = User::where(TableConstants::KEY_PRIMARY_ID, $lawyer[TableConstants::KEY_LAWYERS_USER_ID])->first();
        $user_data["lastname"] = $request->input(self::LAWYER_INFO . "lawyer_lastname");
        $user_data["firstname"] = $request->input(self::LAWYER_INFO . "lawyer_firstname");
        $user_data["gender"] = $request->input(self::LAWYER_INFO . "lawyer_gender");

        DB::transaction(
            function () use ($user, $lawyer, $data, $user_data) {
                $this->simpleUpdate(
                    $user,
                    [
                        "lastname"   => $user_data["lastname"],
                        "firstname"  => $user_data["firstname"],
                        "gender"     => $user_data["gender"],
                    ],
                    false
                );

                $lawyer->update($data);
            }
        );

        if ($is_avatar_update) {
            getAvatarAnimationService::dispatch($lawyer);
        }
        return ["message" => "法律業務資格者情報を更新しました。"];
    }

    public function destroy($lawyer_id)
    {
        $lawyer = $this->getLawyersById($lawyer_id);
        if (empty($lawyer)) {
            return ["error" => "法律業務資格者情報が見つかりませんでした。"];
        }

        $user_id = Lawyer::where('lawyer_id', $lawyer_id)->first()->user_id;
        $is_actived = $this->subscriptionRepository->isAutoSubscribed($user_id);
        if ($is_actived) {
            //サブスクリプションをキャンセル
            $is_cancelled = $this->subscriptionRepository->cancelAutoSubscribed($user_id);
            if (!$is_cancelled) {
                return ["error" => "サブスクリプションのキャンセルに失敗しました。"];
            }
        }

        $is_deleted = DB::transaction(
            function () use ($lawyer) {
                $is_deleted = $lawyer->delete();
                return  $is_deleted;
            }
        );

        if (!$is_deleted) {
            return ["error" => "削除処理に失敗しました。"];
        }

        return ["message" => "法律業務資格者を削除しました。"];
    }

    public function getAllLawyers($request)
    {
        $is_verified = CommonFunc::convertToBoolean($request->input("is_verified"));

        $query = Lawyer::whereHas('company');

        if ($is_verified) {
            $query->whereNotNull('verified_at');
        } 

        if ($request->has('page')) {
            $lawyers = $query->paginate(10);
        } else {
            $lawyers = $query->get();
        }

        return $lawyers;
    }

    public function checkLawyerDeletionStatus($lawyer_id)
    {
        $user_id = Lawyer::where(TableConstants::KEY_LAWYERS_LAWYER_ID, $lawyer_id)->first()->user_id;
        $is_actived = $this->subscriptionRepository->isAutoSubscribed($user_id);

        return $is_actived;
    }

    public function createLawyer($attribute)
    {
        $cnt = Lawyer::where(TableConstants::KEY_LAWYERS_LAWYER_ID, $attribute[TableConstants::KEY_LAWYERS_LAWYER_ID])->count();
        if ($cnt > 0) {
            $lawyer_id = "";
            while ($lawyer_id == "") {
                $id = "l-" . substr((string) Str::uuid(), 0, 13);
                $cnt = Lawyer::where(TableConstants::KEY_LAWYERS_LAWYER_ID, $id)->count();
                if ($cnt == 0) {
                    $lawyer_id = $id;
                }
            }
            $attribute[TableConstants::KEY_LAWYERS_LAWYER_ID] = $lawyer_id;
        }
        $lawyer = new Lawyer();
        $this->simpleCreate($lawyer, $attribute, true);
        return $lawyer;
    }
}
