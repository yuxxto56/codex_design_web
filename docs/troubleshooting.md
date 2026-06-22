# 常见问题排查记录

## 作品详情页空白或字段显示“未记录”

现象：作品列表有数据，但进入 `/photos/:id` 后，详情页图片、标题、地点、日期、器材等字段为空或显示“未记录”。

本次根因：ThinkPHP 路由声明顺序不当，`GET /api/photos/1` 被 `GET /api/photos` 列表路由匹配，后端返回了分页结构 `{ list, total, page, page_size }`，前端详情页却按单个作品对象渲染，导致字段读取失败。

已采用的修复：后端详情接口已调整为非 RESTful 参数风格 `GET /api/photo?id=`，避免再与 `GET /api/photos` 列表接口发生路径匹配歧义，并通过 `backend/tests/PhotoRouteOrderTest.php` 固化路由约束。

以后遇到类似问题时，按这个顺序排查：

1. 先直接请求接口，例如 `curl "http://127.0.0.1:8000/api/photo?id=1"`，确认响应结构是否符合页面预期。
2. 如果详情接口返回列表结构，优先检查后端路由匹配顺序。
3. 如果接口结构正确，再检查前端 `api.ts`、页面组件和 `types.ts` 的字段命名与类型是否一致。
4. 对 `INT(10)` Unix 时间戳字段，前端展示前需要格式化，不要直接当字符串展示。

## 接口返回 500

现象：前端没有发起有效数据渲染，或接口请求返回 500。

本次根因：`backend/.env` 缺失，ThinkPHP 回退到默认数据库配置 `127.0.0.1:3306/photo_portfolio`，导致数据库连接失败。

已采用的修复：从 `backend/.env.example` 复制生成 `backend/.env`，并确认数据库配置与实际 MySQL 地址一致。

以后遇到类似问题时，先检查：

1. `backend/runtime/log` 中的真实异常。
2. `backend/.env` 是否存在且被 `.gitignore` 忽略。
3. `curl http://127.0.0.1:8000/api/categories` 是否返回统一 JSON。
4. Vite 代理 `http://127.0.0.1:5173/api/...` 是否能转发到后端。
