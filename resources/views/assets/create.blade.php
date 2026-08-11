@extends('layouts.app')
@section('title', 'Add asset')
@section('content')
<div class="asset-page-heading"><div><div class="eyebrow">Asset management</div><h1>Add new asset</h1><p>Register a device and assign it to the right operational context.</p></div><a href="{{ route('assets.index') }}" class="btn btn-light">← Back to assets</a></div>
@if ($errors->any())<div class="alert alert-danger">Please review the highlighted fields and try again.</div>@endif
<form method="POST" action="{{ route('assets.store') }}" class="asset-form">@include('assets._form', ['submitLabel' => 'Create asset'])</form>
@endsection
