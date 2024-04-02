<?php

namespace App\Repositories\Base;


interface ChatRepositoryInterface
{
    public function index($is_order_by_desc, $is_group_by_law);

    public function save($data);
    public function destroy($id,$type);
    public function getDailyQuestionsCount();
}
