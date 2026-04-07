<?php
declare(strict_types=1);

namespace app\api\controller;

use think\facade\Filesystem;

class UploadController extends BaseController
{
    /**
     * 上传图片
     */
    public function image()
    {
        $file = $this->request->file('file');
        
        if (!$file) {
            return error('请选择要上传的图片');
        }
        
        // 验证文件
        try {
            validate([
                'file' => [
                    'fileSize'    => 5 * 1024 * 1024,
                    'fileExt'     => 'jpg,jpeg,png,gif,webp',
                    'fileMime'    => 'image/jpeg,image/png,image/gif,image/webp',
                ]
            ])->check(['file' => $file]);
        } catch (\Exception $e) {
            return error($e->getMessage());
        }
        
        // 保存文件
        $saveName = Filesystem::disk('public')->putFile('images', $file);
        
        return success([
            'url'  => '/uploads/' . $saveName,
            'name' => $file->getOriginalName(),
        ], '上传成功');
    }
    
    /**
     * 上传文件
     */
    public function file()
    {
        $file = $this->request->file('file');
        
        if (!$file) {
            return error('请选择要上传的文件');
        }
        
        // 验证文件
        try {
            validate([
                'file' => [
                    'fileSize' => 20 * 1024 * 1024,
                    'fileExt'  => 'pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar',
                ]
            ])->check(['file' => $file]);
        } catch (\Exception $e) {
            return error($e->getMessage());
        }
        
        // 保存文件
        $saveName = Filesystem::disk('public')->putFile('files', $file);
        
        return success([
            'url'  => '/uploads/' . $saveName,
            'name' => $file->getOriginalName(),
        ], '上传成功');
    }
}
