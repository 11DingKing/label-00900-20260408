<?php
declare(strict_types=1);

namespace app\service;

use app\model\Document;
use app\model\DocumentCategory;
use think\facade\Log;

class DocumentService
{
    /**
     * 获取文档列表(后台)
     */
    public function getAdminList(array $params): array
    {
        $query = Document::with(['category']);
        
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
     * 获取文档详情
     */
    public function getDetail(int $id): ?Document
    {
        return Document::with(['category'])->find($id);
    }
    
    /**
     * 创建文档
     */
    public function create(array $data, int $adminId): Document
    {
        $document = Document::create($data);
        Log::info("[Document] Created ID:{$document->id} by Admin:{$adminId}");
        return $document;
    }
    
    /**
     * 更新文档
     */
    public function update(int $id, array $data, int $adminId): bool
    {
        $document = Document::findOrFail($id);
        $result = $document->save($data);
        Log::info("[Document] Updated ID:{$id} by Admin:{$adminId}");
        return $result;
    }
    
    /**
     * 删除文档
     */
    public function delete(int $id, int $adminId): bool
    {
        $document = Document::findOrFail($id);
        $result = $document->delete();
        Log::info("[Document] Deleted ID:{$id} by Admin:{$adminId}");
        return $result;
    }
    
    /**
     * 获取前台文档树
     */
    public function getFrontTree(int $categoryId): array
    {
        $list = Document::where('category_id', $categoryId)
            ->where('status', 1)
            ->where('parent_id', 0)
            ->with(['children' => function($query) {
                $query->where('status', 1)->order('sort', 'asc');
            }])
            ->order('sort', 'asc')
            ->select()
            ->toArray();
            
        return $list;
    }
    
    /**
     * 获取前台文档详情
     */
    public function getFrontDetail(int $id): ?Document
    {
        return Document::with(['category'])
            ->where('status', 1)
            ->find($id);
    }
    
    /**
     * 获取分类列表（后台管理，显示所有分类）
     */
    public function getCategoryList(): array
    {
        return DocumentCategory::order('sort', 'desc')
            ->order('id', 'desc')
            ->select()
            ->toArray();
    }
    
    /**
     * 获取启用的分类列表（前台使用）
     */
    public function getEnabledCategoryList(): array
    {
        return DocumentCategory::where('status', 1)
            ->order('sort', 'desc')
            ->select()
            ->toArray();
    }
    
    /**
     * 创建分类
     */
    public function createCategory(array $data, int $adminId): DocumentCategory
    {
        $category = DocumentCategory::create($data);
        Log::info("[DocumentCategory] Created ID:{$category->id} by Admin:{$adminId}");
        return $category;
    }
    
    /**
     * 更新分类
     */
    public function updateCategory(int $id, array $data, int $adminId): bool
    {
        $category = DocumentCategory::findOrFail($id);
        $result = $category->save($data);
        Log::info("[DocumentCategory] Updated ID:{$id} by Admin:{$adminId}");
        return $result;
    }
    
    /**
     * 删除分类
     */
    public function deleteCategory(int $id, int $adminId): bool
    {
        $category = DocumentCategory::findOrFail($id);
        $count = Document::where('category_id', $id)->count();
        if ($count > 0) {
            throw new \Exception('该分类下还有文档，无法删除');
        }
        $result = $category->delete();
        Log::info("[DocumentCategory] Deleted ID:{$id} by Admin:{$adminId}");
        return $result;
    }
}
