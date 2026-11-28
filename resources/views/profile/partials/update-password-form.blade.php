<section>
    <h2 class="h5">Смена пароля</h2>
    <p class="text-muted">Используйте длинный пароль, который сложно угадать.</p>

    @if (session('status') === 'password-updated')
        <div class="alert alert-success">Пароль изменён.</div>
    @endif

    <form method="POST" action="{{ route('password.update') }}" class="needs-validation" novalidate>
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="update_password_current_password" class="form-label">Текущий пароль</label>
            <input id="update_password_current_password" name="current_password" type="password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" required autocomplete="current-password">
            @error('current_password', 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="update_password_password" class="form-label">Новый пароль</label>
            <input id="update_password_password" name="password" type="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror" minlength="8" required autocomplete="new-password">
            @error('password', 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="update_password_password_confirmation" class="form-label">Повторите новый пароль</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control" minlength="8" required autocomplete="new-password">
        </div>

        <button type="submit" class="btn btn-accent">Сменить пароль</button>
    </form>
</section>
