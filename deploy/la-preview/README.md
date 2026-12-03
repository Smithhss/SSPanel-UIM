# SSPanel-UIM LA 预览部署

独立预览栈，不影响现有 Dujiao-Next 或全局 Nginx 站点。

```text
sspanel-preview-web    nginx + php-fpm + SSPanel
sspanel-preview-db     mariadb:10.11
sspanel-preview-redis  redis:7
```

## 端口与网络

- 宿主仅监听 `127.0.0.1:18084`，用于本机检查。
- 公网入口为 `https://sspanel.aicos.ink`，由 LA 全局 Nginx 反代。
- MariaDB、Redis 只在 `sspanel-preview-internal` 网络内可见。

## LA 首次启动

```bash
cd /home/smith/develop/project/sspanel-la-preview/deploy/la-preview
cp .env.example .env
# 填写随机的 APP_KEY、MU_KEY、DB_PASSWORD、DB_ROOT_PASSWORD、ADMIN_PASSWORD
docker compose up -d --build
source .env
./init.sh
```

初始化动作：

1. 等待 MariaDB 可连接。
2. 空库执行 `php xcat Migration new` 初始化基础表。
3. 执行 `php xcat Migration latest` 补齐后续迁移。
4. 执行 `php xcat Tool importSetting` 写入设置项。
5. 使用 `.env` 的 `ADMIN_EMAIL` / `ADMIN_PASSWORD` 创建管理员。

## 全局 Nginx

复制 `nginx/sspanel.aicos.ink.conf` 到：

```text
/home/smith/develop/project/newapi/deploy/nginx/conf.d/
```

确认全局 Nginx 能解析预览容器：

```bash
docker network connect sspanel-preview-edge nginx
docker exec nginx nginx -t
docker exec nginx nginx -s reload
```

## DNS

```text
sspanel.aicos.ink  A  23.144.4.95  Proxied
```

`aicos.ink` 已有 Cloudflare Origin 通配证书，因此不需要单独申请证书。

## 检查

```bash
curl -fsS http://127.0.0.1:18084/ -o /dev/null -w '%{http_code}\n'
docker compose logs --tail=100 web
docker compose exec web php xcat Migration latest
```
