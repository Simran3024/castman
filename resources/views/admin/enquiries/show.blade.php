@extends('admin.layout')
@section('title', 'Enquiry')
@section('page-title', 'Enquiry from ' . $item->name)
@section('content')
<div class="card" style="max-width:720px">
    <div class="card-body">
        <table class="table table-borderless mb-3">
            <tr><th style="width:140px">Name</th><td>{{ $item->name }}</td></tr>
            <tr><th>Email</th><td><a href="mailto:{{ $item->email }}">{{ $item->email }}</a></td></tr>
            <tr><th>Phone</th><td>{{ $item->phone ?: '—' }}</td></tr>
            <tr><th>Subject</th><td>{{ $item->subject ?: '—' }}</td></tr>
            <tr><th>Received</th><td>{{ $item->created_at->format('d M Y, h:i A') }}</td></tr>
        </table>
        <h6>Message</h6>
        <p style="white-space:pre-line">{{ $item->message }}</p>
    </div>
    <div class="card-footer d-flex gap-2">
        <a href="{{ route('admin.enquiries.index') }}" class="btn btn-light">Back</a>
        <a href="mailto:{{ $item->email }}" class="btn btn-primary">Reply by email</a>
        <form class="js-delete ms-auto" method="POST" action="{{ route('admin.enquiries.destroy', $item->id) }}">@csrf @method('DELETE')<button class="btn btn-outline-danger">Delete</button></form>
    </div>
</div>
@endsection
