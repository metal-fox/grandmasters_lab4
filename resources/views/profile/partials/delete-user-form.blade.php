<section>
    <h2 class="h5">Удаление аккаунта</h2>
    <p class="text-muted">Аккаунт будет удалён навсегда. Добавленные вами гроссмейстеры останутся, но без владельца.</p>

    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#confirmUserDeletion">Удалить аккаунт</button>

    <div class="modal fade" id="confirmUserDeletion" tabindex="-1">
        <div class="modal-dialog">
            <form method="POST" action="{{ route('profile.destroy') }}" class="modal-content">
                @csrf
                @method('DELETE')

                <div class="modal-header">
                    <h3 class="modal-title fs-5">Удалить аккаунт?</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Введите пароль, чтобы подтвердить удаление.</p>
                    <input name="password" type="password" placeholder="Пароль" class="form-control @error('password', 'userDeletion') is-invalid @enderror">
                    @error('password', 'userDeletion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                    <button type="submit" class="btn btn-danger">Удалить аккаунт</button>
                </div>
            </form>
        </div>
    </div>

    @if ($errors->userDeletion->isNotEmpty())
        <script>
            document.addEventListener('DOMContentLoaded', () => new bootstrap.Modal('#confirmUserDeletion').show());
        </script>
    @endif
</section>
