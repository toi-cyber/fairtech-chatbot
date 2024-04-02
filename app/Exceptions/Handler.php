<?php

namespace App\Exceptions;

use App\Http\Resources\ErrorResource;
use App\Utils\AppConstants;
use App\Utils\AppMessages;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use Exception;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\QueryException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class Handler extends ExceptionHandler
{

    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels
    = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport
    = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation
     * exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash
    = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register(): void
    {
        $this->reportable(
            function (Throwable $e) {
                //
            }
        );

        $this->renderable(
            function (Exception $exception, $request) {
                $msg         = $exception->getMessage();

                $errorCode   = $this->isHttpException($exception)
                    ? $exception->getStatusCode() : 999;

                $errorStatus = $exception instanceof AppException
                    ? AppConstants::RES_JSON_STATUS_APP_ERROR
                    : AppConstants::RES_JSON_STATUS_SYS_ERROR;

                if ($exception instanceof ValidationException) {
                    //请求未通过 Laravel 的 FormValidator 验证时会抛出此异常
                    $msg         = AppMessages::MSG_ECMCR004;
                    $errorStatus = AppConstants::RES_JSON_STATUS_APP_ERROR;
                    \LogService::outErrorLog(
                        $msg,
                        $exception->errors()
                    );

                    $msg = implode(
                        "\r\n",
                        array_map(
                            function ($errors) {
                                return implode("\r\n", $errors);
                            },
                            $exception->errors()
                        )
                    );

                    return response()->json(
                        new ErrorResource(
                            [
                                AppConstants::RES_JSON_KEY_STATUS     => $errorStatus,
                                AppConstants::RES_JSON_KEY_MSG        => $msg,
                                AppConstants::RES_JSON_KEY_ERROR_CODE => $errorCode,
                            ]
                        )
                    );
                } elseif (
                    $exception instanceof AuthenticationException
                ) {
                    $errorStatus = AppConstants::RES_JSON_STATUS_APP_ERROR;
                    $errorCode   = 401;
                    // ログインしていない、あるいは、期限切れ
                    $msg = AppMessages::MSG_ECMCR003;
                    \LogService::outErrorLog(
                        $msg,
                        [
                            'URI'    => $request->getRequestUri(),
                            'Method' => $request->getMethod(),
                        ]
                    );

                    return response()->json(
                        new ErrorResource(
                            [
                                AppConstants::RES_JSON_KEY_STATUS     => $errorStatus,
                                AppConstants::RES_JSON_KEY_MSG        => $msg,
                                AppConstants::RES_JSON_KEY_ERROR_CODE => $errorCode,
                            ]
                        )
                    );
                } elseif ($errorCode == 404) {
                    // Routeが見つからない
                    $msg = AppMessages::MSG_ECMCR002;
                    \LogService::outErrorLog(
                        $msg,
                        [
                            'URI'    => $request->getRequestUri(),
                            'Method' => $request->getMethod(),
                        ]
                    );

                    return response()->json(
                        new ErrorResource(
                            [
                                AppConstants::RES_JSON_KEY_STATUS     => $errorStatus,
                                AppConstants::RES_JSON_KEY_MSG        => $msg,
                                AppConstants::RES_JSON_KEY_ERROR_CODE => $errorCode,
                            ]
                        )
                    );
                } elseif ($errorCode == 419) {
                    //没有CSRF Token进行登录时
                    $errorStatus = AppConstants::RES_JSON_STATUS_APP_ERROR;
                    $msg = AppMessages::MSG_ECMCR005;
                    \LogService::outErrorLog(
                        $msg,
                        [
                            'URI'    => $request->getRequestUri(),
                            'Method' => $request->getMethod(),
                        ]
                    );

                    return response()->json(
                        new ErrorResource(
                            [
                                AppConstants::RES_JSON_KEY_STATUS     => $errorStatus,
                                AppConstants::RES_JSON_KEY_MSG        => $msg,
                                AppConstants::RES_JSON_KEY_ERROR_CODE => $errorCode,
                            ]
                        )
                    );
                }elseif ($exception instanceof \Stripe\Exception\ApiErrorException) {
                    //第三方支付api失敗时
                    $errorStatus = AppConstants::RES_JSON_STATUS_APP_ERROR;
                    $msg = "Stripe側で問題が発生しました。";
                    \LogService::outErrorLog(
                        $msg,
                        [
                            'URI'    => $request->getRequestUri(),
                            'Method' => $request->getMethod(),
                        ]
                    );

                    return response()->json(
                        new ErrorResource(
                            [
                                AppConstants::RES_JSON_KEY_STATUS     => $errorStatus,
                                AppConstants::RES_JSON_KEY_MSG        => $msg,
                                AppConstants::RES_JSON_KEY_ERROR_CODE => $errorCode,
                            ]
                        )
                    );
                }elseif($exception instanceof QueryException || $exception instanceof ModelNotFoundException){
                    // Laravel 中执行 SQL 语句发生错误时 或者 使用findOrFail 和 firstOrFail 方法获取单条记录时抛出异常
                    $errorStatus = AppConstants::RES_JSON_STATUS_APP_ERROR;
                    \LogService::outErrorLog(
                        AppMessages::MSG_ECMCM001,
                        [
                            AppConstants::RES_JSON_KEY_STATUS     => $errorStatus,
                            AppConstants::RES_JSON_KEY_MSG        => $msg,
                            AppConstants::RES_JSON_KEY_ERROR_CODE => $errorCode,
                        ]
                    );

                    $msg = "データベース操作に失敗しました。";

                    return response()->json(
                        new ErrorResource(
                            [
                                AppConstants::RES_JSON_KEY_STATUS     => $errorStatus,
                                AppConstants::RES_JSON_KEY_MSG        => $msg,
                                AppConstants::RES_JSON_KEY_ERROR_CODE => $errorCode,
                            ]
                        )
                    );
                }

                \LogService::outErrorLog(
                    AppMessages::MSG_ECMCM001,
                    [
                        AppConstants::RES_JSON_KEY_STATUS     => $errorStatus,
                        AppConstants::RES_JSON_KEY_MSG        => $msg,
                        AppConstants::RES_JSON_KEY_ERROR_CODE => $errorCode,
                    ]
                );

                return response()->json(
                    new ErrorResource(
                        [
                            AppConstants::RES_JSON_KEY_STATUS     => $errorStatus,
                            AppConstants::RES_JSON_KEY_MSG        => $msg,
                            AppConstants::RES_JSON_KEY_ERROR_CODE => $errorCode,
                        ]
                    )
                );
            }
        );

        $this->renderable(
            function (InvalidOrderException $e, $request) {
                return response()->view('errors.invalid-order', [], 500);
            }
        );
    }
}
