<section>
    <h2 class="h5">Данные профиля</h2>
    <p class="text-muted">Имя, username и email вашего аккаунта.</p>

    @if (session('status') === 'profile-updated')
        <div class="alert alert-success">Сохранено.</div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}" class="needs-validation" novalidate>
        @csrf
        @method('PATCH')

        <div class="mb-3">
            <label for="name" class="form-label">Имя</label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" maxlength="255" required autocomplete="name">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="username" class="form-label">Имя пользователя (username)</label>
            <input id="username" name="username" type="text" value="{{ old('username', $user->username) }}" class="form-control @error('username') is-invalid @enderror" minlength="3" maxlength="30" pattern="[A-Za-z0-9_\-]+" required>
            @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" maxlength="255" required autocomplete="username">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn btn-accent">Сохранить</button>
    </form>
</section>
