<div class="form-grid">
    <label>
        <span>Заголовок</span>
        <input type="text" name="title" value="{{ old('title', $article->title) }}" required>
    </label>
    <label>
        <span>Slug</span>
        <input type="text" name="slug" value="{{ old('slug', $article->slug) }}" placeholder="Можно оставить пустым">
    </label>
    <label class="form-grid__wide">
        <span>Краткое описание</span>
        <textarea name="excerpt" rows="3">{{ old('excerpt', $article->excerpt) }}</textarea>
    </label>
    <label class="form-grid__wide">
        <span>Содержимое статьи</span>
        <textarea name="content" rows="12" required>{{ old('content', $article->content) }}</textarea>
    </label>
    <label class="form-grid__wide">
        <span>Изображение</span>
        <input type="text" name="image" value="{{ old('image', $article->image) }}">
    </label>
    <label>
        <span>Дата публикации</span>
        <input type="date" name="published_at" value="{{ old('published_at', optional($article->published_at)->format('Y-m-d')) }}">
    </label>
    <label>
        <span>SEO Title</span>
        <input type="text" name="seo_title" value="{{ old('seo_title', $article->seo_title) }}">
    </label>
    <label class="form-grid__wide">
        <span>SEO Description</span>
        <textarea name="seo_description" rows="3">{{ old('seo_description', $article->seo_description) }}</textarea>
    </label>
    <label class="checkbox">
        <input type="hidden" name="is_published" value="0">
        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $article->is_published))>
        <span>Опубликовать статью</span>
    </label>
</div>
