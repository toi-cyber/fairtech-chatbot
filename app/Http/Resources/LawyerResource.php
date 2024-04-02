<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LawyerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public static $wrap = 'lawyer';
    public function toArray(Request $request): array
    {
        return [
            'lawyer_id' => $this->lawyer_id,
            'lawyer_name'=> ($this->user ? $this->user->lastname : '')." ".$this->user->firstname,
            'is_verified' => is_null($this->verified_at) ? false : true,
            'lawyer_lastname' => $this->user->lastname,
            'lawyer_firstname' => $this->user->firstname,
            'lawyer_email' => $this->user->email,
            'lawyer_gender' => $this->user->gender,
            'lawyer_job' => $this->lawyer_job,
            'job_title' => $this->job_title,
            'lawyer_avatar' => $this->ai_avatar_url,
            'lawyer_is_ai_avatar' => $this->lawyer_is_ai_avatar?true:false,
            'lawyer_ai_avatar' => $this->ai_avatar_url,
            'lawyer_intro' => $this->lawyer_intro,
            'lawyer_likes' => $this->lawyer_likes,
            "company_id" => $this->company_id,
            "lawyer_ai_avatar_animations" => $this->ai_avatar_video_url,
            "lawyer_ai_plan"=>$this->lawyer_ai_plan,
            "verified_status" => $this->verified_status,
            "lawyer_url" => $this->lawyer_url,
            "line_id" => $this->line_id,
            "phone" => $this->phone,
            "lawyer_specialty" => json_decode($this->lawyer_specialty),
            "lawyer_good_specialty" => json_decode($this->lawyer_good_specialty),
            "company"=>[
                "company_id" => $this->company_id,
                "company_name" => $this->company->company_name,
                "company_address" => $this->company->company_address,
                "company_code" => $this->company->uniq_code,
                "company_tel_num" => $this->company->company_tel_num,
            ]
        ];
    }
    
    public function with($request)
    {
        return [
            'status' => 1,
            'message' => 'success',
        ];
    }
}
