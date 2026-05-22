<form class="form-card form-card--danger" method="POST" action="{{ route('profile.destroy') }}">
    @csrf
    @method('DELETE')
    <h2>Удаление аккаунта</h2>
    <p>После удаления будут безвозвратно удалены профиль и связанные данные учетной записи.</p>
    <label>
        <span>Текущий пароль</span>
        <input type="password" name="password" required>
    </label>
    <button class="button button--danger" type="submit">Удалить аккаунт</button>
</form>
