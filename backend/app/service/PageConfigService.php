<?php
declare(strict_types=1);

namespace app\service;

use app\model\PageConfig;
use think\facade\Log;

class PageConfigService
{
    /**
     * 获取配置列表
     */
    public function getList(array $params): array
    {
        $query = PageConfig::order('id', 'desc');
        
        if (!empty($params['page_name'])) {
            $query->whereLike('page_name', '%' . $params['page_name'] . '%');
        }
        
        $page = (int)($params['page'] ?? 1);
        $pageSize = (int)($params['page_size'] ?? 10);
        
        $total = $query->count();
        $list = $query->page($page, $pageSize)->select();
        
        return [
            'list'      => $list,
            'total'     => $total,
            'page'      => $page,
            'page_size' => $pageSize,
        ];
    }
    
    /**
     * 获取配置详情
     */
    public function getDetail(int $id): ?PageConfig
    {
        return PageConfig::find($id);
    }
    
    /**
     * 根据page_key获取配置
     */
    public function getByPageKey(string $pageKey): ?PageConfig
    {
        return PageConfig::where('page_key', $pageKey)
            ->where('status', 1)
            ->find();
    }
    
    /**
     * 创建配置
     */
    public function create(array $data, int $adminId): PageConfig
    {
        // 检查page_key是否已存在
        $exists = PageConfig::where('page_key', $data['page_key'])->find();
        if ($exists) {
            throw new \Exception('页面标识已存在');
        }
        
        $config = PageConfig::create($data);
        Log::info("[PageConfig] Created ID:{$config->id} by Admin:{$adminId}");
        return $config;
    }
    
    /**
     * 更新配置
     */
    public function update(int $id, array $data, int $adminId): bool
    {
        $config = PageConfig::findOrFail($id);
        
        // 检查page_key是否重复
        if (isset($data['page_key'])) {
            $exists = PageConfig::where('page_key', $data['page_key'])
                ->where('id', '<>', $id)
                ->find();
            if ($exists) {
                throw new \Exception('页面标识已存在');
            }
        }
        
        $result = $config->save($data);
        Log::info("[PageConfig] Updated ID:{$id} by Admin:{$adminId}");
        return $result;
    }
    
    /**
     * 删除配置
     */
    public function delete(int $id, int $adminId): bool
    {
        $config = PageConfig::findOrFail($id);
        $result = $config->delete();
        Log::info("[PageConfig] Deleted ID:{$id} by Admin:{$adminId}");
        return $result;
    }
}
