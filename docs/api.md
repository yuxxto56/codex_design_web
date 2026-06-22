# API 说明

统一响应：

```json
{ "code": 0, "message": "ok", "data": {} }
```

约定：

- `code = 0` 表示成功，`data` 为真实业务数据。
- `code != 0` 表示业务错误，`message` 为错误说明，`data` 固定为空数组 `[]`。
- GET 接口参数统一通过 query 传递，例如 `?id=1&visitor_id=visitor-xxx`。
- POST 接口参数统一通过 body 传递，不使用 RESTful 路径参数。

## 公开接口

- `GET /api/categories`：分类列表。
- `GET /api/photos?category_id=&keyword=&page=&page_size=&visitor_id=`：作品列表，前端使用“加载更多”方式消费分页结果。
- `GET /api/photo?id=&visitor_id=`：作品详情。
- `GET /api/news?page=&page_size=&keyword=`：新闻资讯列表，前端使用“加载更多”方式消费分页结果。
- `GET /api/news/detail?id=`：新闻资讯详情。
- `POST /api/photo/like`：游客点赞或取消点赞，请求体 `{ "photo_id": 1, "visitor_id": "visitor-xxx" }`。
- `POST /api/photo/favorite`：游客收藏或取消收藏，请求体 `{ "photo_id": 1, "visitor_id": "visitor-xxx" }`。
- `POST /api/inquiries`：提交咨询，请求体 `{ "name": "", "contact": "", "message": "" }`。

公开接口参数：

| 接口 | 必填参数 | 可选参数 |
| --- | --- | --- |
| `GET /api/categories` | 无 | 无 |
| `GET /api/photos` | 无 | `category_id`, `keyword`, `page`, `page_size`, `visitor_id` |
| `GET /api/photo` | `id` | `visitor_id` |
| `GET /api/news` | 无 | `keyword`, `page`, `page_size` |
| `GET /api/news/detail` | `id` | 无 |
| `POST /api/photo/like` | `photo_id`, `visitor_id` | 无 |
| `POST /api/photo/favorite` | `photo_id`, `visitor_id` | 无 |
| `POST /api/inquiries` | `name`, `contact`, `message` | 无 |

## 简易管理接口

所有管理接口需要请求头：

```http
X-Admin-Token: change-me-please
```

- `POST /api/admin/upload`：上传图片，表单字段 `file`，返回 `{ "url": "/storage/uploads/..." }`。
- `POST /api/admin/category/create`：创建分类。
- `POST /api/admin/category/update`：更新分类，请求体包含 `id`。
- `POST /api/admin/category/delete`：删除分类，请求体包含 `id`。
- `POST /api/admin/photo/create`：创建作品。
- `POST /api/admin/photo/update`：更新作品，请求体包含 `id`。
- `POST /api/admin/photo/delete`：删除作品，请求体包含 `id`。
- `POST /api/admin/news/create`：创建新闻资讯。
- `POST /api/admin/news/update`：更新新闻资讯，请求体包含 `id`。
- `POST /api/admin/news/delete`：删除新闻资讯，请求体包含 `id`。

性能基线：

- `GET /api/categories`：稳定环境平均小于 `200ms`。
- `GET /api/photo?id=1`：稳定环境平均小于 `300ms`。
- `GET /api/photos?page=1&page_size=9`：稳定环境平均小于 `500ms`。
- `GET /api/news?page=1&page_size=9`：稳定环境平均小于 `500ms`。

可用以下命令测量：

```bash
curl.exe -s -o NUL -w "total=%{time_total}\n" "http://127.0.0.1:8000/api/news?page=1&page_size=9"
```

作品列表分页返回：

```json
{
  "code": 0,
  "message": "ok",
  "data": {
    "list": [],
    "total": 16,
    "page": 1,
    "page_size": 9
  }
}
```

新闻资讯列表分页返回：

```json
{
  "code": 0,
  "message": "ok",
  "data": {
    "list": [],
    "total": 12,
    "page": 1,
    "page_size": 9
  }
}
```

前端默认 `page_size=9`，首次加载第 1 页；点击“加载更多”时请求下一页并追加到当前列表。初始化脚本已内置 16 条示例作品和 12 条示例资讯；如果本地数据库已经建好，可单独执行 `database/seed_more_photos.sql` 和 `database/seed_news.sql` 补充示例数据。
