<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — Access Denied</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{background:#0d0f14;color:#f0f2f5;font-family:'DM Sans',sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center;text-align:center;}
        body::before{content:'';position:fixed;width:500px;height:500px;border-radius:50%;filter:blur(120px);background:radial-gradient(circle,rgba(255,140,0,0.1) 0%,transparent 70%);top:-100px;right:-80px;pointer-events:none;}
        .wrap{position:relative;z-index:1;padding:24px;}
        .code{font-family:'Syne',sans-serif;font-size:7rem;font-weight:800;color:#f97316;line-height:1;margin-bottom:8px;opacity:.9;}
        .title{font-family:'Syne',sans-serif;font-size:1.4rem;font-weight:700;color:#f0f2f5;margin-bottom:10px;}
        .sub{font-size:.88rem;color:#7b8494;margin-bottom:32px;max-width:320px;margin-left:auto;margin-right:auto;line-height:1.6;}
        .btn{display:inline-flex;align-items:center;gap:7px;padding:11px 26px;border-radius:10px;background:linear-gradient(135deg,#ff8c00,#d97000);color:#000;font-family:'Syne',sans-serif;font-size:.82rem;font-weight:800;text-decoration:none;transition:all .2s;box-shadow:0 4px 18px rgba(255,140,0,0.3);}
        .btn:hover{transform:translateY(-2px);box-shadow:0 6px 24px rgba(255,140,0,0.45);}
    </style>
</head>
<body>
    <div class="wrap">
        <div class="code">403</div>
        <div class="title">Access Denied</div>
        <div class="sub">You do not have permission to access this page. Please log in with the correct account.</div>
        <a href="/" class="btn">&#8592; Go Home</a>
    </div>
</body>
</html>