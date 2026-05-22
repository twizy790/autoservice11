<form class="form-card" method="POST" action="{{ route('profile.update') }}">
    @csrf
    @method('PATCH')
    <h2>Основная информация</h2>
    <label>
        <span>Имя</span>
        <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
    </label>
    <label>
        <span>E-mail</span>
        <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
    </label>
    <button class="button button--accent" type="submit">Сохранить изменения</button>
</form>
