<div class="mb-3">
    <label class="form-label">Nama TPS</label>
    <input type="text" name="nama_tps" value="{{ old('nama_tps', $titiksampah->nama_tps ?? '') }}"
        class="form-control @error('nama_tps') is-invalid @enderror">
    @error('nama_tps')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Kecamatan</label>
    <input type="text" name="kecamatan" value="{{ old('kecamatan', $titiksampah->kecamatan ?? '') }}"
        class="form-control @error('kecamatan') is-invalid @enderror">
    @error('kecamatan')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" value="{{ old('deskripsi', $titiksampah->deskripsi ?? '') }}"
        class="form-control @error('deskripsi') is-invalid @enderror"></textarea>
    @error('deskripsi')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Kapasitas</label>
    <input type="number" name="kapasitas_kg" value="{{ old('kapasitas_kg', $titiksampah->kapasitas_kg ?? '') }}"
        class="form-control @error('kapasitas_kg') is-invalid @enderror">
    @error('kapasitas_kg')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
