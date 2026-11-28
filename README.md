# wa-git-demo

网英平台 Git 部署演示仓库。

## 面板直接创建站点

在面板选择：

- 网站 → 添加站点 → Git 部署
- 仓库：`https://github.com/qdnice/wa-git-demo.git`
- 分支：`main`
- 网站目录必须为空

面板会自动克隆仓库并创建站点。

## Webhook 自动更新

创建站点后，在站点 Git 管理中复制 Webhook URL，添加到 GitHub 仓库：

- Settings → Webhooks → Add webhook
- Content type：`application/json`
- 触发事件：Just the push event

之后 push 到 `main` 分支，面板会执行 `git pull --ff-only`，并按部署脚本更新站点。
