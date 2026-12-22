@extends('admin.layout')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('content')
<div class="row">
    @foreach($stats as [$name, $count, $r, $icon])
        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi {{ $icon }} me-1"></i> {{ $name }}</h5>
                    <h3>{{ $count }}</h3>
                    <a href="{{ route($r) }}" class="btn btn-sm btn-outline-info">View {{ $name }}</a>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="card mt-2">
    <div class="card-header d-flex justify-content-between">
        <span>Latest enquiries @if($unread)<span class="badge bg-danger">{{ $unread }} new</span>@endif</span>
        <a href="{{ route('admin.enquiries.index') }}" class="small">View all</a>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <tbody>
            @forelse($latest as $e)
                <tr>
                    <td>@if(!$e->is_read)<span class="badge bg-danger">New</span>@endif</td>
                    <td><a href="{{ route('admin.enquiries.show', $e->id) }}">{{ $e->name }}</a></td>
                    <td>{{ $e->email }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($e->subject ?: $e->message, 50) }}</td>
                    <td class="text-muted small">{{ $e->created_at->diffForHumans() }}</td>
                </tr>
            @empty
                <tr><td class="text-center text-muted p-4">No enquiries yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
