@extends('admin.layout')
@section('title', 'Enquiries')
@section('page-title', 'Enquiries')
@section('content')
<form id="multiple-delete" method="POST" action="{{ route('admin.enquiries.destroyMany') }}">
    @csrf
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>{{ $items->total() }} enquiries</span>
            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Delete Selected</button>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr>
                    <th style="width:36px"><input type="checkbox" id="select-all"></th>
                    <th></th><th>Name</th><th>Email</th><th>Phone</th><th>Subject</th><th>Date</th><th class="text-end">Actions</th>
                </tr></thead>
                <tbody>
                @forelse($items as $e)
                    <tr class="{{ $e->is_read ? '' : 'fw-semibold' }}">
                        <td><input type="checkbox" name="ids[]" value="{{ $e->id }}" class="item-checkbox"></td>
                        <td>@if(!$e->is_read)<span class="badge bg-danger">New</span>@endif</td>
                        <td>{{ $e->name }}</td><td>{{ $e->email }}</td><td>{{ $e->phone }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($e->subject, 40) }}</td>
                        <td class="text-nowrap">{{ $e->created_at->format('d M Y, h:i A') }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.enquiries.show', $e->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i> View</a>
                            <button type="submit" form="del-{{ $e->id }}" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted p-4">No enquiries yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</form>
@foreach($items as $e)
    <form id="del-{{ $e->id }}" class="js-delete" method="POST" action="{{ route('admin.enquiries.destroy', $e->id) }}">@csrf @method('DELETE')</form>
@endforeach
<div class="mt-3">{{ $items->links('pagination::bootstrap-5') }}</div>
@endsection
