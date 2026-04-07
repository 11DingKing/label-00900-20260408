# 官网系统 - Enterprise Website System

基于 ThinkPHP 6 + Vue 3 + Element Plus 构建的企业级官网系统，采用顶级视觉设计，支持文章管理、开发文档管理、SEO设置、可视化页面设计器、IP封禁等功能。

## How to Run

### 开发环境（推荐）

```bash
# 克隆项目
git clone <repository-url>
cd 900

# 启动开发环境
docker-compose -f docker-compose.dev.yml up --build -d

# 查看日志
docker-compose -f docker-compose.dev.yml logs -f

# 停止服务
docker-compose -f docker-compose.dev.yml down
```

### 生产环境

```bash
# 启动生产环境
docker-compose up --build -d

# 查看日志
docker-compose logs -f

# 停止服务
docker-compose down
```

### 手动部署

1. **数据库初始化**
```bash
mysql -u root -p < backend/database/schema.sql
```

2. **后端启动**
```bash
cd backend
cp .env.example .env
# 修改 .env 中的数据库配置
composer install
php think run
```

3. **前端启动**
```bash
# 管理后台
cd frontend-admin
npm install
npm run dev

# 用户端
cd frontend-user
npm install
npm run dev
```

### 运行测试

```bash
cd backend
composer test
```

## Services

### 开发环境端口

| 服务 | 端口 | 说明 |
|------|------|------|
| MySQL | 13306 | 数据库服务 |
| Backend | 18080 | 后端API服务 |
| Admin | 18081 | 管理后台 |
| User | 18082 | 用户端官网 |

### 生产环境端口

| 服务 | 端口 | 说明 |
|------|------|------|
| MySQL | 3307 | 数据库服务 |
| Backend | 8180 | 后端API服务 |
| Admin | 8181 | 管理后台 |
| User | 8182 | 用户端官网 |

## 测试账号

| 角色 | 用户名 | 密码 |
|------|--------|------|
| 超级管理员 | admin | admin123 |

## 访问地址

### 开发环境
- 🖥️ 管理后台: http://localhost:18081
- 🌐 用户端官网: http://localhost:18082
- 🔌 后端API: http://localhost:18080

### 生产环境
- 🖥️ 管理后台: http://localhost:8181
- 🌐 用户端官网: http://localhost:8182
- 🔌 后端API: http://localhost:8180

## 题目内容

用thinkphp6写一个官网，官网里面有文章，有开发文档，后台能上传文章，能上传开发文档，能设置页面的关键词，后台的ui使用elemplus，数据库用mysql，php的版本用7.3，要求有请求限制，要求有ip封禁，凡事获取不到请求客户的ip的直接不做回复，要求后台能设计前端的界面，通过拖拉的方式配置前端页面的颜色，大小和请求api等。

## 功能特性

### 内容管理
- ✅ 文章管理（分类、发布、编辑、删除、富文本编辑、封面图）
- ✅ 开发文档管理（树形结构、分类管理、层级关系）
  - 支持在线富文本编辑
  - 支持上传文档文件（PDF/Word/Markdown/TXT）
  - 用户端支持附件下载
- ✅ SEO设置（页面标题、关键词、描述、删除）
- ✅ 分类管理（支持启用/禁用状态，后台显示全部分类）

### 页面设计
- ✅ 可视化页面设计器（拖拽配置）
- ✅ 组件库（Banner、文本、图片、按钮、API数据、分割线）
- ✅ 页面级配置：
  - 页面宽度（1200px/1400px/960px/100%流式）
  - 页面背景色、内容背景色
  - 页面内边距、组件间距
  - 内容对齐方式（左对齐/居中）
- ✅ 组件级样式配置（颜色、大小、间距、圆角）
- ✅ API配置增强版：
  - 预设接口选择（文章列表、文档列表、自定义）
  - 请求方式配置（GET/POST）
  - 布局方式（列表视图、卡片网格、简洁列表）
  - 显示元素开关（图片、描述、时间、分类）
  - 字段映射配置
  - 详情链接与打开方式
  - 加载更多与空数据提示
- ✅ 用户端动态页面渲染（首页、自定义页面）
- ✅ 动态页面路由（/page/:pageKey 或 /:pageKey）

### 用户端功能
- ✅ 首页（支持静态布局或动态配置）
- ✅ 文章列表与详情（支持封面图展示）
- ✅ 文档列表与内容展示（侧边栏直接显示内容）
- ✅ 动态页面（关于、联系、隐私政策等）
- ✅ 外链自动处理（自动补全 https://，新标签页打开，显示外链图标）
- ✅ 网站底部 Footer（快速链接、关于我们）

### 用户认证
- ✅ 登录/登出
- ✅ 记住我功能（自动填充登录信息）
- ✅ 忘记密码提示（联系管理员重置）
- ✅ JWT Token 认证
- ✅ 登录过期提示（防重复弹窗）

### 安全防护
- ✅ IP黑名单管理
- ✅ 请求限流（60次/分钟）
- ✅ IP校验（无法获取IP直接断开连接，不做任何回复）
- ✅ JWT认证

