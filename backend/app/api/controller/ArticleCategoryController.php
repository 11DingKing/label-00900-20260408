<?php
declare(strict_types=1);

namespace app\api\controller;

use app\service\ArticleService;
use app\validate\CategoryValidate;
use think\exception\ValidateException;

class ArticleCategoryController extends BaseController
{
    protected $articleService;
    
    protected function initialize()
    {
        $this->articleService = new ArticleService();
    }
    
    /**
     * 分类列表
     * 后台（有adminId）返回所有分类，前台只返回启用的分类
     */
    public function index()
    {
        // 检查是否是后台请求（通过JWT认证）
        if ($this->getAdminId() > 0) {
            $list = $this->articleService->getCategoryList();
        } else {
            $list = $this->articleService->getEnabledCategoryList();
        }
        return success($list);
    }
    
    /**
     * 创建分类
     */
    public function save()
    {
        $data = $this->request->post();
        
        try {
            validate(CategoryValidate::class)->scene('create')->check($data);
        } catch (ValidateException $e) {
            return error($e->getError(), 422);
        }
        
        try {
            $category = $this->articleService->createCategory($data, $this->getAdminId());
            return success(['id' => $category->id], '创建成功');
        } catch (\Exception $e) {
            return error($e->getMessage());
        }
    }
    
    /**
     * 更新分类
     */
    public function update($id)
    {
        $data = $this->request->put();
        
        try {
            validate(CategoryValidate::class)->scene('update')->check($data);
        } catch (ValidateException $e) {
            return error($e->getError(), 422);
        }
        
        try {
            $this->articleService->updateCategory((int)$id, $data, $this->getAdminId());
            return success([], '更新成功');
        } catch (\Exception $e) {
            return error($e->getMessage());
        }
    }
    
    /**
     * 删除分类
     */
    public function delete($id)
    {
        try {
            $this->articleService->deleteCategory((int)$id, $this->getAdminId());
            return success([], '删除成功');
        } catch (\Exception $e) {
            return error($e->getMessage());
        }
    }
}
