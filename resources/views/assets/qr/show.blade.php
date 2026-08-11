@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>QR Code — {{ $asset->asset_tag }} @if($asset->name) - {{ $asset->name }} @endif</h3>
    <div class="card mt-3 p-3">
        <div class="row">
            <div class="col-md-4 text-center">
                <img alt="QR" src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data={{ $qrData }}" />
                <p class="mt-2"><strong>{{ $asset->asset_tag }}</strong></p>
            </div>
            <div class="col-md-8">
                <p><strong>Name:</strong> {{ $asset->name }}</p>
                <p><strong>Type:</strong> {{ $asset->asset_type }}</p>
                <p><strong>Serial:</strong> {{ $asset->serial_number }}</p>
                <p>
                    <a class="btn btn-primary" href="{{ $assetUrl }}">Open Details</a>
                    <a class="btn btn-outline-secondary" href="{{ route('assets.qr.print', ['ids' => $asset->id]) }}" target="_blank">Print Label</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
