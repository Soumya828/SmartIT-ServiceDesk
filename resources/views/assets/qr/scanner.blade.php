@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Scan Asset QR</h3>
    <div class="card mt-3 p-3">
        <p>Allow camera access and point at an asset QR code. The scanner will open the asset details.</p>
        <div id="scanner-area" class="text-center">
            <video id="preview" width="400" height="300" style="border:1px solid #ddd"></video>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/@zxing/library@latest"></script>
<script>
    (async function(){
        const codeReader = new ZXing.BrowserMultiFormatReader();
        const videoInputDevices = await codeReader.listVideoInputDevices();
        const deviceId = videoInputDevices.length ? videoInputDevices[0].deviceId : null;
        try {
            await codeReader.decodeFromVideoDevice(deviceId, 'preview', (result, err) => {
                if (result) {
                    const text = result.getText();
                    // Expecting asset tag or lookup URL; if it's a tag, redirect to lookup
                    if (text.includes('assets/qr/lookup')) {
                        window.location = text;
                    } else {
                        // treat as tag
                        window.location = '/assets/qr/lookup/' + encodeURIComponent(text);
                    }
                }
            });
        } catch (e) {
            console.error(e);
        }
    })();
</script>
@endpush

@endsection
