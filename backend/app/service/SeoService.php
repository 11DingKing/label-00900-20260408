<?php
declare(strict_types=1);

namespace app\service;

use app\model\SeoSetting;
use think\facade\Log;

class SeoService
{
    /**
     * 获取SEO配置列表
     */
    public function getList(): array
    {
        return SeoSetting::order('id', 'asc')->select()->toArray();
    }
    
    /**
     * 保存SEO配置
     */
    public function save(array $data, int $adminId): bool
    {
        $pageKey = $data['page_key'];
        
        $seo = SeoSetting::where('page_key', $pageKey)->find();
        
        if ($seo) {
            $seo->save($data);
        } else {
            SeoSetting::create($data);
        }
        
        Log::info("[SeoSetting] Saved page_key:{$pageKey} by Admin:{$adminId}");
        return true;
    }
    
    /**
     * 根据page_key获取SEO配置
     */
    public function getByPageKey(string $pageKey): ?SeoSetting
    {
        return SeoSetting::where('page_key', $pageKey)->find();
    }
    
    /**
     * 删除SEO配置
     */
    public function delete(string $pageKey, int $adminId): bool
    {
        $seo = SeoSetting::where('page_key', $pageKey)->find();
        if (!$seo) {
            throw new \Exception('SEO配置不存在');
        }
        
        $result = $seo->delete();
        Log::info("[SeoSetting] Deleted page_key:{$pageKey} by Admin:{$adminId}");
        return $result;
    }
}
