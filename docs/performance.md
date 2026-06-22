# 接口性能基线

## 目标

公开接口在本地或稳定数据库环境下应满足：

- `GET /api/categories` 平均响应小于 `200ms`。
- `GET /api/photo?id=1` 平均响应小于 `300ms`。
- `GET /api/photos?page=1&page_size=9` 平均响应小于 `500ms`。

## 测量命令

```bash
curl.exe -s -o NUL -w "categories total=%{time_total}\n" "http://127.0.0.1:8000/api/categories"
curl.exe -s -o NUL -w "photo total=%{time_total}\n" "http://127.0.0.1:8000/api/photo?id=1"
curl.exe -s -o NUL -w "photos total=%{time_total}\n" "http://127.0.0.1:8000/api/photos?page=1&page_size=9"
```

## 排查顺序

1. 查看 `backend/runtime/log`，确认是否存在数据库连接慢、SQL 慢或异常。
2. 单独测数据库连接耗时，排除远程 MySQL 网络抖动。
3. 检查列表接口是否出现循环查库或不必要字段读取。
4. 检查数据库配置中的 `DATABASE_TIMEOUT` 和 `DATABASE_PERSISTENT`。

## 约束

- 作品列表接口不得出现 N+1 查询。
- 游客互动状态必须批量查询。
- 点赞和收藏事务只包裹必要读写。
- 不在 MVP 阶段引入 Redis 缓存；数据量增长后再评估缓存、对象存储和 CDN。
