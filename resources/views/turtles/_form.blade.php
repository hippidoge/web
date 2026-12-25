@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="mb-3">
    <label class="form-label">Название</label>
    <input type="text" name="name" class="form-control" required maxlength="255" value="{{ old('name', $turtle->name ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Латинское название</label>
    <input type="text" name="latin_name" class="form-control" required value="{{ old('latin_name', $turtle->latin_name ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Краткое описание</label>
    <textarea name="description" class="form-control" rows="3" required>{{ old('description', $turtle->description ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label class="form-label">Дата открытия</label>
    <input type="date" name="discovered_at" class="form-control" value="{{ old('discovered_at', isset($turtle->discovered_at) ? $turtle->discovered_at->format('Y-m-d') : '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Изображение</label>
    <input type="file" name="image" class="form-control" accept="image/*">
    @if(isset($turtle) && $turtle->image_path)
        <small class="text-muted">Текущее изображение: <img src="{{ asset('storage/' . $turtle->image_path) }}" width="50" class="mt-2 rounded"></small>
    @endif
</div>