<div class="mb-3">
    <label class="form-label">Poin Keunggulan</label>
    <input type="text" name="text" class="form-control" value="{{ old('text', $advantage->text ?? '') }}" placeholder="contoh: Tim ahli (Senior Developer, UI/UX, DevOps)." required>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Urutan Tampil</label>
        <input type="number" name="order" class="form-control" value="{{ old('order', $advantage->order ?? 0) }}" min="0">
    </div>
    <div class="col-md-6 mb-3 d-flex align-items-end">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $advantage->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">Tampilkan di website</label>
        </div>
    </div>
</div>
