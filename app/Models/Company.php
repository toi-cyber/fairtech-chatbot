<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use App\Models\Lawyer;
use App\Exceptions\AppException;
use App\Utils\AppConstants;

class Company extends Model
{
    use HasFactory;
    protected $table = 'companies';

    protected static function booted(): void
    {
        static::updating(function (Company $company) {
            $isDirty = $company->isDirty('company_logo');
            if($isDirty){
                $company->deleteAvatar();
            }
            
        });
    }

    protected $guarded = [];

    public function getLogoUrlAttribute()
    {
        if ($this->company_logo !== "" && $this->company_logo !== null) {
            return Storage::disk("public")->url($this->company_logo);
        } else {
            return "";
        }
    }

    // 获取公司关联的所有律师
    public function lawyers()
    {
        return $this->hasMany(Lawyer::class,"company_id","company_id");
    }

    public function deleteAvatar()
    {
        // 获取当前公司的旧图片
        $oldLogo = $this->getOriginal('company_logo') ?? null;
        // 删除旧图片
        if ($oldLogo) {
            $is_deleted = Storage::disk("public")->delete($oldLogo);
            if (!$is_deleted) {
                $msg = "法律事務所ロゴ削除に失敗しました。";
                \Log::error("法律事務所ロゴ削除に失敗しました。", ["company_logo" => $oldLogo]);
                throw new AppException(
                    AppConstants::RES_APP_ERROR_CODE_INPUT_ERROR,
                    $msg
                );
            } else {
                \Log::info("法律事務所ロゴ削除にしました。法律事務所ロゴ: " . $oldLogo);
            }
        }
    }
}
