<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\Base\CompanyRepositoryInterface;
use App\Repositories\Base\LawyerRepositoryInterface;
use App\Repositories\Base\UserRepositoryInterface;
use App\Utils\TableConstants;
use App\Utils\AppConstants;
use App\Http\Resources\LawyerResource;
use App\Http\Resources\LawyerCollection;
use App\Http\Resources\AppErrorResource;
use App\Http\Resources\SimpleResource;
use App\Http\Requests\LawyerUpdateRequest;
use App\Http\Requests\LawyerCreateRequest;
use App\Jobs\getAvatarAnimationService;
use Illuminate\Support\Facades\Hash;
use App\Utils\CommonFunc;
use Auth;
use Storage;
use DB;
use Str;

class LawyerController extends Controller
{
    private $userRepository;
    private $companyRepository;
    private $lawyerRepository;

    public function __construct(
        UserRepositoryInterface $userRepository,
        CompanyRepositoryInterface $companyRepository,
        LawyerRepositoryInterface $lawyerRepository
    ) {
        $this->userRepository = $userRepository;
        $this->companyRepository = $companyRepository;
        $this->lawyerRepository = $lawyerRepository;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // READ 全取得
        // $articles = Article::all();
        // return response($articles, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LawyerCreateRequest $request, $company_id)
    {
        // 数据校验
        $data = $request->validated();

        //数据准备
        $user_attributes[TableConstants::KEY_USERS_EMAIL]      = $data[TableConstants::KEY_USERS_EMAIL];
        $user_attributes[TableConstants::KEY_USERS_PASSWORD]   = Hash::make($data[TableConstants::KEY_USERS_PASSWORD]);
        $user_attributes[TableConstants::KEY_USERS_FIRSTNAME]  = $data[TableConstants::KEY_USERS_FIRSTNAME];
        $user_attributes[TableConstants::KEY_USERS_LASTNAME]   = $data[TableConstants::KEY_USERS_LASTNAME];
        $user_attributes[TableConstants::KEY_USERS_GENDER]     = $data[TableConstants::KEY_LAWYERS_LAWYER_GENDER];
        $user_attributesDetail[AppConstants::KEY_ROLES_NAME] = AppConstants::FLG_ROLE_LAWYER;

        // 图片保存
        $is_upload = false;
        if ($request->hasfile(TableConstants::KEY_LAWYERS_LAWYER_AVATAR)) {
            $lawyer_avatar = Storage::disk('s3')->putFile('lawyer-avatar', $request->file(TableConstants::KEY_LAWYERS_LAWYER_AVATAR));
            $is_upload = true;
        } else {
            $lawyer_avatar = "";
        }

        $lawyer_id = "l-" . substr((string) Str::uuid(), 0, 13);
        $lawyer_attribute[TableConstants::KEY_LAWYERS_LAWYER_ID]           = $lawyer_id;
        $lawyer_attribute[TableConstants::KEY_LAWYERS_LAWYER_AVATAR]       = "";
        $lawyer_attribute[TableConstants::KEY_LAWYERS_LAWYER_INTRO]        = "";
        $lawyer_attribute[TableConstants::KEY_LAWYERS_LAWYER_AI_AVATAR]    = $lawyer_avatar;
        $lawyer_attribute[TableConstants::KEY_LAWYERS_LAWYER_IS_AI_AVATAR] = 1;
        $lawyer_attribute[TableConstants::KEY_LAWYERS_LAWYER_NAME]         = $data[TableConstants::KEY_USERS_LASTNAME] . "　" . $data[TableConstants::KEY_USERS_FIRSTNAME];
        $lawyer_attribute[TableConstants::KEY_LAWYERS_LAWYER_JOB]          = $data[TableConstants::KEY_LAWYERS_LAWYER_JOB];
        $lawyer_attribute[TableConstants::KEY_LAWYERS_LAWYER_GENDER]       = $data[TableConstants::KEY_LAWYERS_LAWYER_GENDER];
        // $lawyer_attribute[TableConstants::KEY_LAWYERS_LAWYER_NUMBER]       = $data[TableConstants::KEY_LAWYERS_LAWYER_NUMBER];
        $lawyer_attribute[TableConstants::KEY_LAWYERS_LAWYER_URL]          = $data[TableConstants::KEY_LAWYERS_LAWYER_URL];

        $lawyer = DB::transaction(function () use ($user_attributes, $user_attributesDetail, $company_id, $lawyer_attribute) {
            $user    = $this->userRepository->createUser($user_attributes, $user_attributesDetail);

            $lawyer_attribute[TableConstants::KEY_COMPANIES_COMPANY_ID] = $company_id;
            $lawyer_attribute[TableConstants::KEY_LAWYERS_USER_ID] = $user->id;

            $lawyer = $this->lawyerRepository->createLawyer($lawyer_attribute);
            return $lawyer;
        });

        if ($is_upload) {
            getAvatarAnimationService::dispatch($lawyer);
        }

        return new SimpleResource(["lawyer_id" => $lawyer->lawyer_id]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // READ 単一取得
        // $article = Article::find($id);
        // return response($article, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LawyerUpdateRequest $request, string $company_id)
    {
        $result = $this->lawyerRepository->update($request, $company_id);

        if (isset($result['error'])) {
            return new AppErrorResource(
                [
                    AppConstants::RES_JSON_KEY_MSG => $result['error']
                ]
            );
        }

        return new SimpleResource([AppConstants::RES_JSON_KEY_MSG => $result['message']]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $lawyer_id)
    {
        // DELETE
        $result = $this->lawyerRepository->destroy($lawyer_id);

        if (isset($result['error'])) {
            return new AppErrorResource(
                [
                    AppConstants::RES_JSON_KEY_MSG => $result['error']
                ]
            );
        }

        return new SimpleResource([AppConstants::RES_JSON_KEY_MSG => $result['message']]);
    }


    public function getLawyersByCompanyId(Request $request)
    {
        $is_verified = CommonFunc::convertToBoolean($request->input("is_verified"));

        //检查公司ID是否存在
        if (!$request->has(TableConstants::KEY_COMPANY_ID)) {
            return new AppErrorResource(
                [
                    AppConstants::RES_JSON_KEY_MSG => '会社IDが空であるため、法律業務資格者情報取得処理が失敗しました。'
                ]
            );
        }

        $lawyers  = $this->companyRepository->getLawyersByCompanyId($request->input(TableConstants::KEY_COMPANY_ID), $is_verified);


        if (isset($lawyers['error'])) {
            return new AppErrorResource(
                [
                    AppConstants::RES_JSON_KEY_MSG => $lawyers['error']
                ]
            );
        }

        return new LawyerCollection($lawyers);
    }

    public function getLawyerIdByUserId(Request $request)
    {
        //用户id是否存在
        if (!$request->has(TableConstants::KEY_PRIMARY_ID)) {
            return new AppErrorResource(
                [
                    AppConstants::RES_JSON_KEY_MSG => 'ユーザIDが空であるため、法律業務資格者情報取得処理が失敗しました。'
                ]
            );
        }

        $lawyers  = $this->lawyerRepository->getLawyerIdByUserId($request->input(TableConstants::KEY_PRIMARY_ID));

        if (isset($lawyers['error'])) {
            return new AppErrorResource(
                [
                    AppConstants::RES_JSON_KEY_MSG => $lawyers['error']
                ]
            );
        }

        return new LawyerResource($lawyers);
    }

    public function getLawyerInfo(Request $request)
    {
        if (!$request->has(TableConstants::KEY_LAWYERS_LAWYER_ID)) {
            return new AppErrorResource(
                [
                    AppConstants::RES_JSON_KEY_MSG => '法律業務資格者IDが空であるため、法律業務資格者情報取得処理が失敗しました。',
                ]
            );
        }
        $lawyer_id = $request->input(TableConstants::KEY_LAWYERS_LAWYER_ID);
        if ($request->has(TableConstants::KEY_COMPANIES_COMPANY_ID)) {
            $company_id = $request->input(TableConstants::KEY_COMPANIES_COMPANY_ID);
        } elseif ($request->has(TableConstants::KEY_COMPANIES_UNIQ_CODE)) {
            $result = $this->companyRepository->getCompanyIdBycode($request->input(TableConstants::KEY_COMPANIES_UNIQ_CODE));

            if (isset($result['error'])) {
                return new AppErrorResource(
                    [
                        AppConstants::RES_JSON_KEY_MSG => $result['error']
                    ]
                );
            }
            $company_id = $result['data'];
        } else {
            return new AppErrorResource(
                [
                    AppConstants::RES_JSON_KEY_MSG => '会社IDと会社コードが空であるため、法律業務資格者情報取得処理が失敗しました。',
                ]
            );
        }

        $lawyer = $this->lawyerRepository->getLawyerByIdAndCompanyId($lawyer_id, $company_id);

        if (empty($lawyer)) {
            return new AppErrorResource([
                AppConstants::RES_JSON_KEY_MSG => '法律業務資格者が見つかりませんでした。'
            ]);
        }

        return new LawyerResource($lawyer);
    }

    public function getAllLawyers(Request $request)
    {
        $lawyers  = $this->lawyerRepository->getAllLawyers($request);
        return new LawyerCollection($lawyers);
    }

    public function checkLawyerDeletionStatus(Request $request){
        $laywer_id = $request->input("lawyer_id");
        $is_actived = $this->lawyerRepository->checkLawyerDeletionStatus($laywer_id);

        $login_lawyer_id = Auth::user()->lawyer->lawyer_id;

        $message = $is_actived ? "法律業務資格者を削除してもよろしいでしょうか？プランも合わせて解約になります。" : "法律業務資格者を削除してもよろしいでしょうか？";

        $is_logout = $laywer_id == $login_lawyer_id;

        $message = $is_logout ? $message. "削除後自動的にログアウトになります。" : $message;

        return new SimpleResource([
            "message" => $message,
            "isLogout" => $is_logout
        ]);
    }
}
