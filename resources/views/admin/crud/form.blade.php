@extends('admin.layout')
@php $isEdit = $item->exists; @endphp
@section('title', ($isEdit ? 'Edit ' : 'Add ') . $label)
@section('page-title', ($isEdit ? 'Edit ' : 'Add ') . $label)
@section('content')
<form method="POST" enctype="multipart/form-data"
      action="{{ $isEdit ? route('admin.' . $route . '.update', $item->id) : route('admin.' . $route . '.store') }}">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="card">
        <div class="card-body">
            @foreach($fields as $f)
                @php
                    $key = $f['key']; $type = $f['type'] ?? 'text';
                    $value = old($key, $isEdit ? $item->{$key} : ($f['default'] ?? null));
                    if ($value instanceof \Carbon\Carbon) { $value = $value->format('Y-m-d'); }
                @endphp
                <div class="mb-3">
                    @if($type === 'checkbox')
                        <div class="form-check form-switch">
                            <input type="hidden" name="{{ $key }}" value="0">
                            <input class="form-check-input" type="checkbox" name="{{ $key }}" value="1" id="f-{{ $key }}" @checked($value)>
                            <label class="form-check-label" for="f-{{ $key }}">{{ $f['label'] }}</label>
                        </div>
                    @else
                        <label class="form-label" for="f-{{ $key }}">
                            {{ $f['label'] }}
                            @if(str_contains($f['rules'] ?? '', 'required') && !($type === 'image' && $isEdit))<span class="text-danger">*</span>@endif
                        </label>

                        @if($type === 'textarea')
                            <textarea name="{{ $key }}" id="f-{{ $key }}" rows="3" class="form-control">{{ $value }}</textarea>
                        @elseif($type === 'editor')
                            <textarea name="{{ $key }}" id="f-{{ $key }}" class="js-editor">{{ $value }}</textarea>
                        @elseif($type === 'select')
                            <select name="{{ $key }}" id="f-{{ $key }}" class="form-select">
                                <option value="">— None —</option>
                                @foreach($f['options'] as $ov => $ol)
                                    <option value="{{ $ov }}" @selected((string) $value === (string) $ov)>{{ $ol }}</option>
                                @endforeach
                            </select>
                        @elseif($type === 'image')
                            @if($isEdit && $item->{$key})
                                <div class="mb-2"><img src="{{ asset($item->{$key}) }}" style="max-height:120px" class="border rounded" alt=""></div>
                            @endif
                            <input type="file" name="{{ $key }}" id="f-{{ $key }}" accept="image/*" class="form-control">
                            @if($isEdit)<div class="form-text">Leave empty to keep the current image.</div>@endif
                        @else
                            <input type="{{ in_array($type, ['number', 'date']) ? $type : 'text' }}" name="{{ $key }}" id="f-{{ $key }}" value="{{ $value }}" class="form-control">
                        @endif

                        @if(!empty($f['help']))<div class="form-text">{{ $f['help'] }}</div>@endif
                    @endif
                </div>
            @endforeach

            @if(!empty($gallery))
                <hr>
                <div class="mb-3">
                    <label class="form-label">Extra gallery images (product page slider)</label>
                    <input type="file" name="gallery_images[]" accept="image/*" multiple class="form-control">
                    <div class="form-text">You can select several images at once.</div>
                </div>
                @if($isEdit && $item->images->count())
                    <div class="d-flex flex-wrap gap-3 mb-3">
                        @foreach($item->images as $img)
                            <label class="text-center small">
                                <img src="{{ asset($img->image) }}" style="height:80px" class="border rounded d-block mb-1" alt="">
                                <input type="checkbox" name="remove_images[]" value="{{ $img->id }}"> remove
                            </label>
                        @endforeach
                    </div>
                @endif
            @endif
        </div>
        <div class="card-footer">
            <button class="btn btn-primary">{{ $isEdit ? 'Update' : 'Save' }}</button>
            <a href="{{ route('admin.' . $route . '.index') }}" class="btn btn-light">Cancel</a>
        </div>
    </div>
</form>
@endsection

@push('scripts')
@if(collect($fields)->contains(fn ($f) => ($f['type'] ?? '') === 'editor'))
<script src="https://cdn.jsdelivr.net/npm/tinymce@6.8.3/tinymce.min.js" referrerpolicy="origin"></script>
<script>
tinymce.init({
    selector: 'textarea.js-editor',
    height: 420,
    menubar: false,
    plugins: 'lists link image table code autoresize',
    toolbar: 'undo redo | blocks | bold italic underline | alignleft aligncenter alignright | bullist numlist | link image table | code',
    convert_urls: false,
    license_key: 'gpl'
});
</script>
@endif
@endpush
