# 摄影作品集项目说明

这是一个前后端分离的中文摄影作品集 MVP 项目。前端使用 `Vue 3 + TypeScript + Vite`，后端使用 `PHP + ThinkPHP 6`，数据库使用 `MySQL`。

网站定位为高级极简摄影作品集，包含首页、作品列表、作品详情、新闻资讯、关于我们。作品列表支持分类筛选、关键词搜索、游客点赞和游客收藏；新闻资讯支持搜索与加载更多分页；关于我们页面包含合作咨询表单。

## 目录

- `frontend/`：Vue 3 + TypeScript + Vite 前台应用。
- `backend/`：ThinkPHP 6 API 服务。
- `database/schema.sql`：MySQL 建表脚本与示例数据。
- `database/seed_news.sql`：已有数据库补充新闻资讯表和示例数据的增量脚本。
- `docs/api.md`：接口说明。
- `docs/troubleshooting.md`：常见联调与页面渲染问题排查记录。
- `docs/performance.md`：接口性能基线与慢接口排查说明。
- `AGENTS.md`：agent 协作规则与长期项目约定。
- `.agents/reusable-backend-rules.md`：可复制到其它项目的后端接口与数据库规则。

## 当前状态

- 前端已实现首页、作品、作品详情、新闻资讯、新闻详情、关于我们与咨询表单。
- 后端已按 `controller / logic / model` 分层实现作品、分类、互动、咨询、新闻资讯接口。
- 业务失败通过 `BusinessException` 抛出，Controller 统一返回 `{ code, message, data }`。
- 接口采用非 RESTful 参数风格：GET 走 query，POST 走 body，Controller 逐项接收参数。

## 前端运行

```bash
cd frontend
npm install
npm run dev
```

前端默认请求 `/api`，Vite 开发服务器会代理到 `http://127.0.0.1:8000`。如需修改 API 地址，可设置 `VITE_API_BASE_URL`。

常用验证：

```bash
npm test
npm run build
```

## 后端运行

```bash
cd backend
composer install
copy .env.example .env
php think run -H 127.0.0.1 -p 8000
```

导入数据库：

```bash
mysql -u root -p < ../database/schema.sql
```

如果本地数据库已存在，只想补充新闻资讯表和示例数据：

```bash
mysql -u root -p < ../database/seed_news.sql
```

后端验证：

```bash
cd backend
vendor\bin\phpunit
```

## 主要接口

公开接口：

- `GET /api/categories`
- `GET /api/photos?category_id=&keyword=&page=&page_size=&visitor_id=`
- `GET /api/photo?id=&visitor_id=`
- `GET /api/news?page=&page_size=&keyword=`
- `GET /api/news/detail?id=`
- `POST /api/photo/like`
- `POST /api/photo/favorite`
- `POST /api/inquiries`

简易管理接口：

- `POST /api/admin/upload`
- `POST /api/admin/category/create`
- `POST /api/admin/category/update`
- `POST /api/admin/category/delete`
- `POST /api/admin/photo/create`
- `POST /api/admin/photo/update`
- `POST /api/admin/photo/delete`
- `POST /api/admin/news/create`
- `POST /api/admin/news/update`
- `POST /api/admin/news/delete`

管理接口通过请求头 `X-Admin-Token` 鉴权，令牌来自 `.env` 的 `ADMIN_TOKEN`。完整接口说明见 `docs/api.md`。

## 排查记录

常见接口、路由、页面渲染问题记录在 `docs/troubleshooting.md`。遇到页面空白、详情字段显示“未记录”、接口 500 等问题时，先按该文档的排查顺序确认接口响应结构、路由匹配和环境配置。

## 项目规则入口

长期协作与实现规则维护在 `AGENTS.md`。涉及后端接口、Controller/Logic/Model 分层、参数校验、错误码、响应结构、上传安全、接口性能或数据库表结构变更时，先阅读 `AGENTS.md` 的对应规则，再同步检查相关 model、logic、API 文档、数据库脚本和测试。

数据库建表与示例数据维护在 `database/schema.sql`。

## 说明

第一版不包含用户注册登录、可视化管理后台、支付、预约档期、评论、邮件通知和对象存储。图片暂按 ThinkPHP 后端上传目录返回 URL，后续可平滑升级到管理后台或对象存储。
