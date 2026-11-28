<?php
$now = date('Y-m-d H:i:s');
$php = PHP_VERSION;
$host = htmlspecialchars($_SERVER['HTTP_HOST'] ?? 'localhost', ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="zh-CN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Git 部署演示站</title>
<style>
*{box-sizing:border-box}body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;background:radial-gradient(circle at 20% 10%,#123c2e 0,#08111f 45%,#050a13 100%);color:#e5edf8;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI","Microsoft YaHei",sans-serif}
.card{width:min(760px,calc(100% - 40px));padding:44px 40px;border:1px solid #29405b;border-radius:20px;background:rgba(9,20,35,.88);box-shadow:0 30px 80px rgba(0,0,0,.45)}
.badge{display:inline-flex;align-items:center;gap:8px;padding:7px 14px;border-radius:999px;background:rgba(34,197,94,.12);color:#4ade80;border:1px solid rgba(34,197,94,.35);font-size:13px;font-weight:600}
.dot{width:8px;height:8px;border-radius:50%;background:#22c55e;box-shadow:0 0 12px #22c55e}
h1{font-size:32px;margin:18px 0 10px}p{color:#9db0c8;line-height:1.8;margin:0}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px;margin-top:26px}
.item{padding:16px;border:1px solid #263b55;border-radius:12px;background:#0d1a2c}
.item span{display:block;color:#7086a1;font-size:12px;margin-bottom:6px}.item b{font-size:15px;color:#e5edf8;word-break:break-all}
.note{margin-top:24px;padding-top:18px;border-top:1px solid #263b55;color:#62778f;font-size:13px;line-height:1.9}
code{color:#86efac}
</style>
</head>
<body>
<div class="card">
<div class="badge"><span class="dot"></span> Git 部署成功</div>
<h1>网英平台 · Git 演示站</h1>
<p>这个站点由面板从 GitHub 仓库直接克隆创建。你可以修改仓库并配置 Webhook，让站点自动更新。</p>
<div class="grid">
<div class="item"><span>访问域名</span><b><?php echo $host; ?></b></div>
<div class="item"><span>PHP 版本</span><b><?php echo htmlspecialchars($php); ?></b></div>
<div class="item"><span>当前时间</span><b><?php echo htmlspecialchars($now); ?></b></div>
<div class="item"><span>部署方式</span><b>Git Clone</b></div>
</div>
<div class="note">
仓库：<code>github.com/qdnice/wa-git-demo</code><br>
分支：<code>main</code><br>
修改本文件并推送后，通过面板 Git 管理中的 Webhook 地址即可触发自动拉取。
</div>
</div>
</body>
</html>
