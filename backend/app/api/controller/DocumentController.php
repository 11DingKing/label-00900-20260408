<?php
declare(strict_types=1);

namespace app\api\controller;

use app\service\DocumentService;
use app\validate\DocumentValidate;
use think\exception\ValidateException;

class DocumentController extends BaseController
{
    protected $documentService;
    
    protected function initialize()
    {
        $this->documentService = new DocumentService();
    }
    
    /**
     * 文档列表(后台)
     */
    public function index()
    {
        $params = array_merge($this->getPageParams(), $this->request->get());
        $result = $this->documentService->getAdminList($params);
        return success($result);
    }
    
    /**
     * 文档详情
     */
    public function read($id)
    {
        $document = $this->documentService->getDetail((int)$id);
        if (!$document) {
            return error('文档不存在', 404);
        }
        return success($document);
    }
    
    /**
     * 创建文档
     */
    public function save()
    {
        $data = $this->request->post();
        
        try {
            validate(DocumentValidate::class)->scene('create')->check($data);
        } catch (ValidateException $e) {
            return error($e->getError(), 422);
        }
        
        try {
            $document = $this->documentService->create($data, $this->getAdminId());
            return success(['id' => $document->id], '创建成功');
        } catch (\Exception $e) {
            return error($e->getMessage());
        }
    }
    
    /**
     * 更新文档
     */
    public function update($id)
    {
        $data = $this->request->put();
        
        try {
            validate(DocumentValidate::class)->scene('update')->check($data);
        } catch (ValidateException $e) {
            return error($e->getError(), 422);
        }
        
        try {
            $this->documentService->update((int)$id, $data, $this->getAdminId());
            return success([], '更新成功');
        } catch (\Exception $e) {
            return error($e->getMessage());
        }
    }
    
    /**
     * 删除文档
     */
    public function delete($id)
    {
        try {
            $this->documentService->delete((int)$id, $this->getAdminId());
            return success([], '删除成功');
        } catch (\Exception $e) {
            return error($e->getMessage());
        }
    }
    
    /**
     * 前台文档树
     */
    public function frontTree()
    {
        $categoryId = (int)$this->request->get('category_id', 0);
        $result = $this->documentService->getFrontTree($categoryId);
        return success($result);
    }
    
    /**
     * 前台文档详情
     */
    public function frontDetail($id)
    {
        $document = $this->documentService->getFrontDetail((int)$id);
        if (!$document) {
            return error('文档不存在', 404);
        }
        return success($document);
    }
}
