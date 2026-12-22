@extends('admin.layout')
@section('title', $label . 's')
@section('page-title', $label . ' List')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <a href="{{ route('admin.' . $route . '.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add {{ $label }}</a>
</div>

<form id="multiple-delete" method="POST" action="{{ route('admin.' . $route . '.destroyMany') }}">
    @csrf
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>{{ $items->total() }} item(s)</span>
            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Delete Selected</button>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th style="width:36px"><input type="checkbox" id="select-all"></th>
                    @foreach($columns as $c)<th>{{ $c['label'] }}</th>@endforeach
                    <th class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($items as $item)
                    <tr>
                        <td><input type="checkbox" name="ids[]" value="{{ $item->id }}" class="item-checkbox"></td>
                        @foreach($columns as $c)
                            @php $val = data_get($item, $c['key']); $type = $c['type'] ?? 'text'; @endphp
                            <td>
                                @if($type === 'image')
                                    @if($val)<img src="{{ asset($val) }}" class="thumb" alt="">@endif
                                @elseif($type === 'status')
                                    <span class="badge {{ $val ? 'bg-success' : 'bg-secondary' }}">{{ $val ? 'Active' : 'Hidden' }}</span>
                                @elseif($type === 'date')
                                    {{ $val ? $val->format('d M Y') : '' }}
                                @else
                                    {{ $val }}
                                @endif
                            </td>
                        @endforeach
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.' . $route . '.edit', $item->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
                            <button type="submit" form="del-{{ $item->id }}" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="{{ count($columns) + 2 }}" class="text-center text-muted p-4">Nothing here yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</form>

{{-- per-row delete forms (kept outside the bulk form: forms cannot be nested) --}}
@foreach($items as $item)
    <form id="del-{{ $item->id }}" class="js-delete" method="POST" action="{{ route('admin.' . $route . '.destroy', $item->id) }}">
        @csrf @method('DELETE')
    </form>
@endforeach

<div class="mt-3">{{ $items->links('pagination::bootstrap-5') }}</div>
@endsection
