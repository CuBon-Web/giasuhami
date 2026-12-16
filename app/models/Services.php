<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;
use App\models\ServiceCate;
class Services extends Model
{
    protected $table = "services";
    public function cate()
    {
        return $this->hasOne(ServiceCate::class,'id','cate_id');
    }
    public function saveServices($request)
    {
        $id = $request->id;
        $query = ($id != "")
            ? Services::where(['id' => $id])->first()
            : null;
        if (!$query) {
            $query = new Services();
        }

        $name = is_array($request->name)
            ? ($request->name[0]['content'] ?? '')
            : $request->name;
        $icon = preg_replace('/^bi\s+/', '', trim((string) $request->input('home_icon', '')));

        $query->name = $name;
        $query->slug = to_slug($name);
        $query->content = json_encode($request->content);
        $query->description = json_encode($request->description);
        $query->status = $request->status;
        $query->status_home = $request->status_home;
        $query->home_tag = $request->home_tag;
        if ($icon !== '') {
            $query->home_icon = $icon;
        }
        $query->home_accent = (int) $request->home_accent === 1 ? 1 : 0;
        $query->home_link = $request->home_link ?: '#dang-ky';
        $query->home_cta = $request->home_cta ?: 'Đăng ký';
        $query->image = $request->image;
        $cateId = (int) $request->input('cate_id');
        if ($cateId > 0) {
            $cate = ServiceCate::where('id', $cateId)->first();
            $query->cate_id = $cateId;
            $query->cate_slug = $cate ? $cate->slug : '';
        } elseif (!$query->exists) {
            $query->cate_id = 0;
            $query->cate_slug = '';
        }
        $query->save();

        return $query;
    }
}
