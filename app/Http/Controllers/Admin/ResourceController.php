<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

abstract class ResourceController extends Controller
{
    abstract protected function modelClass(): string;

    /**
     * Dot-notation view prefix, e.g. "admin.publications".
     */
    abstract protected function viewPrefix(): string;

    abstract protected function singular(): string;

    /**
     * @return array<int, array{name: string, label: string, type: string, rules?: array<int, mixed>, options?: array<string, string>, hint?: string, required?: bool}>
     */
    abstract protected function fields(): array;

    /**
     * @return array<int, string>
     */
    protected function columns(): array
    {
        return ['title'];
    }

    /**
     * @return Builder<Model>
     */
    protected function indexQuery(): Builder
    {
        $query = $this->modelClass()::query();

        if ($this->hasColumn('sort_order')) {
            $query->orderBy('sort_order');
        }

        if ($this->hasColumn('year')) {
            $query->orderByDesc('year');
        }

        return $query->orderByDesc('id');
    }

    public function index(Request $request): View
    {
        $query = $this->indexQuery();

        if ($search = $request->string('q')->trim()->toString()) {
            if ($this->hasColumn('title')) {
                $query->where('title', 'like', '%'.$search.'%');
            }
        }

        return view('admin.resource.index', [
            'records' => $query->paginate(20)->withQueryString(),
            'fields' => $this->fields(),
            'columns' => $this->columns(),
            'singular' => $this->singular(),
            'prefix' => $this->viewPrefix(),
        ]);
    }

    public function create(): View
    {
        return view('admin.resource.form', [
            'record' => new ($this->modelClass()),
            'fields' => $this->formFields(new ($this->modelClass())),
            'singular' => $this->singular(),
            'prefix' => $this->viewPrefix(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->validationRules());
        $model = new ($this->modelClass());
        $record = $model->newQuery()->create(
            $this->prepare($this->storeUploads($request, $validated, $model), null)
        );

        return redirect()
            ->route($this->viewPrefix().'.edit', $record)
            ->with('status', Str::headline($this->singular()).' created.');
    }

    public function edit(string $record): View
    {
        $model = $this->findRecord($record);

        return view('admin.resource.form', [
            'record' => $model,
            'fields' => $this->formFields($model),
            'singular' => $this->singular(),
            'prefix' => $this->viewPrefix(),
        ]);
    }

    public function update(Request $request, string $record): RedirectResponse
    {
        $model = $this->findRecord($record);
        $validated = $request->validate($this->validationRules($model));
        $model->update($this->prepare($this->storeUploads($request, $validated, $model), $model));

        return back()->with('status', Str::headline($this->singular()).' saved.');
    }

    public function destroy(string $record): RedirectResponse
    {
        $this->findRecord($record)->delete();

        return redirect()
            ->route($this->viewPrefix().'.index')
            ->with('status', Str::headline($this->singular()).' deleted.');
    }

    protected function findRecord(string $id): Model
    {
        $model = new ($this->modelClass());
        $query = $model->newQuery();

        if (is_numeric($id)) {
            return $query->findOrFail($id);
        }

        return $query->where($model->getRouteKeyName(), $id)->firstOrFail();
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    protected function validationRules(?Model $record = null): array
    {
        $rules = [];

        foreach ($this->fields() as $field) {
            if (isset($field['rules'])) {
                $rules[$field['name']] = $field['rules'];

                continue;
            }

            $isUpload = in_array($field['type'], ['image', 'file'], true);
            $hasExistingUpload = $isUpload
                && $record?->exists
                && filled($record->getAttribute($field['name']));

            $fieldRules = [($field['required'] ?? false) && ! $hasExistingUpload ? 'required' : 'nullable'];

            $fieldRules = array_merge($fieldRules, match ($field['type']) {
                'number' => ['numeric'],
                'checkbox' => ['boolean'],
                'date' => ['date'],
                'email' => ['email', 'max:180'],
                'image' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
                'file' => ['file', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,csv', 'max:20480'],
                'textarea' => ['string'],
                'select' => [Rule::in(array_keys($field['options'] ?? []))],
                default => ['string', 'max:2048'],
            });

            $rules[$field['name']] = $fieldRules;
        }

        return $rules;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function prepare(array $data, ?Model $record): array
    {
        foreach ($this->fields() as $field) {
            if (($field['type'] ?? null) === 'list' && isset($data[$field['name']]) && is_string($data[$field['name']])) {
                $data[$field['name']] = collect(explode(',', $data[$field['name']]))
                    ->map(fn (string $item) => trim($item))
                    ->filter()
                    ->values()
                    ->all();
            }

            if (($field['type'] ?? null) === 'checkbox') {
                $data[$field['name']] = (bool) ($data[$field['name']] ?? false);
            }

            if (($field['type'] ?? null) === 'select' && ($data[$field['name']] ?? null) === '') {
                $data[$field['name']] = null;
            }
        }

        return $data;
    }

    /**
     * Store uploaded image/file fields and keep the existing path when no new file is sent.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function storeUploads(Request $request, array $data, Model $record): array
    {
        foreach ($this->fields() as $field) {
            $type = $field['type'] ?? 'text';

            if (! in_array($type, ['image', 'file'], true)) {
                continue;
            }

            $name = $field['name'];
            $current = $record->exists ? $record->getAttribute($name) : null;

            if ($record->exists && $request->boolean('remove_'.$name)) {
                $this->deleteUpload($current);
                $data[$name] = null;

                continue;
            }

            if (! $request->hasFile($name)) {
                unset($data[$name]);

                continue;
            }

            $this->deleteUpload($current);
            $data[$name] = $request->file($name)->store($field['directory'] ?? 'media', 'public');
        }

        return $data;
    }

    protected function deleteUpload(mixed $path): void
    {
        if (is_string($path) && $path !== '') {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * Field definitions with list values flattened for form rendering.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function formFields(Model $record): array
    {
        return collect($this->fields())
            ->map(function (array $field) use ($record): array {
                $value = $record->getAttribute($field['name']);

                if ($value instanceof \BackedEnum) {
                    $value = $value->value;
                }

                if ($field['type'] === 'list' && is_array($value)) {
                    $value = implode(', ', $value);
                }

                $field['value'] = $value;

                return $field;
            })
            ->all();
    }

    protected function hasColumn(string $column): bool
    {
        return in_array($column, (new ($this->modelClass()))->getFillable(), true);
    }
}
