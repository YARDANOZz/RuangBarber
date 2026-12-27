@if (session('success') || session('error') || $errors->any())
    <div class="rb-toast-stack" id="rbToastStack" aria-live="polite">
        @if (session('success'))
            <div class="rb-toast rb-toast-success" role="status">
                <i class="bi bi-check-circle-fill"></i>
                <div>
                    <strong>Berhasil</strong>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" class="rb-toast-close" data-toast-close aria-label="Tutup notifikasi"><i class="bi bi-x-lg"></i></button>
            </div>
        @endif

        @if (session('error'))
            <div class="rb-toast rb-toast-error" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>
                    <strong>Gagal</strong>
                    <span>{{ session('error') }}</span>
                </div>
                <button type="button" class="rb-toast-close" data-toast-close aria-label="Tutup notifikasi"><i class="bi bi-x-lg"></i></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="rb-toast rb-toast-error" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>
                    <strong>Periksa kembali data Anda</strong>
                    <span>{{ $errors->first() }}</span>
                </div>
                <button type="button" class="rb-toast-close" data-toast-close aria-label="Tutup notifikasi"><i class="bi bi-x-lg"></i></button>
            </div>
        @endif
    </div>
@endif
