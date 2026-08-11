<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Print QR Labels</title>
    <link href="/css/app.css" rel="stylesheet">
    <style>
        @media print { .no-print { display:none } }
        .label { display:inline-block; width:200px; height:260px; padding:8px; margin:6px; border:1px solid #ccc; text-align:center }
        .label img { width:160px; height:160px }
    </style>
</head>
<body>
    <div class="container py-3">
        <div class="d-flex justify-content-between mb-2 no-print">
            <h4>QR Labels</h4>
            <div>
                <button onclick="window.print()" class="btn btn-primary">Print</button>
            </div>
        </div>
        <div>
            @forelse($assets as $asset)
                <div class="label">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode(url('/assets/qr/lookup/'.$asset->asset_tag)) }}" alt="QR">
                    <div style="margin-top:8px;font-weight:600">{{ $asset->asset_tag }}</div>
                    <div style="font-size:12px">{{ $asset->name }}</div>
                </div>
            @empty
                <p>No assets selected.</p>
            @endforelse
        </div>
    </div>
</body>
</html>
