<?php
declare(strict_types=1);

namespace app\api\controller;

use app\service\SeoService;

class SeoController extends BaseController
{
    protected $seoService;
    
    protected function initialize()
    {
        $this->seoService = new SeoService();
    }
    
    /**
     * SEO配置列表
     */
    public function index()
    {
        $list = $this->seoService->getList();
        return success($list);
    }
    
    /**
     * 保存SEO配置
     */
    public function save()
    {
        $data = $this->request->post();
        
        if (empty($data['page_key'])) {
            return error('页面标识不能为空', 422);
        }
        
        try {
            $this->seoService->save($data, $this->getAdminId());
            return success([], '保存成功');
        } catch (\Exception $e) {
            return error($e->getMessage());
        }
    }
    
    /**
     * 删除SEO配置
     */
    public function delete($pageKey)
    {
        try {
            $this->seoService->delete($pageKey, $this->getAdminId());
            return success([], '删除成功');
        } catch (\Exception $e) {
            return error($e->getMessage());
        }
    }
    
    /**
     * 前台获取SEO配置
     */
    public function frontSeo($pageKey)
    {
        $seo = $this->seoService->getByPageKey($pageKey);
        if (!$seo) {
            return success([
                'title'       => '',
                'keywords'    => '',
                'description' => '',
            ]);
        }
        return success($seo);
    }
}
