<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <title>Label QR — {{ $product->code }}</title>
    <style>
        body { font-family: Inter, ui-sans-serif, system-ui, sans-serif; margin: 0; padding: 24px; text-align: center; color: #1c1917; }
        .label { display: inline-block; border: 2px solid #c2410c; border-radius: 16px; padding: 20px 24px; }
        .label svg { width: 200px; height: 200px; }
        .store { font-size: 13px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #c2410c; }
        .name { margin-top: 10px; font-size: 15px; font-weight: 600; }
        .code { font-family: ui-monospace, monospace; font-size: 12px; color: #57534e; }
        .hint { margin-top: 8px; font-size: 11px; color: #57534e; }
        button { margin-top: 24px; padding: 10px 20px; font-size: 14px; font-weight: 600; color: #fff; background: #c2410c; border: 0; border-radius: 999px; cursor: pointer; }
        @media print { button { display: none; } body { padding: 0; } }
    </style>
</head>
<body>
    <div class="label">
        <div class="store">{{ config('app.name') }}</div>
        <div style="margin-top: 12px;">{!! $svg !!}</div>
        <div class="name">{{ $product->name }}</div>
        <div class="code">{{ $product->code }}</div>
        <div class="hint">Scan untuk info produk, garansi, dan status service</div>
    </div>
    <div><button onclick="window.print()">Cetak</button></div>
</body>
</html>
