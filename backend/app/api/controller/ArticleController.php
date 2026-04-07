<?php
declare(strict_types=1);

namespace app\api\controller;

use app\service\ArticleService;
use app\validate\ArticleValidate;
use think\exception\ValidateException;

class ArticleController extends BaseController
{
    protected $articleService;
    
    protected function initialize()
    {
        $this->articleService = new ArticleService();
    }
    
    /**
     * 文章列表(后台)
     */
    public function index()
    {
        $params = array_merge($this->getPageParams(), $this->request->get());
        $result = $this->articleService->getAdminList($params);
        return success($result);
    }
    
    /**
     * 文章详情
     */
    public function read($id)
    {
        $article = $this->articleService->getDetail((int)$id);
        if (!$article) {
            return error('文章不存在', 404);
        }
        return success($article);
    }
    
    /**
     * 创建文章
     */
    public function save()
    {
        $data = $this->request->post();
        
        try {
            validate(ArticleValidate::class)->scene('create')->check($data);
        } catch (ValidateException $e) {
            return error($e->getError(), 422);
        }
        
        try {
            $article = $this->articleService->create($data, $this->getAdminId());
            return success(['id' => $article->id], '创建成功');
        } catch (\Exception $e) {
            return error($e->getMessage());
        }
    }
    
    /**
     * 更新文章
     */
    public function update($id)
    {
        $data = $this->request->put();
        
        try {
            validate(ArticleValidate::class)->scene('update')->check($data);
        } catch (ValidateException $e) {
            return error($e->getError(), 422);
        }
        
        try {
            $this->articleService->update((int)$id, $data, $this->getAdminId());
            return success([], '更新成功');
        } catch (\Exception $e) {
            return error($e->getMessage());
        }
    }
    
    /**
     * 删除文章
     */
    public function delete($id)
    {
        try {
            $this->articleService->delete((int)$id, $this->getAdminId());
            return success([], '删除成功');
        } catch (\Exception $e) {
            return error($e->getMessage());
        }
    }
    
    /**
     * 前台文章列表
     */
    public function frontList()
    {
        $params = array_merge($this->getPageParams(), $this->request->get());
        $result = $this->articleService->getFrontList($params);
        return success($result);
    }
    
    /**
     * 前台文章详情
     */
    public function frontDetail($id)
    {
        $article = $this->articleService->getFrontDetail((int)$id);
        if (!$article) {
            return error('文章不存在', 404);
        }
        return success($article);
    }
}
