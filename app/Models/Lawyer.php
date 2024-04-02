<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use App\Exceptions\AppException;
use App\Utils\AppConstants;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lawyer extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = [];

    protected static function booted(): void
    {
        static::updating(function (Lawyer $lawyer) {
            $isDirty = $lawyer->isDirty('lawyer_avatar');
            if ($isDirty) {
                $lawyer->deleteAvatar();
            }

            $isDirty = $lawyer->isDirty('lawyer_ai_avatar');
            if ($isDirty) {
                $lawyer->deleteAiAvatar();
            }
        });

        static::deleting(function (Lawyer $lawyer) {
            //删除聊天历史
            $lawyer->chats()->delete();
            if ($lawyer->user) {
                // 删除用户
                $lawyer->user->delete();
            }
        });
    }

    public function company()
    {
        return $this->belongsTo(Company::class, "company_id", "company_id");
    }

    /**
     * 获取律师头像的公共 URL 地址。
     */
    public function getAvatarUrlAttribute()
    {
        if ($this->lawyer_avatar !== "" && $this->lawyer_avatar !== null) {
            return Storage::disk("public")->url($this->lawyer_avatar);
        } else {
            return "";
        }
    }

    /**
     * 获取律师AI头像的公共 URL 地址。
     */
    public function getAiAvatarUrlAttribute()
    {
        if (!empty($this->lawyer_ai_avatar) && $this->lawyer_ai_avatar !== '') {
            // return Storage::disk("s3")->url($this->lawyer_ai_avatar);
            return Storage::disk("s3")->temporaryUrl($this->lawyer_ai_avatar, now()->addMinutes(50));
        } else {
            return $this->lawyer_ai_avatar;
        }
    }

    /**
     * 获取律师AI头像视频的公共 URL 地址。
     */
    public function getAiAvatarVideoUrlAttribute()
    {
        if (!empty($this->lawyer_ai_avatar_animations) && $this->lawyer_ai_avatar_animations !== '') {
            return Storage::disk("s3")->temporaryUrl($this->lawyer_ai_avatar_animations, now()->addMinutes(50));
        } else {
            return "";
        }
    }

    public function deleteAvatar()
    {
        // 获取当前律师的旧图片
        $oldAvatar = $this->getOriginal('lawyer_avatar') ?? null;
        // 删除旧图片
        if ($oldAvatar) {
            $is_deleted = Storage::disk("public")->delete($oldAvatar);
            if (!$is_deleted) {
                $msg = "法律業務資格者のアイコン削除に失敗しました。";
                \Log::error("法律業務資格者のアイコン削除に失敗しました。", ["lawyer_avatar_url" => $oldAvatar]);
                throw new AppException(
                    AppConstants::RES_APP_ERROR_CODE_INPUT_ERROR,
                    $msg
                );
            }else{
                \Log::info("法律業務資格者のアイコン削除にしました。アイコンのurl: " . $oldAvatar);
            }
        }
    }

    public function deleteAiAvatar()
    {
        // 获取当前律师的旧AI头像
        $oldAiAvatar = $this->getOriginal('lawyer_ai_avatar') ?? null;
        // 删除旧图片
        if ($oldAiAvatar) {
            $is_deleted = Storage::disk("s3")->delete($oldAiAvatar);
            if(!$is_deleted){
                $msg = "法律業務資格者のAI アバター削除に失敗しました。";
                \Log::error("法律業務資格者のAI アバター削除に失敗しました。", ["lawyer_ai_avatar" => $oldAiAvatar]);
                throw new AppException(
                    AppConstants::RES_APP_ERROR_CODE_INPUT_ERROR,
                    $msg
                );
            }else{
                \Log::info("法律業務資格者のAI アバター削除にしました。AI アバター: " . $oldAiAvatar);
            }
        }
    }

    public function user()
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }

    // 一个律师可以有多个聊天记录
    public function chats()
    {
        return $this->hasMany(Chat::class, 'lawyer_id', 'lawyer_id');
    }

    /**
     * 获取公开状态
     */
    public function getVerifiedStatusAttribute()
    {
        if (empty($this->verified_at)) {
            return "private";
        } else {
            return "public";
        }
    }
}
