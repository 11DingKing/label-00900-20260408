-- 官网系统数据库结构
-- 设置字符集
SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;
SET character_set_connection=utf8mb4;

-- 创建数据库
CREATE DATABASE IF NOT EXISTS `website` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `website`;

-- 确保会话使用 utf8mb4
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

-- 管理员表
CREATE TABLE `ws_admin_user` (
    `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `username` varchar(50) NOT NULL COMMENT '用户名',
    `password` varchar(255) NOT NULL COMMENT '密码',
    `nickname` varchar(50) DEFAULT '' COMMENT '昵称',
    `status` tinyint(1) DEFAULT 1 COMMENT '状态:0禁用,1启用',
    `created_at` datetime DEFAULT NULL COMMENT '创建时间',
    `updated_at` datetime DEFAULT NULL COMMENT '更新时间',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='管理员表';

-- 文章分类表
CREATE TABLE `ws_article_category` (
    `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` varchar(50) NOT NULL COMMENT '分类名称',
    `parent_id` int(11) DEFAULT 0 COMMENT '父级ID',
    `sort` int(11) DEFAULT 0 COMMENT '排序',
    `status` tinyint(1) DEFAULT 1 COMMENT '状态:0禁用,1启用',
    `created_at` datetime DEFAULT NULL COMMENT '创建时间',
    PRIMARY KEY (`id`),
    KEY `idx_parent_id` (`parent_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='文章分类表';

-- 文章表
CREATE TABLE `ws_article` (
    `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `title` varchar(200) NOT NULL COMMENT '标题',
    `content` longtext COMMENT '内容',
    `cover` varchar(500) DEFAULT '' COMMENT '封面图',
    `category_id` int(11) DEFAULT 0 COMMENT '分类ID',
    `keywords` varchar(200) DEFAULT '' COMMENT '关键词',
    `description` varchar(500) DEFAULT '' COMMENT '描述',
    `sort` int(11) DEFAULT 0 COMMENT '排序',
    `status` tinyint(1) DEFAULT 1 COMMENT '状态:0禁用,1启用',
    `view_count` int(11) DEFAULT 0 COMMENT '浏览量',
    `created_at` datetime DEFAULT NULL COMMENT '创建时间',
    `updated_at` datetime DEFAULT NULL COMMENT '更新时间',
    PRIMARY KEY (`id`),
    KEY `idx_category_id` (`category_id`),
    KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='文章表';

-- 文档分类表
CREATE TABLE `ws_document_category` (
    `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` varchar(50) NOT NULL COMMENT '分类名称',
    `sort` int(11) DEFAULT 0 COMMENT '排序',
    `status` tinyint(1) DEFAULT 1 COMMENT '状态:0禁用,1启用',
    `created_at` datetime DEFAULT NULL COMMENT '创建时间',
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='文档分类表';

-- 文档表
CREATE TABLE `ws_document` (
    `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `title` varchar(200) NOT NULL COMMENT '标题',
    `content` longtext COMMENT '内容',
    `attachment` varchar(500) DEFAULT '' COMMENT '附件文件路径',
    `attachment_name` varchar(200) DEFAULT '' COMMENT '附件原始文件名',
    `category_id` int(11) DEFAULT 0 COMMENT '分类ID',
    `parent_id` int(11) DEFAULT 0 COMMENT '父级ID',
    `sort` int(11) DEFAULT 0 COMMENT '排序',
    `status` tinyint(1) DEFAULT 1 COMMENT '状态:0禁用,1启用',
    `created_at` datetime DEFAULT NULL COMMENT '创建时间',
    `updated_at` datetime DEFAULT NULL COMMENT '更新时间',
    PRIMARY KEY (`id`),
    KEY `idx_category_id` (`category_id`),
    KEY `idx_parent_id` (`parent_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='文档表';

-- SEO设置表
CREATE TABLE `ws_seo_setting` (
    `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `page_key` varchar(50) NOT NULL COMMENT '页面标识',
    `title` varchar(200) DEFAULT '' COMMENT '页面标题',
    `keywords` varchar(200) DEFAULT '' COMMENT '关键词',
    `description` varchar(500) DEFAULT '' COMMENT '描述',
    `updated_at` datetime DEFAULT NULL COMMENT '更新时间',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_page_key` (`page_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='SEO设置表';

-- 页面配置表
CREATE TABLE `ws_page_config` (
    `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `page_key` varchar(50) NOT NULL COMMENT '页面标识',
    `page_name` varchar(100) NOT NULL COMMENT '页面名称',
    `config` json DEFAULT NULL COMMENT '配置JSON',
    `status` tinyint(1) DEFAULT 1 COMMENT '状态:0禁用,1启用',
    `created_at` datetime DEFAULT NULL COMMENT '创建时间',
    `updated_at` datetime DEFAULT NULL COMMENT '更新时间',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_page_key` (`page_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='页面配置表';

-- IP黑名单表
CREATE TABLE `ws_ip_blacklist` (
    `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `ip` varchar(45) NOT NULL COMMENT 'IP地址',
    `reason` varchar(200) DEFAULT '' COMMENT '封禁原因',
    `expire_at` datetime DEFAULT NULL COMMENT '过期时间',
    `created_at` datetime DEFAULT NULL COMMENT '创建时间',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_ip` (`ip`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='IP黑名单表';

-- 请求日志表
CREATE TABLE `ws_request_log` (
    `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `ip` varchar(45) NOT NULL COMMENT 'IP地址',
    `uri` varchar(500) DEFAULT '' COMMENT '请求URI',
    `method` varchar(10) DEFAULT '' COMMENT '请求方法',
    `response_code` int(11) DEFAULT 0 COMMENT '响应码',
    `created_at` datetime DEFAULT NULL COMMENT '创建时间',
    PRIMARY KEY (`id`),
    KEY `idx_ip` (`ip`),
    KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='请求日志表';

-- 初始化管理员账号 (密码: admin123)
INSERT INTO `ws_admin_user` (`username`, `password`, `nickname`, `status`, `created_at`, `updated_at`) 
VALUES ('admin', '$2y$10$/A9dIt3uSQC/QAm7/A5lA.7txCco0WLZFOHR595a4FEnvCpQS.KUe', '超级管理员', 1, NOW(), NOW());

-- 初始化文章分类
INSERT INTO `ws_article_category` (`id`, `name`, `sort`, `status`, `created_at`) VALUES 
(1, '公司新闻', 100, 1, NOW()),
(2, '行业动态', 90, 1, NOW()),
(3, '技术分享', 80, 1, NOW()),
(4, '产品更新', 70, 1, NOW());

-- 初始化示例文章
INSERT INTO `ws_article` (`title`, `content`, `category_id`, `keywords`, `description`, `sort`, `status`, `view_count`, `created_at`, `updated_at`) VALUES 
('Vue 3 Composition API 完全指南', '<h2>什么是 Composition API</h2><p>Composition API 是 Vue 3 中引入的一组基于函数的 API，它允许我们使用导入的函数而不是声明选项来编写 Vue 组件。</p><h3>核心概念</h3><ul><li><strong>ref</strong> - 创建响应式的基本类型数据</li><li><strong>reactive</strong> - 创建响应式的对象</li><li><strong>computed</strong> - 计算属性</li><li><strong>watch</strong> - 侦听器</li></ul><h3>示例代码</h3><pre><code>import { ref, computed } from \"vue\"\n\nconst count = ref(0)\nconst doubled = computed(() => count.value * 2)\n\nfunction increment() {\n  count.value++\n}</code></pre><p>Composition API 让代码组织更加灵活，特别适合大型项目和逻辑复用场景。</p>', 3, 'Vue3,Composition API,前端开发', 'Vue 3 Composition API 是一种全新的组件编写方式，本文将详细介绍其核心概念和使用方法。', 100, 1, 1280, NOW(), NOW()),

('ThinkPHP 6 框架最佳实践', '<h2>ThinkPHP 6 简介</h2><p>ThinkPHP 6 是一个轻量级、高性能的 PHP 开发框架，采用了全新的架构设计，支持 PHP 7.1+ 版本。</p><h3>核心特性</h3><ul><li>采用容器和依赖注入</li><li>支持多应用模式</li><li>强大的 ORM 支持</li><li>灵活的路由系统</li><li>完善的中间件机制</li></ul><h3>目录结构</h3><pre><code>app/\n├── controller/    # 控制器\n├── model/         # 模型\n├── service/       # 服务层\n├── middleware/    # 中间件\n└── validate/      # 验证器</code></pre><p>遵循 MVC 架构模式，让代码更加清晰和易于维护。</p>', 3, 'ThinkPHP,PHP,后端开发', 'ThinkPHP 6 框架的最佳实践指南，包含项目结构、开发规范和性能优化建议。', 90, 1, 856, NOW(), NOW()),

('2024年前端技术趋势展望', '<h2>前端技术发展趋势</h2><p>随着 Web 技术的不断发展，前端领域也在持续演进。以下是我们对 2024 年前端技术趋势的展望。</p><h3>1. AI 驱动的开发工具</h3><p>AI 编程助手将成为开发者的标配工具，大幅提升开发效率。</p><h3>2. 边缘计算与 SSR</h3><p>服务端渲染和边缘计算的结合将带来更好的用户体验。</p><h3>3. WebAssembly 的普及</h3><p>WASM 将在更多场景中得到应用，特别是高性能计算领域。</p><h3>4. 微前端架构</h3><p>大型应用将更多采用微前端架构，实现团队独立开发和部署。</p>', 2, '前端,技术趋势,2024', '展望2024年前端技术发展趋势，包括AI工具、边缘计算、WebAssembly等热门话题。', 80, 1, 2340, NOW(), NOW()),

('公司完成新一轮融资', '<h2>重要里程碑</h2><p>我们很高兴地宣布，公司已成功完成 B 轮融资，融资金额达到 5000 万美元。</p><h3>融资用途</h3><ul><li>扩大研发团队规模</li><li>加速产品迭代</li><li>拓展海外市场</li><li>完善基础设施建设</li></ul><h3>未来规划</h3><p>我们将继续专注于为开发者提供最优质的工具和服务，推动技术创新，助力数字化转型。</p><p>感谢所有用户和投资者的信任与支持！</p>', 1, '融资,公司新闻,发展', '公司成功完成B轮融资，将继续加大研发投入，为用户提供更好的产品和服务。', 100, 1, 3560, NOW(), NOW()),

('Docker 容器化部署实战', '<h2>为什么选择 Docker</h2><p>Docker 提供了一种轻量级的虚拟化方案，让应用部署变得简单、一致和可重复。</p><h3>核心概念</h3><ul><li><strong>镜像 (Image)</strong> - 应用的打包格式</li><li><strong>容器 (Container)</strong> - 镜像的运行实例</li><li><strong>Dockerfile</strong> - 构建镜像的脚本</li><li><strong>Docker Compose</strong> - 多容器编排工具</li></ul><h3>示例 Dockerfile</h3><pre><code>FROM node:18-alpine\nWORKDIR /app\nCOPY package*.json ./\nRUN npm install\nCOPY . .\nEXPOSE 3000\nCMD [\"npm\", \"start\"]</code></pre><p>使用 Docker 可以确保开发、测试和生产环境的一致性。</p>', 3, 'Docker,容器化,DevOps', 'Docker容器化部署实战教程，从基础概念到实际应用，帮助你快速掌握容器技术。', 70, 1, 1890, NOW(), NOW()),

('MySQL 8.0 新特性解析', '<h2>MySQL 8.0 重要更新</h2><p>MySQL 8.0 带来了许多令人兴奋的新特性，大幅提升了数据库的性能和功能。</p><h3>主要新特性</h3><ul><li><strong>窗口函数</strong> - 支持 ROW_NUMBER、RANK 等</li><li><strong>CTE</strong> - 公共表表达式支持</li><li><strong>JSON 增强</strong> - 更强大的 JSON 处理能力</li><li><strong>原子 DDL</strong> - DDL 操作的原子性保证</li></ul><h3>性能提升</h3><p>MySQL 8.0 在读写性能上都有显著提升，特别是在高并发场景下表现更加出色。</p>', 3, 'MySQL,数据库,性能优化', 'MySQL 8.0新特性全面解析，包括窗口函数、CTE、JSON增强等重要更新。', 60, 1, 1456, NOW(), NOW());

-- 初始化文档分类
INSERT INTO `ws_document_category` (`id`, `name`, `sort`, `status`, `created_at`) VALUES 
(1, '快速开始', 100, 1, NOW()),
(2, 'API文档', 90, 1, NOW()),
(3, '常见问题', 80, 1, NOW()),
(4, '部署指南', 70, 1, NOW()),
(5, '最佳实践', 60, 1, NOW()),
(6, '更新日志', 50, 1, NOW());

-- 初始化示例文档
INSERT INTO `ws_document` (`title`, `content`, `category_id`, `parent_id`, `sort`, `status`, `created_at`, `updated_at`) VALUES 
('简介', '<h2>欢迎使用官网系统</h2><p>这是一个基于 ThinkPHP 6 + Vue 3 构建的现代化官网内容管理系统。</p><h3>主要功能</h3><ul><li>📝 文章管理 - 支持富文本编辑和分类管理</li><li>📚 文档管理 - 树形结构的技术文档</li><li>🎨 页面设计 - 可视化拖拽页面配置</li><li>🔍 SEO优化 - 完善的SEO设置功能</li><li>🛡️ 安全防护 - IP封禁和请求限流</li></ul><h3>技术栈</h3><p><strong>后端：</strong>PHP 7.4 + ThinkPHP 6 + MySQL 8.0</p><p><strong>前端：</strong>Vue 3 + Element Plus + Vite</p>', 1, 0, 100, 1, NOW(), NOW()),

('环境要求', '<h2>系统环境要求</h2><h3>服务器要求</h3><ul><li>PHP >= 7.4</li><li>MySQL >= 5.7</li><li>Nginx / Apache</li><li>Composer</li></ul><h3>PHP 扩展</h3><ul><li>PDO PHP Extension</li><li>OpenSSL PHP Extension</li><li>Mbstring PHP Extension</li><li>JSON PHP Extension</li></ul><h3>推荐配置</h3><table><tr><th>配置项</th><th>推荐值</th></tr><tr><td>CPU</td><td>2核+</td></tr><tr><td>内存</td><td>4GB+</td></tr><tr><td>硬盘</td><td>50GB+</td></tr></table>', 1, 0, 90, 1, NOW(), NOW()),

('安装步骤', '<h2>安装指南</h2><h3>1. 克隆项目</h3><pre><code>git clone https://github.com/your-repo/website.git\ncd website</code></pre><h3>2. 安装后端依赖</h3><pre><code>cd backend\ncomposer install\ncp .env.example .env</code></pre><h3>3. 配置数据库</h3><p>编辑 <code>.env</code> 文件，配置数据库连接信息：</p><pre><code>DATABASE_HOSTNAME=localhost\nDATABASE_DATABASE=website\nDATABASE_USERNAME=root\nDATABASE_PASSWORD=your_password</code></pre><h3>4. 导入数据库</h3><pre><code>mysql -u root -p website < database/schema.sql</code></pre><h3>5. 启动服务</h3><pre><code>php think run</code></pre>', 1, 0, 80, 1, NOW(), NOW()),

('认证接口', '<h2>用户认证 API</h2><h3>登录接口</h3><p><code>POST /api/auth/login</code></p><h4>请求参数</h4><table><tr><th>参数</th><th>类型</th><th>必填</th><th>说明</th></tr><tr><td>username</td><td>string</td><td>是</td><td>用户名</td></tr><tr><td>password</td><td>string</td><td>是</td><td>密码</td></tr></table><h4>响应示例</h4><pre><code>{\n  \"code\": 0,\n  \"msg\": \"登录成功\",\n  \"data\": {\n    \"token\": \"eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...\",\n    \"admin_id\": 1,\n    \"username\": \"admin\"\n  }\n}</code></pre><h3>获取用户信息</h3><p><code>GET /api/auth/info</code></p><p>需要在请求头中携带 Token：</p><pre><code>Authorization: Bearer {token}</code></pre>', 2, 0, 100, 1, NOW(), NOW()),

('文章接口', '<h2>文章管理 API</h2><h3>获取文章列表</h3><p><code>GET /api/article/list</code></p><h4>请求参数</h4><table><tr><th>参数</th><th>类型</th><th>必填</th><th>说明</th></tr><tr><td>page</td><td>int</td><td>否</td><td>页码，默认1</td></tr><tr><td>page_size</td><td>int</td><td>否</td><td>每页数量，默认10</td></tr><tr><td>category_id</td><td>int</td><td>否</td><td>分类ID</td></tr><tr><td>keyword</td><td>string</td><td>否</td><td>搜索关键词</td></tr></table><h4>响应示例</h4><pre><code>{\n  \"code\": 0,\n  \"msg\": \"success\",\n  \"data\": {\n    \"list\": [...],\n    \"total\": 100,\n    \"page\": 1,\n    \"page_size\": 10\n  }\n}</code></pre><h3>获取文章详情</h3><p><code>GET /api/article/detail</code></p><p>参数：<code>id</code> - 文章ID</p>', 2, 0, 90, 1, NOW(), NOW()),

('文档接口', '<h2>文档管理 API</h2><h3>获取文档分类</h3><p><code>GET /api/document/categories</code></p><h4>响应示例</h4><pre><code>{\n  \"code\": 0,\n  \"msg\": \"success\",\n  \"data\": [\n    {\"id\": 1, \"name\": \"快速开始\"},\n    {\"id\": 2, \"name\": \"API文档\"}\n  ]\n}</code></pre><h3>获取文档列表</h3><p><code>GET /api/document/list</code></p><h4>请求参数</h4><table><tr><th>参数</th><th>类型</th><th>说明</th></tr><tr><td>category_id</td><td>int</td><td>分类ID</td></tr></table><h3>获取文档详情</h3><p><code>GET /api/document/detail</code></p><p>参数：<code>id</code> - 文档ID</p>', 2, 0, 80, 1, NOW(), NOW()),

('如何重置密码？', '<h2>重置管理员密码</h2><p>如果您忘记了管理员密码，可以通过以下方式重置：</p><h3>方法一：数据库直接修改</h3><p>连接数据库，执行以下 SQL：</p><pre><code>UPDATE ws_admin_user \nSET password = \"$2y$10$/A9dIt3uSQC/QAm7/A5lA.7txCco0WLZFOHR595a4FEnvCpQS.KUe\" \nWHERE username = \"admin\";</code></pre><p>这会将密码重置为 <code>admin123</code></p><h3>方法二：使用命令行工具</h3><pre><code>php think admin:reset admin</code></pre><p>按提示输入新密码即可。</p>', 3, 0, 100, 1, NOW(), NOW()),

('部署到生产环境', '<h2>生产环境部署指南</h2><h3>使用 Docker 部署</h3><p>推荐使用 Docker Compose 进行部署：</p><pre><code>docker-compose up -d</code></pre><h3>Nginx 配置</h3><pre><code>server {\n    listen 80;\n    server_name your-domain.com;\n    root /var/www/html/public;\n    index index.php;\n\n    location / {\n        try_files $uri $uri/ /index.php?$query_string;\n    }\n\n    location ~ \\.php$ {\n        fastcgi_pass php:9000;\n        fastcgi_index index.php;\n        include fastcgi_params;\n    }\n}</code></pre><h3>性能优化建议</h3><ul><li>启用 OPcache</li><li>配置 Redis 缓存</li><li>使用 CDN 加速静态资源</li><li>开启 Gzip 压缩</li></ul>', 4, 0, 100, 1, NOW(), NOW()),

('常见错误处理', '<h2>常见错误及解决方案</h2><h3>500 Internal Server Error</h3><p><strong>可能原因：</strong></p><ul><li>PHP 版本不兼容</li><li>缺少必要的 PHP 扩展</li><li>文件权限问题</li></ul><p><strong>解决方案：</strong></p><pre><code>chmod -R 755 runtime/\nchmod -R 755 public/uploads/</code></pre><h3>数据库连接失败</h3><p>检查 <code>.env</code> 文件中的数据库配置是否正确。</p><h3>Token 验证失败</h3><p>确保请求头中正确携带了 Authorization 信息。</p>', 3, 0, 90, 1, NOW(), NOW());

-- 初始化SEO配置
INSERT INTO `ws_seo_setting` (`page_key`, `title`, `keywords`, `description`, `updated_at`) VALUES 
('home', '首页 - 官方网站', '官网,企业,技术,开发者平台', '欢迎访问我们的官方网站，提供专业的技术文档和资讯服务', NOW()),
('article', '文章中心 - 官方网站', '文章,新闻,技术分享,行业动态', '最新技术文章和行业资讯，助力开发者成长', NOW()),
('document', '开发文档 - 官方网站', '文档,API,开发指南,技术手册', '完整的开发文档和API说明，快速上手我们的产品', NOW());

-- 初始化页面配置示例
INSERT INTO `ws_page_config` (`page_key`, `page_name`, `config`, `status`, `created_at`, `updated_at`) VALUES 
('home', '首页', '{\"banner\":{\"title\":\"构建卓越的数字化体验\",\"subtitle\":\"专业的技术文档与资讯平台\"},\"features\":[{\"icon\":\"edit\",\"title\":\"内容管理\",\"desc\":\"强大的文章和文档管理系统\"},{\"icon\":\"palette\",\"title\":\"可视化设计\",\"desc\":\"拖拽式页面设计器\"}]}', 1, NOW(), NOW());
