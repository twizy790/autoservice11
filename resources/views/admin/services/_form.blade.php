<div class="form-grid">
    <label>
        <span>Название услуги</span>
        <input type="text" name="name" value="{{ old('name', $service->name) }}" required>
    </label>
    <label>
        <span>Slug</span>
        <input type="text" name="slug" value="{{ old('slug', $service->slug) }}" placeholder="Можно оставить пустым">
    </label>
    <label>
        <span>Категория</span>
        <input type="text" name="category" value="{{ old('category', $service->category) }}">
    </label>
    <label>
        <span>Цена</span>
        <input type="number" step="0.01" name="price" value="{{ old('price', $service->price) }}">
    </label>
    <label class="form-grid__wide">
        <span>Путь к изображению</span>
        <input type="text" name="image" value="{{ old('image', $service->image) }}" placeholder="Например, images/services/diagnostics.svg">
    </label>
    <label class="form-grid__wide">
        <span>Описание</span>
        <textarea name="description" rows="7" required>{{ old('description', $service->description) }}</textarea>
    </label>
    <label class="checkbox">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->is_active))>
        <span>Показывать услугу на сайте</span>
    </label>
</div>