### 系统功能
- ✅ 全局异常处理
- ✅ 操作日志记录
- ✅ 请求日志记录
- ✅ 单元测试
- ✅ 刷新按钮 Toast 提示
- ✅ 富文本编辑器中文化

## 技术栈

- **后端**: ThinkPHP 6 + PHP 7.3 + MySQL 8.0
- **前端**: Vue 3 + Vite + Element Plus + Pinia + SCSS + VueDraggable
- **富文本**: Quill Editor（中文界面）
- **测试**: PHPUnit 9.5
- **部署**: Docker + Docker Compose + Apache/Nginx

## 项目结构

```
900/
├── backend/                    # ThinkPHP 6 后端
│   ├── app/
│   │   ├── api/               # API应用
│   │   │   ├── controller/    # 控制器
│   │   │   └── route/         # 路由配置
│   │   ├── middleware/        # 中间件（IP校验、限流、日志）
│   │   ├── model/             # 数据模型
│   │   ├── service/           # 业务服务层
│   │   └── validate/          # 验证器
│   ├── config/                # 配置文件
│   ├── database/              # 数据库文件
│   ├── tests/                 # 单元测试
│   ├── Dockerfile             # 生产环境镜像
│   ├── Dockerfile.dev         # 开发环境镜像
│   └── .dockerignore          # Docker构建忽略文件
├── frontend-admin/            # Vue 3 管理后台
│   ├── src/
│   │   ├── api/              # API接口
│   │   ├── layouts/          # 布局组件
│   │   ├── router/           # 路由配置
│   │   ├── stores/           # Pinia状态管理
│   │   ├── styles/           # 全局样式（含Quill中文化）
│   │   └── views/            # 页面组件
│   │       ├── article/      # 文章管理
│   │       ├── document/     # 文档管理
│   │       ├── page/         # 页面设计器
│   │       ├── seo/          # SEO设置
│   │       └── system/       # 系统设置
│   └── Dockerfile
├── frontend-user/             # Vue 3 用户端
│   ├── src/
│   │   ├── api/              # API接口
│   │   ├── components/       # 公共组件
│   │   │   └── DynamicPageRenderer.vue  # 动态页面渲染器
│   │   ├── router/           # 路由配置
│   │   ├── styles/           # 全局样式
│   │   └── views/            # 页面组件
│   │       ├── Home.vue           # 首页
│   │       ├── ArticleList.vue    # 文章列表
│   │       ├── ArticleDetail.vue  # 文章详情
│   │       ├── DocumentList.vue   # 文档列表
│   │       └── DynamicPage.vue    # 动态页面
│   └── Dockerfile
├── docs/                      # 项目文档
├── docker-compose.yml         # 生产环境Docker编排
├── docker-compose.dev.yml     # 开发环境Docker编排
├── .gitignore
├── .dockerignore              # Docker构建忽略配置
└── README.md
```

## 设计亮点

### 视觉设计
- 现代化渐变配色方案
- 精心设计的阴影和圆角系统
- 流畅的动画过渡效果
- 响应式布局适配

### 用户体验
- 直观的拖拽式页面设计器
- 实时预览功能
- 友好的操作反馈（Toast 提示）
- 清晰的信息层级
- 记住登录信息功能
- 防重复提示机制
- 富文本编辑器完全中文化

### 前后端联动
- 后台设计的页面配置可在用户端实时渲染
- 动态组件渲染器支持所有设计器组件
- API 数据组件支持多种布局和字段映射
- 动态页面路由支持（/page/:pageKey）

### 外链处理
- 自动识别外部链接
- 自动补全 https:// 协议
- 外链在新标签页打开
- 显示外链标识图标（↗）

### 安全性
- IP 无法识别时直接断开连接（不做任何响应）
- 请求限流防止恶意攻击
- JWT Token 认证机制

### 代码质量
- 完整的分层架构（Controller → Service → Model）
- 统一的错误处理
- 详细的日志记录
- 完善的单元测试

## 常用命令

```bash
# 开发环境
docker-compose -f docker-compose.dev.yml up -d      # 启动
docker-compose -f docker-compose.dev.yml down       # 停止
docker-compose -f docker-compose.dev.yml logs -f    # 查看日志
docker-compose -f docker-compose.dev.yml restart    # 重启

# 生产环境
docker-compose up -d
docker-compose down
docker-compose logs -f

# 重建（代码有更新时）
docker-compose up --build -d

# 完全重置（包括数据库）
docker-compose down -v
docker-compose up --build -d
```

## Docker 构建说明

- **PHP 版本**: 使用 PHP 7.3-apache 镜像，完全符合题目要求
- **依赖安装**: Composer 依赖在容器内自动安装，无需本地安装 PHP
- **构建优化**: 使用 .dockerignore 排除 vendor 等目录，确保干净构建
- **多阶段构建**: 前端使用 Node.js 构建后仅保留静态文件

## License

MIT License
