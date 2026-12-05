<div wire:poll.1000ms="polling" class="card mb-4">
    <div class="card-body" role="status" aria-live="polite">
    @if ($done)
        <div class="text-success font-weight-bold"><i class="fas fa-circle-check" aria-hidden="true"></i> Import selesai (100%). Data siap dipakai.</div>
    @else
        <div class="d-flex justify-content-between font-weight-bold">
            <span>Progres import</span>
            <span class="num">{{ $progress }}%</span>
        </div>
        <div class="so-progress" role="progressbar" aria-label="Progres import" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $progress }}">
            <span style="transform: scaleX({{ max(0, min(100, (float) $progress)) / 100 }})"></span>
        </div>
        <small class="form-text">Halaman ini memperbarui progres setiap detik. Biarkan tetap terbuka sampai selesai.</small>
    @endif
    </div>
</div>
