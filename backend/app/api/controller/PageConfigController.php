<?php
declare(strict_types=1);

namespace app\api\controller;

use app\service\PageConfigService;
use app\validate\PageConfigValidate;
use think\exception\ValidateException;

class PageConfigController extends BaseController
{
    protected $pageConfigService;
    
    protected function initialize()
    {
        $this->pageConfigService = new PageConfigService();
    }
    
    /**
     * 配置列表
     */
    public function index()
    {
        $params = array_merge($this->getPageParams(), $this->request->get());
        $result = $this->pageConfigService->getList($params);
        return success($result);
    }
    
    /**
     * 配置详情
     */
    public function read($id)
    {
        $config = $this->pageConfigService->getDetail((int)$id);
        if (!$config) {
            return error('配置不存在', 404);
        }
        return success($config);
    }
    
    /**
     * 创建配置
     */
    public function save()
    {
        $data = $this->request->post();
        
        try {
            validate(PageConfigValidate::class)->scene('create')->check($data);
        } catch (ValidateException $e) {
            return error($e->getError(), 422);
        }
        
        try {
            $config = $this->pageConfigService->create($data, $this->getAdminId());
            return success(['id' => $config->id], '创建成功');
        } catch (\Exception $e) {
            return error($e->getMessage());
        }
    }
    
    /**
     * 更新配置
     */
    public function update($id)
    {
        $data = $this->request->put();
        
        try {
            validate(PageConfigValidate::class)->scene('update')->check($data);
        } catch (ValidateException $e) {
            return error($e->getError(), 422);
        }
        
        try {
            $this->pageConfigService->update((int)$id, $data, $this->getAdminId());
            return success([], '更新成功');
        } catch (\Exception $e) {
            return error($e->getMessage());
        }
    }
    
    /**
     * 删除配置
     */
    public function delete($id)
    {
        try {
            $this->pageConfigService->delete((int)$id, $this->getAdminId());
            return success([], '删除成功');
        } catch (\Exception $e) {
            return error($e->getMessage());
        }
    }
    
    /**
     * 前台获取页面配置
     */
    public function frontConfig($pageKey)
    {
        $config = $this->pageConfigService->getByPageKey($pageKey);
        if (!$config) {
            return error('配置不存在', 404);
        }
        return success($config);
    }
}
