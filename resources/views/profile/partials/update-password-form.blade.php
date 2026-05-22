<form class="form-card" method="POST" action="{{ route('password.update') }}">
    @csrf
    @method('PUT')
    <h2>Смена пароля</h2>
    <label>
        <span>Текущий пароль</span>
        <input type="password" name="current_password" required>
    </label>
    <label>
        <span>Новый пароль</span>
        <input type="password" name="password" required>
    </label>
    <label>
        <span>Подтверждение нового пароля</span>
        <input type="password" name="password_confirmation" required>
    </label>
    <button class="button button--accent" type="submit">Обновить пароль</button>
</form>
