<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Upload;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Generic CRUD used by every admin module (blogs, products, services ...).
 * A module only describes itself: model, labels, list columns and form fields.
 */
abstract class ResourceController extends Controller
{
    /** @return class-string<Model> */
    abstract protected function model(): string;

    /** route name stem, e.g. "blogs" -> admin.blogs.index */
    abstract protected function route(): string;

    abstract protected function label(): string;   // "Blog"

    /** @return array<int,array{key:string,label:string,type?:string}> list columns */
    abstract protected function columns(): array;

    /** @return array<int,array<string,mixed>> form fields */
    abstract protected function fields(): array;

    protected function uploadDir(): string
    {
        return 'uploads/' . $this->route();
    }

    protected function orderBy(): array
    {
        return ['id', 'desc'];
    }

    /** Extra data for the form view (e.g. category lists). */
    protected function extra(): array
    {
        return [];
    }

    /** Hook after save (e.g. gallery images). */
    protected function saved(Model $item, Request $request): void
    {
    }

    public function index()
    {
        [$col, $dir] = $this->orderBy();
        $items = ($this->model())::orderBy($col, $dir)->paginate(15);

        return view('admin.crud.index', [
            'items' => $items,
            'route' => $this->route(),
            'label' => $this->label(),
            'columns' => $this->columns(),
        ]);
    }

    public function create()
    {
        return view('admin.crud.form', $this->formData(new ($this->model())));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $item = ($this->model())::create($data);
        $this->saved($item, $request);

        return redirect()->route('admin.' . $this->route() . '.index')
            ->with('success', $this->label() . ' created successfully.');
    }

    public function edit($id)
    {
        $item = ($this->model())::findOrFail($id);

        return view('admin.crud.form', $this->formData($item));
    }

    public function update(Request $request, $id)
    {
        $item = ($this->model())::findOrFail($id);
        $data = $this->validated($request, $item);
        $item->update($data);
        $this->saved($item, $request);

        return redirect()->route('admin.' . $this->route() . '.edit', $item->id)
            ->with('success', $this->label() . ' updated successfully.');
    }

    public function destroy($id)
    {
        $item = ($this->model())::findOrFail($id);
        $this->deleteFiles($item);
        $item->delete();

        return redirect()->route('admin.' . $this->route() . '.index')
            ->with('success', $this->label() . ' deleted.');
    }

    public function destroyMany(Request $request)
    {
        $request->validate(['ids' => 'required|array'], ['ids.required' => 'Please select the item(s) to delete.']);

        foreach (($this->model())::whereIn('id', $request->ids)->get() as $item) {
            $this->deleteFiles($item);
            $item->delete();
        }

        return redirect()->route('admin.' . $this->route() . '.index')
            ->with('success', 'Selected items deleted.');
    }

    // ------------------------------------------------------------------

    protected function formData(Model $item): array
    {
        return [
            'item' => $item,
            'route' => $this->route(),
            'label' => $this->label(),
            'fields' => $this->fields(),
        ] + $this->extra();
    }

    protected function validated(Request $request, ?Model $item = null): array
    {
        $rules = [];
        foreach ($this->fields() as $f) {
            $r = $f['rules'] ?? 'nullable';
            if (($f['type'] ?? 'text') === 'image') {
                $r = ($item && $item->{$f['key']}) ? 'nullable|image|mimes:jpeg,png,jpg,gif,webp,avif,svg|max:10240'
                    : ($f['rules'] ?? 'nullable') . '|image|mimes:jpeg,png,jpg,gif,webp,avif,svg|max:10240';
            }
            $rules[$f['key']] = $r;
        }
        $request->validate($rules);

        $data = [];
        foreach ($this->fields() as $f) {
            $key = $f['key'];
            $type = $f['type'] ?? 'text';

            if ($type === 'image') {
                if ($request->hasFile($key)) {
                    if ($item) {
                        Upload::delete($item->{$key});
                    }
                    $data[$key] = Upload::store($request->file($key), $this->uploadDir());
                }
            } elseif ($type === 'checkbox') {
                $data[$key] = $request->boolean($key);
            } elseif ($key === 'slug') {
                $data[$key] = $this->uniqueSlug($request->input('slug') ?: $request->input($this->slugSource()), $item);
            } else {
                $data[$key] = $request->input($key);
            }
        }

        return $data;
    }

    protected function slugSource(): string
    {
        return 'title';
    }

    protected function uniqueSlug(string $value, ?Model $item): string
    {
        $base = Str::slug($value) ?: 'item';
        $slug = $base;
        $i = 2;
        while (($this->model())::where('slug', $slug)->when($item, fn ($q) => $q->where('id', '!=', $item->id))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    protected function deleteFiles(Model $item): void
    {
        foreach ($this->fields() as $f) {
            if (($f['type'] ?? '') === 'image') {
                Upload::delete($item->{$f['key']});
            }
        }
    }
}
