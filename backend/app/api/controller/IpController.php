<?php
declare(strict_types=1);

namespace app\api\controller;

use app\service\IpService;

class IpController extends BaseController
{
    protected $ipService;
    
    protected function initialize()
    {
        $this->ipService = new IpService();
    }
    
    /**
     * 黑名单列表
     */
    public function index()
    {
        $params = array_merge($this->getPageParams(), $this->request->get());
        $result = $this->ipService->getBlacklist($params);
        return success($result);
    }
    
    /**
     * 添加黑名单
     */
    public function save()
    {
        $data = $this->request->post();
        
        if (empty($data['ip'])) {
            return error('IP地址不能为空', 422);
        }
        
        if (!filter_var($data['ip'], FILTER_VALIDATE_IP)) {
            return error('IP地址格式不正确', 422);
        }
        
        try {
            $blacklist = $this->ipService->addBlacklist($data, $this->getAdminId());
            return success(['id' => $blacklist->id], '添加成功');
        } catch (\Exception $e) {
            return error($e->getMessage());
        }
    }
    
    /**
     * 移除黑名单
     */
    public function delete($id)
    {
        try {
            $this->ipService->removeBlacklist((int)$id, $this->getAdminId());
            return success([], '移除成功');
        } catch (\Exception $e) {
            return error($e->getMessage());
        }
    }
}
