@extends('layouts.app')
@section('title', 'Edit ticket')
@section('content')
<div class="ticket-page-heading"><div><div class="eyebrow">Service desk · {{ $ticket->ticket_number }}</div><h1>Edit ticket</h1><p>Update assignment, priority, SLA context, and ticket status.</p></div><a href="{{ route('tickets.show', $ticket) }}" class="btn btn-light">← View ticket</a></div>
@if ($errors->any())<div class="alert alert-danger">Please review the highlighted fields and try again.</div>@endif
<form method="POST" action="{{ route('tickets.update', $ticket) }}" class="ticket-form">@method('PUT')@include('tickets._form', ['submitLabel' => 'Save changes'])</form>
@endsection
