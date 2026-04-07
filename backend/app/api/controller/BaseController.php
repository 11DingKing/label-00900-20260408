<?php
declare(strict_types=1);

namespace app\api\controller;

use think\App;

abstract class BaseController
{
    protected $app;
    protected $request;
    
    public function __construct(App $app)
    {
        $this->app = $app;
        $this->request = $this->app->request;
        $this->initialize();
    }
    
    protected function initialize()
    {
    }
    
    /**
     * 获取当前管理员ID
     */
    protected function getAdminId(): int
    {
        return (int)($this->request->adminId ?? 0);
    }
    
    /**
     * 获取分页参数
     */
    protected function getPageParams(): array
    {
        return [
            'page'      => (int)$this->request->get('page', 1),
            'page_size' => min((int)$this->request->get('page_size', 10), 100),
        ];
    }
}
