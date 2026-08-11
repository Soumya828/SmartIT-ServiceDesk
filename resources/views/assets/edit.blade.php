@extends('layouts.app')
@section('title', 'Edit asset')
@section('content')
<div class="asset-page-heading"><div><div class="eyebrow">Asset management</div><h1>Edit {{ $asset->asset_tag }}</h1><p>Keep asset ownership, lifecycle, and endpoint details current.</p></div><a href="{{ route('assets.show', $asset) }}" class="btn btn-light">← View asset</a></div>
@if ($errors->any())<div class="alert alert-danger">Please review the highlighted fields and try again.</div>@endif
<form method="POST" action="{{ route('assets.update', $asset) }}" class="asset-form">@method('PUT')@include('assets._form', ['submitLabel' => 'Save changes'])</form>
@endsection
