@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Bulk QR Labels</h3>
    <form method="POST" action="{{ route('assets.qr.bulk.generate') }}">
        @csrf
        <div class="card p-3">
            <p>Select assets to generate QR labels for:</p>
            <div class="row">
                @foreach($assets as $asset)
                <div class="col-md-4">
                    <label class="d-block">
                        <input type="checkbox" name="asset_ids[]" value="{{ $asset->id }}"> {{ $asset->asset_tag }} - {{ $asset->name }}
                    </label>
                </div>
                @endforeach
            </div>
            <div class="mt-3">
                <button class="btn btn-primary">Generate & Print</button>
            </div>
        </div>
    </form>
</div>
@endsection
