@extends('layouts.app')
@section('title', 'New ticket')
@section('content')
<div class="ticket-page-heading"><div><div class="eyebrow">Service desk</div><h1>Create ticket</h1><p>Capture the issue clearly so the right engineer can act quickly.</p></div><a href="{{ route('tickets.index') }}" class="btn btn-light">← All tickets</a></div>
@if ($errors->any())<div class="alert alert-danger">Please review the highlighted fields and try again.</div>@endif
<form method="POST" action="{{ route('tickets.store') }}" class="ticket-form">@include('tickets._form', ['submitLabel' => 'Create ticket'])</form>
@endsection
