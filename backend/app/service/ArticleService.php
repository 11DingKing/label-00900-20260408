<?php
declare(strict_types=1);

namespace app\service;

use app\model\Article;
use app\model\ArticleCategory;
use think\facade\Log;

class ArticleService
{
    /**
     * 获取文章列表(后台)
     */
    public function getAdminList(array $params): array
    {
        $query = Article::with(['category']);
        
        if (!empty($params['title'])) {
            $query->whereLike('title', '%' . $params['title'] . '%');
        }
        if (isset($params['category_id']) && $params['category_id'] !== '') {
            $query->where('category_id', $params['category_id']);
        }
        if (isset($params['status']) && $params['status'] !== '') {
            $query->where('status', $params['status']);
        }
        
        $page = (int)($params['page'] ?? 1);
        $pageSize = (int)($params['page_size'] ?? 10);
        
        $total = $query->count();
        $list = $query->order('sort', 'desc')
            ->order('id', 'desc')
            ->page($page, $pageSize)
            ->select();
            
        return [
            'list'      => $list,
            'total'     => $total,
            'page'      => $page,
            'page_size' => $pageSize,
        ];
    }
    
    /**
     * 获取文章详情
     */
    public function getDetail(int $id): ?Article
    {
        return Article::with(['category'])->find($id);
    }
    
    /**
     * 创建文章
     */
    public function create(array $data, int $adminId): Article
    {
        $article = Article::create($data);
        Log::info("[Article] Created ID:{$article->id} by Admin:{$adminId}");
        return $article;
    }
    
    /**
     * 更新文章
     */
    public function update(int $id, array $data, int $adminId): bool
    {
        $article = Article::findOrFail($id);
        $result = $article->save($data);
        Log::info("[Article] Updated ID:{$id} by Admin:{$adminId}");
        return $result;
    }
    
    /**
     * 删除文章
     */
    public function delete(int $id, int $adminId): bool
    {
        $article = Article::findOrFail($id);
        $result = $article->delete();
        Log::info("[Article] Deleted ID:{$id} by Admin:{$adminId}");
        return $result;
    }
    
    /**
     * 获取前台文章列表
     */
    public function getFrontList(array $params): array
    {
        $query = Article::with(['category'])
            ->where('status', 1);
        
        if (!empty($params['category_id'])) {
            $query->where('category_id', $params['category_id']);
        }
        if (!empty($params['keyword'])) {
            $query->whereLike('title|keywords', '%' . $params['keyword'] . '%');
        }
        
        $page = (int)($params['page'] ?? 1);
        $pageSize = (int)($params['page_size'] ?? 10);
        
        $total = $query->count();
        $list = $query->field('id,title,cover,description,category_id,view_count,created_at')
            ->order('sort', 'desc')
            ->order('id', 'desc')
            ->page($page, $pageSize)
            ->select();
            
        return [
            'list'      => $list,
            'total'     => $total,
            'page'      => $page,
            'page_size' => $pageSize,
        ];
    }
    
    /**
     * 获取前台文章详情
     */
    public function getFrontDetail(int $id): ?Article
    {
        $article = Article::with(['category'])
            ->where('status', 1)
            ->find($id);
            
        if ($article) {
            $article->incrementView();
        }
        
        return $article;
    }
    
    /**
     * 获取分类列表（后台管理，显示所有分类）
     */
    public function getCategoryList(): array
    {
        return ArticleCategory::order('sort', 'desc')
            ->order('id', 'desc')
            ->select()
            ->toArray();
    }
    
    /**
     * 获取启用的分类列表（前台使用）
     */
    public function getEnabledCategoryList(): array
    {
        return ArticleCategory::where('status', 1)
            ->order('sort', 'desc')
            ->select()
            ->toArray();
    }
    
    /**
     * 创建分类
     */
    public function createCategory(array $data, int $adminId): ArticleCategory
    {
        $category = ArticleCategory::create($data);
        Log::info("[ArticleCategory] Created ID:{$category->id} by Admin:{$adminId}");
        return $category;
    }
    
    /**
     * 更新分类
     */
    public function updateCategory(int $id, array $data, int $adminId): bool
    {
        $category = ArticleCategory::findOrFail($id);
        $result = $category->save($data);
        Log::info("[ArticleCategory] Updated ID:{$id} by Admin:{$adminId}");
        return $result;
    }
    
    /**
     * 删除分类
     */
    public function deleteCategory(int $id, int $adminId): bool
    {
        $category = ArticleCategory::findOrFail($id);
        
        // 检查是否有文章
        $count = Article::where('category_id', $id)->count();
        if ($count > 0) {
            throw new \Exception('该分类下还有文章，无法删除');
        }
        
        $result = $category->delete();
        Log::info("[ArticleCategory] Deleted ID:{$id} by Admin:{$adminId}");
        return $result;
    }
}
