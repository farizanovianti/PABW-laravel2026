@extends('layouts.app')

@section('title', 'Data Buku')

@section('content')
    <div class="page-title d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h4 class="mb-1">Data Buku</h4>
            <p class="text-muted mb-0 small">Data tersimpan tanpa memuat ulang halaman.</p>
        </div>
        <button type="button" class="btn btn-primary" id="addBtn">
            <i class="bi bi-plus-lg me-1"></i> Tambah Buku
        </button>
    </div>

    <div id="alert-container"></div>

    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
            <span class="fw-semibold">
                Daftar Buku <span class="badge text-bg-light border ms-1" id="total-count">0</span>
            </span>
            <div class="input-group" id="search-wrapper" style="max-width: 300px">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="search" id="search" class="form-control border-start-0"
                    placeholder="Cari kode, judul, penulis...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover" id="buku-table">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Kode</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        @if (auth()->user()->isAdmin())
                            <th class="text-end">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="{{ auth()->user()->isAdmin() ? 7 : 6 }}" class="text-center text-muted py-5">
                            <div class="spinner-border spinner-border-sm me-2" role="status"></div> Memuat data...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="bukuModal" tabindex="-1" aria-labelledby="bukuModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="bukuModalLabel">Tambah Buku</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <form id="bukuForm" novalidate>
                        @csrf
                        <input type="hidden" name="id" id="id">

                        @foreach ([
            'kode_buku' => ['label' => 'Kode Buku', 'type' => 'text', 'placeholder' => 'Contoh: BK-011'],
            'judul' => ['label' => 'Judul', 'type' => 'text', 'placeholder' => 'Judul buku'],
            'penulis' => ['label' => 'Penulis', 'type' => 'text', 'placeholder' => 'Nama penulis'],
            'kategori' => ['label' => 'Kategori', 'type' => 'text', 'placeholder' => 'Contoh: Novel, Teknologi'],
            'stok' => ['label' => 'Stok', 'type' => 'number', 'placeholder' => '0'],
        ] as $name => $field)
                            <div class="mb-3">
                                <label for="{{ $name }}" class="form-label">{{ $field['label'] }} <span
                                        class="text-danger">*</span></label>
                                <input type="{{ $field['type'] }}" class="form-control" id="{{ $name }}"
                                    name="{{ $name }}" placeholder="{{ $field['placeholder'] }}"
                                    @if ($name === 'stok') min="0" @endif required>
                                <div class="invalid-feedback" id="{{ $name }}-error"></div>
                            </div>
                        @endforeach
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" id="saveBtn">
                        <span class="spinner-border spinner-border-sm me-1 d-none" role="status" aria-hidden="true"></span>
                        <span class="submit-text">Simpan</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const isAdmin = @json(auth()->user()->isAdmin());
            const totalKolom = isAdmin ? 7 : 6;
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            const urls = {
                data: "{{ route('buku.data') }}",
                store: "{{ route('buku.store') }}",
                edit: "{{ route('buku.edit', ':id') }}",
                update: "{{ route('buku.update', ':id') }}",
                destroy: "{{ route('buku.destroy', ':id') }}",
            };

            let records = [];

            const form = document.getElementById('bukuForm');
            const saveBtn = document.getElementById('saveBtn');
            const tbody = document.querySelector('#buku-table tbody');
            const searchInput = document.getElementById('search');
            const modalElement = document.getElementById('bukuModal');
            const bukuModal = new bootstrap.Modal(modalElement);

            async function kirimRequest(url, method = 'GET', body = null) {
                const response = await fetch(url, {
                    method: method,
                    body: body,
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                });

                const data = await response.json().catch(() => ({}));

                return {
                    ok: response.ok,
                    status: response.status,
                    data: data
                };
            }

            function escapeHtml(value) {
                return String(value ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function stokBadge(stok) {
                if (stok === 0) {
                    return '<span class="badge text-bg-danger">Habis</span>';
                }
                if (stok <= 3) {
                    return `<span class="badge text-bg-warning">${stok}</span>`;
                }
                return `<span class="badge text-bg-success">${stok}</span>`;
            }

            function showAlert(message, type = 'success') {
                const icon = type === 'success' ? 'bi-check-circle' : 'bi-exclamation-triangle';
                const container = document.getElementById('alert-container');

                container.innerHTML = `
                <div class="alert alert-${type} alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                    <i class="bi ${icon}"></i>
                    <span>${escapeHtml(message)}</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>`;

                const alert = container.querySelector('.alert');
                setTimeout(() => bootstrap.Alert.getOrCreateInstance(alert).close(), 4000);
            }

            function clearErrors() {
                form.querySelectorAll('.invalid-feedback').forEach((el) => el.textContent = '');
                form.querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));
            }

            function showErrors(errors) {
                Object.keys(errors).forEach(function(field) {
                    const input = document.getElementById(field);
                    const errorBox = document.getElementById(field + '-error');
                    if (input) input.classList.add('is-invalid');
                    if (errorBox) errorBox.textContent = errors[field][0];
                });

                const firstInvalid = form.querySelector('.is-invalid');
                if (firstInvalid) firstInvalid.focus();
            }

            function emptyRow(icon, text) {
                return `
                <tr>
                    <td colspan="${totalKolom}">
                        <div class="empty-state">
                            <i class="bi ${icon}"></i>
                            <p class="mt-2 mb-0">${text}</p>
                        </div>
                    </td>
                </tr>`;
            }

            function setLoading(loading) {
                saveBtn.disabled = loading;
                saveBtn.querySelector('.submit-text').textContent = loading ? 'Menyimpan...' : 'Simpan';
                saveBtn.querySelector('.spinner-border').classList.toggle('d-none', !loading);
            }

            function renderTable() {
                const keyword = searchInput.value.trim().toLowerCase();
                const rows = records.filter((item) => [item.kode_buku, item.judul, item.penulis, item.kategori]
                    .some((value) => (value || '').toLowerCase().includes(keyword))
                );

                document.getElementById('total-count').textContent = records.length;

                if (records.length === 0) {
                    tbody.innerHTML = emptyRow('bi-inbox',
                        'Belum ada data buku. Klik <strong>Tambah Buku</strong> untuk memulai.');
                    return;
                }

                if (rows.length === 0) {
                    tbody.innerHTML = emptyRow('bi-search', 'Tidak ada buku yang cocok dengan pencarian.');
                    return;
                }

                tbody.innerHTML = rows.map((item, index) => `
                <tr>
                    <td class="text-muted">${index + 1}</td>
                    <td><span class="kode-buku">${escapeHtml(item.kode_buku)}</span></td>
                    <td class="fw-medium">${escapeHtml(item.judul)}</td>
                    <td>${escapeHtml(item.penulis)}</td>
                    <td><span class="badge text-bg-light border">${escapeHtml(item.kategori)}</span></td>
                    <td>${stokBadge(item.stok)}</td>
                    <td class="text-end text-nowrap">
                        ${isAdmin ? `
                                                        <td class="text-end text-nowrap">
                                                            <button type="button" data-id="${item.id}" class="edit btn btn-sm btn-outline-primary">
                                                                <i class="bi bi-pencil"></i> Edit
                                                            </button>
                                                            <button type="button" data-id="${item.id}" data-judul="${escapeHtml(item.judul)}" class="delete btn btn-sm btn-outline-danger">
                                                                <i class="bi bi-trash"></i> Hapus
                                                            </button>
                                                        </td>
                                                    ` : ''}
                    </td>
                </tr>
            `).join('');
            }

            async function loadData() {
                try {
                    const result = await kirimRequest(urls.data);

                    if (!result.ok) {
                        throw new Error('Status ' + result.status);
                    }

                    records = result.data;
                    renderTable();
                } catch (error) {
                    console.error(error);
                    tbody.innerHTML = emptyRow('bi-wifi-off', 'Gagal memuat data. Silakan refresh halaman.');
                }
            }

            loadData();
            searchInput.addEventListener('input', renderTable);

            modalElement.addEventListener('shown.bs.modal', function() {
                document.getElementById('kode_buku').focus();
            });

            modalElement.addEventListener('hidden.bs.modal', function() {
                form.reset();
                document.getElementById('id').value = '';
                clearErrors();
            });

            document.getElementById('addBtn').addEventListener('click', function() {
                document.getElementById('bukuModalLabel').textContent = 'Tambah Buku';
                bukuModal.show();
            });

            form.addEventListener('submit', function(event) {
                event.preventDefault();
                saveBtn.click();
            });

            saveBtn.addEventListener('click', async function() {
                const id = document.getElementById('id').value;
                const formData = new FormData(form);

                if (id) {
                    formData.append('_method', 'PUT');
                }

                clearErrors();
                setLoading(true);

                try {
                    const url = id ? urls.update.replace(':id', id) : urls.store;
                    const result = await kirimRequest(url, 'POST', formData);

                    if (result.ok) {
                        bukuModal.hide();
                        await loadData();
                        showAlert(result.data.success);
                    } else if (result.status === 422) {
                        showErrors(result.data.errors);
                    } else if (result.status === 403) {
                        bukuModal.hide();
                        showAlert('Anda tidak memiliki hak akses untuk aksi ini.', 'danger');
                    } else {
                        bukuModal.hide();
                        showAlert('Terjadi kesalahan. Silakan coba lagi.', 'danger');
                    }
                } catch (error) {
                    console.error(error);
                    showAlert('Tidak dapat terhubung ke server.', 'danger');
                } finally {
                    setLoading(false);
                }
            });

            tbody.addEventListener('click', async function(event) {
                const editBtn = event.target.closest('.edit');
                const deleteBtn = event.target.closest('.delete');

                if (editBtn) {
                    const result = await kirimRequest(urls.edit.replace(':id', editBtn.dataset.id));

                    if (!result.ok) {
                        showAlert(result.status === 403 ?
                            'Anda tidak memiliki hak akses untuk mengubah buku.' :
                            'Gagal memuat data untuk diedit.', 'danger');
                        return;
                    }

                    const data = result.data;
                    document.getElementById('bukuModalLabel').textContent = 'Edit Buku';
                    document.getElementById('id').value = data.id;
                    document.getElementById('kode_buku').value = data.kode_buku;
                    document.getElementById('judul').value = data.judul;
                    document.getElementById('penulis').value = data.penulis;
                    document.getElementById('kategori').value = data.kategori;
                    document.getElementById('stok').value = data.stok;
                    bukuModal.show();
                }

                if (deleteBtn) {
                    const confirmed = await confirmDelete(
                        `Buku "${deleteBtn.dataset.judul}" akan dihapus dan tidak bisa dikembalikan.`
                    );

                    if (!confirmed) {
                        return;
                    }

                    const result = await kirimRequest(urls.destroy.replace(':id', deleteBtn.dataset.id),
                        'DELETE');

                    if (result.ok) {
                        await loadData();
                        showAlert(result.data.success);
                    } else if (result.status === 403) {
                        showAlert('Anda tidak memiliki hak akses untuk menghapus buku.', 'danger');
                    } else {
                        showAlert('Gagal menghapus data. Silakan coba lagi.', 'danger');
                    }
                }
            });
        });
    </script>
@endpush
