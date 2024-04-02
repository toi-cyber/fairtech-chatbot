<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Repositories\Base\CompanyRepositoryInterface;
use App\Repositories\Base\LawyerRepositoryInterface;
use App\Repositories\Base\UserRepositoryInterface;
use App\Utils\AppConstants;
use App\Utils\TableConstants;
use App\Http\Requests\RegisterRequest;
use App\Jobs\getAvatarAnimationService;
use App\Rules\CustomEmailRule;
use DB;
use Str;
use Storage;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */
    private $userRepository;
    private $companyRepository;
    private $lawyerRepository;

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(UserRepositoryInterface $userRepository,
        CompanyRepositoryInterface $companyRepository,
        LawyerRepositoryInterface $lawyerRepository)
    {
        // $this->middleware('guest');
        $this->userRepository = $userRepository;
        $this->companyRepository = $companyRepository;
        $this->lawyerRepository = $lawyerRepository;
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'max:255', 'string', 'min:8'],
            'lastname' => ['max:255', 'string', 'required'],
            'firstname' => ['max:255', 'string', 'required'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        return User::create([
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'lastname' => $data['lastname'],
            'firstname' => $data['firstname'],
        ]);
    }

    protected function registered(Request $request, $user)
    {
        if ($request->isXmlHttpRequest()) {
            return response()->json(
                [
                    AppConstants::RES_JSON_KEY_STATUS => AppConstants::RES_JSON_STATUS_NORMAL,
                    AppConstants::RES_JSON_KEY_MSG => "register successful"
                ]
            );
        }
    }

    public function kstore(Request $request){
        $data = Validator::make(
            $request->all(),
            [
                TableConstants::KEY_USERS_EMAIL => ['required', 'string', 'email', 'max:255', 'unique:k_users'],
            ],
            [
            ],
            [
                TableConstants::KEY_USERS_EMAIL       => 'メールアドレス',
            ]
        )->validate();

        $result = $this->userRepository->kcreateUser($data);
            return response()->json(
                [
                    AppConstants::RES_JSON_KEY_STATUS => AppConstants::RES_JSON_STATUS_NORMAL,
                    "is_created" => $result["is_created"],
                    AppConstants::RES_JSON_KEY_MSG => $result["msg"],
                ]);

    }

    public function store(RegisterRequest $request)
    {
        // 数据校验
        $data = $request->validated();

        //数据准备
        $user_attributes[TableConstants::KEY_USERS_EMAIL]      = $data[TableConstants::KEY_USERS_EMAIL];
        $user_attributes[TableConstants::KEY_USERS_PASSWORD]   = Hash::make($data[TableConstants::KEY_USERS_PASSWORD]);
        $user_attributes[TableConstants::KEY_USERS_FIRSTNAME]  = $data[TableConstants::KEY_USERS_FIRSTNAME];
        $user_attributes[TableConstants::KEY_USERS_LASTNAME]   = $data[TableConstants::KEY_USERS_LASTNAME];
        $user_attributes[TableConstants::KEY_USERS_GENDER]     = $data[TableConstants::KEY_LAWYERS_LAWYER_GENDER];
        $user_attributesDetail[AppConstants::KEY_ROLES_NAME] = AppConstants::FLG_ROLE_ADMIN;

        $company_id = "C-" . substr((string) Str::uuid(), 0, 13);
        $company_attributes[TableConstants::KEY_COMPANIES_COMPANY_ID]   = $company_id;
        $company_attributes[TableConstants::KEY_COMPANIES_COMPANY_NAME] = $data[TableConstants::KEY_COMPANIES_COMPANY_NAME];
        $company_attributes[TableConstants::KEY_COMPANIES_UNIQ_CODE]    = str_replace('-', '', $company_attributes[TableConstants::KEY_COMPANIES_COMPANY_ID]);
        
        // 图片保存
        $manImagePath = public_path('img/register_img/default_avatar_man.png');
        $womanImagePath = public_path('img/register_img/default_avatar_woman.png');
        $is_upload = false;
        if ($request->hasfile(TableConstants::KEY_LAWYERS_LAWYER_AVATAR)) {
            $lawyer_avatar = Storage::disk('s3')->putFile('lawyer-avatar', $request->file(TableConstants::KEY_LAWYERS_LAWYER_AVATAR));
            $is_upload = true;
        } else {
            // $lawyer_avatar = "";
            // 用户没有上传头像，使用默认头像
            if ($data[TableConstants::KEY_LAWYERS_LAWYER_GENDER] == "F") {
                // 如果是女性，使用默认女性头像
                $lawyer_avatar = Storage::disk('s3')->putFile('lawyer-avatar', new \Illuminate\Http\File($womanImagePath));
            } else {
                // 否则使用默认男性头像
                $lawyer_avatar = Storage::disk('s3')->putFile('lawyer-avatar', new \Illuminate\Http\File($manImagePath));
            }
            $is_upload = true;
        }

        $lawyer_id = "l-" . substr((string) Str::uuid(), 0, 13);
        $lawyer_attribute[TableConstants::KEY_LAWYERS_LAWYER_ID]           = $lawyer_id;
        $lawyer_attribute[TableConstants::KEY_LAWYERS_LAWYER_AVATAR]       = "";
        $lawyer_attribute[TableConstants::KEY_LAWYERS_LAWYER_INTRO]        = "";
        $lawyer_attribute[TableConstants::KEY_LAWYERS_LAWYER_AI_AVATAR]    = $lawyer_avatar;
        $lawyer_attribute[TableConstants::KEY_LAWYERS_LAWYER_IS_AI_AVATAR] = 1;
        $lawyer_attribute[TableConstants::KEY_LAWYERS_LAWYER_NAME]         = $data[TableConstants::KEY_USERS_LASTNAME]."　". $data[TableConstants::KEY_USERS_FIRSTNAME];
        $lawyer_attribute[TableConstants::KEY_LAWYERS_LAWYER_JOB]          = $data[TableConstants::KEY_LAWYERS_LAWYER_JOB];
        $lawyer_attribute[TableConstants::KEY_LAWYERS_LAWYER_GENDER]       = $data[TableConstants::KEY_LAWYERS_LAWYER_GENDER];
        // $lawyer_attribute[TableConstants::KEY_LAWYERS_LAWYER_NUMBER]       = $data[TableConstants::KEY_LAWYERS_LAWYER_NUMBER];
        $lawyer_attribute[TableConstants::KEY_LAWYERS_LAWYER_URL]          = $data[TableConstants::KEY_LAWYERS_LAWYER_URL];

        $lawyer = DB::transaction(function () use ($user_attributes,$user_attributesDetail,$company_attributes, $lawyer_attribute) {
            $company = $this->companyRepository->createCompany($company_attributes);
            $user    = $this->userRepository->createUser($user_attributes, $user_attributesDetail);

            $lawyer_attribute[TableConstants::KEY_COMPANIES_COMPANY_ID] = $company->company_id;
            $lawyer_attribute[TableConstants::KEY_LAWYERS_USER_ID] = $user->id;
            $lawyer_attribute[TableConstants::KEY_CREATOR_ID] = $user->id;
            $lawyer_attribute[TableConstants::KEY_UPDATER_ID] = $user->id;
            
            $lawyer = $this->lawyerRepository->createLawyer($lawyer_attribute);
            return $lawyer;
        });

        if($is_upload){
            getAvatarAnimationService::dispatch($lawyer);
        }

        return response()->json(
            [
                AppConstants::RES_JSON_KEY_STATUS => AppConstants::RES_JSON_STATUS_NORMAL,
                AppConstants::RES_JSON_KEY_MSG => "登録しました。",
                "lawyer_id" => $lawyer_id,
                "company_id" => $company_id
            ]
        );
    }

    public function registerGeneral(Request $request)
    {
        // 数据校验
        $data = Validator::make(
            $request->all(),
            [
                // 'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
                'email' => ['required', 'string', 'email', 'max:255', new CustomEmailRule() ],
                'password' => ['required', 'max:255', 'string', 'min:8'],
                'lastname' => ['required','max:255', 'string'],
                'firstname' => ['required', 'max:255', 'string'],
                'gender' => ['required','in:F,M'],
            ],
            [],
            [
                'email' => 'メールアドレス',
                'password' => 'パスワード',
                'lastname' => '氏',
                'firstname' => '名',
                'gender' => '性別'
            ]
        )->validate();

        //数据准备
        $user_attributes[TableConstants::KEY_USERS_EMAIL]      = $data[TableConstants::KEY_USERS_EMAIL];
        $user_attributes[TableConstants::KEY_USERS_PASSWORD]   = Hash::make($data[TableConstants::KEY_USERS_PASSWORD]);
        $user_attributes[TableConstants::KEY_USERS_FIRSTNAME]  = $data[TableConstants::KEY_USERS_FIRSTNAME];
        $user_attributes[TableConstants::KEY_USERS_LASTNAME]   = $data[TableConstants::KEY_USERS_LASTNAME];
        $user_attributes[TableConstants::KEY_USERS_GENDER]     = $data[TableConstants::KEY_USERS_GENDER];
        $user_attributesDetail[AppConstants::KEY_ROLES_NAME] = AppConstants::FLG_ROLE_GENDERAL_USER;

        $this->userRepository->createUser($user_attributes, $user_attributesDetail);

        return response()->json(
            [
                AppConstants::RES_JSON_KEY_STATUS => AppConstants::RES_JSON_STATUS_NORMAL,
                AppConstants::RES_JSON_KEY_MSG => "登録しました。",
            ]
        );
    }
}
