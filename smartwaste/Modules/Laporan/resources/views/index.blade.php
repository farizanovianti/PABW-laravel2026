@extends('layouts.app')
@section('title', 'Laporan')

@section('content')
    <h4 class="mb-3">Laporan Kondisi TPS</h4>

    <div class="row g-3">
        @if (Auth::user()->role == 'warga')
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h5 id="judul-form">Buat Laporan</h5>
                        <form id="form-laporan" enctype="multipart/form-data">
                            <input type="hidden" id="id" value="">
                            <div class="mb-3">
                                <label class="form-label">TPS/Titik Sampah</label>
                                <select name="titiksampah_id" id="titiksampah_id" class="form-select">
                                    <option value="">-- Pilih --</option>
                                    @foreach ($titiksampah as $f)
                                        <option value="{{ $f->id }}">{{ $f->nama_tps }} - {{ $f->kecamatan }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback" id="error-titiksampah_id"></div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Volume Sampah (Kg)</label>
                                <input type="number" name="volume_sampah" id="volume_sampah">
                                <div class="invalid-feedback" id="error-volume_sampah"></div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Status Kondisi Sampah</label>
                                <select name="status" id="status" class="form-select">
                                    <option value="">-- Pilih --</option>
                                    <option value="Normal">Normal</option>
                                    <option value="Penuh">Penuh</option>
                                    <option value="Meluap">Meluap</option>
                                </select>
                                <div class="invalid-feedback" id="error-status"></div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Deskripsi Kondisi Sampah</label>
                                <textarea name="deskripsi" id="deskripsi" rows="3" class="form-control"></textarea>
                                <div class="invalid-feedback" id="error-deskripsi"></div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Foto Kerusakan (jpg/png, maks 2MB)</label>
                                <input type="file" name="foto" id="foto" class="form-control" accept="image/*">
                                <div class="invalid-feedback" id="error-foto"></div>
                            </div>
                            <button type="submit" id="btn-simpan" class="btn btn-primary">Kirim</button>
                            <button type="button" id="btn-batal" class="btn btn-secondary d-none">Batal</button>
                        </form>
                    </div>
                </div>
            </div>
        @endif

        <div class="{{ Auth::user()->role == 'warga' ? 'col-lg-8' : 'col-12' }}">
            <div class="card">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                @if (Auth::user()->role == 'admin')
                                    <th>Pelapor</th>
                                @endif
                                <th>Titik Sampah/TPS</th>
                                <th>Volume Sampah (Kg)</th>
                                <th>Status</th>
                                <th>Deskripsi Kondisi</th>
                                <th>Foto</th>

                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tabel-laporan">
                            <tr>
                                <td colspan="7" class="text-center">Memuat data...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        var role = '{{ Auth::user()->role }}';
        var urlStorage = '{{ asset('storage') }}';

        function tampilAlert(pesan, jenis) {
            $('#alert-ajax').html('<div class="alert alert-' + jenis + ' alert-dismissible fade show">' + pesan +
                '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
        }

        function esc(teks) {
            return $('<div>').text(teks).html();
        }

        function warnaStatus(status) {
            if (status == 'Selesai') return 'success';
            if (status == 'Dikirim') return 'info';
            return 'warning';
        }

        function loadData() {
            $.ajax({
                url: '{{ route('laporan.data') }}',
                type: 'GET',
                success: function(res) {
                    var html = '';
                    if (res.data.length == 0) {
                        html =
                            '<tr><td colspan="7" class="text-center text-secondary">Belum ada laporan.</td></tr>';
                    }
                    $.each(res.data, function(i, item) {
                        var foto = item.foto ? '<a href="' + urlStorage + '/' + item.foto +
                            '" target="_blank"><img src="' + urlStorage + '/' + item.foto +
                            '" width="60" class="rounded"></a>' : '-';
                        var status = '<span class="badge bg-' + warnaStatus(item.status) + '">' + item
                            .status + '</span>';
                        var aksi = '';

                        if (role == 'admin') {
                            aksi = '<select class="form-select form-select-sm ubah-status" data-id="' +
                                item.id + '">' +
                                '<option ' + (item.status == 'Menunggu' ? 'selected' : '') +
                                '>Menunggu</option>' +
                                '<option ' + (item.status == 'Dikirim' ? 'selected' : '') +
                                '>Dikirim</option>' +
                                '<option ' + (item.status == 'Selesai' ? 'selected' : '') +
                                '>Selesai</option></select>';
                        } else {
                            aksi = '<button class="btn btn-sm btn-warning btn-edit" data-id="' + item
                                .id + '">Edit</button> ' +
                                '<button class="btn btn-sm btn-danger btn-hapus" data-id="' + item.id +
                                '">Hapus</button>';
                        }

                        html += '<tr><td>' + (i + 1) + '</td>' +
                            (role == 'admin' ? '<td>' + esc(item.user.name) + '</td>' : '') +
                            '<td>' + esc(item.titiksampah.nama_tps) + '</td><td>' + esc(item
                                .deskripsi) +
                            '</td>' +
                            '<td>' + foto + '</td><td>' + status + '</td><td class="text-nowrap">' +
                            aksi + '</td></tr>';
                    });
                    $('#tabel-laporan').html(html);
                }
            });
        }

        function resetForm() {
            $('#form-laporan')[0].reset();
            $('#id').val('');
            $('#judul-form').text('Buat laporan');
            $('#btn-simpan').text('Kirim');
            $('#btn-batal').addClass('d-none');
            $('.is-invalid').removeClass('is-invalid');
        }

        loadData();

        $('#form-laporan').submit(function(e) {
            e.preventDefault();
            $('.is-invalid').removeClass('is-invalid');

            var id = $('#id').val();
            var url = id ? '{{ url('laporan') }}/' + id : '{{ route('laporan.store') }}';
            var formData = new FormData(this);

            $('#btn-simpan').prop('disabled', true).html(
                '<span class="spinner-border spinner-border-sm"></span> Menyimpan...');

            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    tampilAlert(res.message, 'success');
                    resetForm();
                    loadData();
                },
                error: function(xhr) {
                    if (xhr.status == 422) {
                        $.each(xhr.responseJSON.errors, function(field, pesan) {
                            $('#' + field).addClass('is-invalid');
                            $('#error-' + field).text(pesan[0]);
                        });
                    } else {
                        tampilAlert('Terjadi kesalahan (' + xhr.status + ').', 'danger');
                    }
                },
                complete: function() {
                    $('#btn-simpan').prop('disabled', false).text($('#id').val() ? 'Update' : 'Kirim');
                }
            });
        });

        $(document).on('click', '.btn-edit', function() {
            var id = $(this).data('id');
            $.get('{{ url('laporan') }}/' + id, function(res) {
                $('#id').val(res.data.id);
                $('#user_id').val(res.data.user_id);
                $('#titik_sampah_id').val(res.data.titik_sampah_id);
                $('#volume_sampah').val(res.data.volume_sampah);
                $('#status_kondisi').val(res.data.status_kondisi);
                $('#deskripsi').val(res.data.deskripsi);
                $('#foto_bukti').val(res.data.foto_bukti);
                $('#judul-form').text('Edit laporan');
                $('#btn-simpan').text('Update');
                $('#btn-batal').removeClass('d-none');
            });
        });

        $('#btn-batal').click(function() {
            resetForm();
        });

        $(document).on('click', '.btn-hapus', function() {
            if (!confirm('Yakin hapus laporan ini?')) return;
            var id = $(this).data('id');
            $.ajax({
                url: '{{ url('laporan') }}/' + id,
                type: 'DELETE',
                success: function(res) {
                    tampilAlert(res.message, 'success');
                    loadData();
                }
            });
        });

        $(document).on('change', '.ubah-status', function() {
            $.ajax({
                url: '{{ url('laporan') }}/' + $(this).data('id') + '/status',
                type: 'PUT',
                data: {
                    status: $(this).val()
                },
                success: function(res) {
                    tampilAlert(res.message, 'success');
                    loadData();
                },
                error: function(xhr) {
                    tampilAlert('Gagal mengubah status (' + xhr.status + ').', 'danger');
                }
            });
        });
    </script>
@endpush
