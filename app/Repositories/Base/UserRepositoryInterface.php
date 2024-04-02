<?php

namespace App\Repositories\Base;


interface UserRepositoryInterface
{
    public function getUserDetail();
    public function update($data, $id);
    public function createUser($attributes, $attributesDetail);
    public function kcreateUser($attributes);
    public function updatePassword($password);
    public function destroy();
}
