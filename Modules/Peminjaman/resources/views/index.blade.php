@extends('layouts.app')
@section('title', 'Peminjaman')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Peminjaman</h4>
    <button class="btn btn-primary" id="btnTambah">+ Tambah Peminjaman</button>
</div>

<div id="alert-area"></div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Peminjam</th>
                    <th>Judul Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                    <th>Bukti</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody id="tbody">
                <tr><td colspan="8" class="text-center text-muted py-4">Memuat data...</td></tr>
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Form --}}
<div class="modal fade" id="modalPeminjaman" tabindex="-1">
    <div class="modal-dialog">
        <form id="formPeminjaman" class="modal-content" enctype="multipart/form-data" novalidate>
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Tambah Peminjaman</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="peminjaman_id">

                <div class="mb-3">
                    <label class="form-label">Nama Peminjam</label>
                    <input type="text" name="nama_peminjam" id="nama_peminjam" class="form-control">
                    <div class="invalid-feedback" id="err-nama_peminjam"></div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Judul Buku</label>
                    <input type="text" name="judul_buku" id="judul_buku" class="form-control">
                    <div class="invalid-feedback" id="err-judul_buku"></div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tanggal Pinjam</label>
                    <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" class="form-control">
                    <div class="invalid-feedback" id="err-tanggal_pinjam"></div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tanggal Kembali</label>
                    <input type="date" name="tanggal_kembali" id="tanggal_kembali" class="form-control">
                    <div class="invalid-feedback" id="err-tanggal_kembali"></div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="Dipinjam">Dipinjam</option>
                        <option value="Dikembalikan">Dikembalikan</option>
                    </select>
                    <div class="invalid-feedback" id="err-status"></div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Bukti Peminjaman (jpg/png/pdf, maks 2 MB)</label>
                    <input type="file" name="bukti" id="bukti" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                    <div class="invalid-feedback" id="err-bukti"></div>
                    <div id="bukti-lama" class="form-text"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary" id="btnSimpan">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    const urlData  = "{{ route('peminjaman.data') }}";
    const urlStore = "{{ route('peminjaman.store') }}";
    const urlBase  = "{{ url('peminjaman') }}";
    const modal    = new bootstrap.Modal(document.getElementById('modalPeminjaman'));

    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    function esc(s) { return $('<div>').text(s ?? '').html(); }

    function flash(msg, type = 'success') {
        $('#alert-area').html(
            `<div class="alert alert-${type} alert-dismissible fade show">${esc(msg)}
             <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>`
        );
    }

    function clearErrors() {
        $('#formPeminjaman .is-invalid').removeClass('is-invalid');
        $('#formPeminjaman .invalid-feedback').text('');
    }

    function loadData() {
        $.getJSON(urlData, function (rows) {
            if (!rows.length) {
                $('#tbody').html('<tr><td colspan="8" class="text-center text-muted py-4">Belum ada data peminjaman.</td></tr>');
                return;
            }
            let html = '';
            rows.forEach(function (r, i) {
                const badge = r.status === 'Dipinjam' ? 'warning text-dark' : 'success';
                const bukti = r.bukti_url
                    ? `<a href="${esc(r.bukti_url)}" target="_blank">Lihat berkas</a>` : '-';
                html += `<tr>
                    <td>${i + 1}</td>
                    <td>${esc(r.nama_peminjam)}</td>
                    <td>${esc(r.judul_buku)}</td>
                    <td>${esc(r.tanggal_pinjam)}</td>
                    <td>${esc(r.tanggal_kembali || '-')}</td>
                    <td><span class="badge bg-${badge}">${esc(r.status)}</span></td>
                    <td>${bukti}</td>
                    <td>
                        <button class="btn btn-sm btn-warning btn-edit" data-id="${r.id}">Edit</button>
                        <button class="btn btn-sm btn-danger btn-hapus" data-id="${r.id}">Hapus</button>
                    </td>
                </tr>`;
            });
            $('#tbody').html(html);
        }).fail(function () {
            flash('Gagal memuat data.', 'danger');
        });
    }

    // Tambah
    $('#btnTambah').on('click', function () {
        clearErrors();
        $('#formPeminjaman')[0].reset();
        $('#peminjaman_id').val('');
        $('#bukti-lama').html('');
        $('#modalTitle').text('Tambah Peminjaman');
        modal.show();
    });

    // Edit (ambil data via AJAX)
    $('#tbody').on('click', '.btn-edit', function () {
        clearErrors();
        const id = $(this).data('id');
        $.getJSON(urlBase + '/' + id, function (p) {
            $('#formPeminjaman')[0].reset();
            $('#peminjaman_id').val(p.id);
            $('#nama_peminjam').val(p.nama_peminjam);
            $('#judul_buku').val(p.judul_buku);
            $('#tanggal_pinjam').val(p.tanggal_pinjam);
            $('#tanggal_kembali').val(p.tanggal_kembali);
            $('#status').val(p.status);
            $('#bukti-lama').html(p.bukti_url
                ? `Berkas saat ini: <a href="${esc(p.bukti_url)}" target="_blank">lihat</a>. Kosongkan jika tidak ingin mengganti.`
                : 'Belum ada berkas.');
            $('#modalTitle').text('Edit Peminjaman');
            modal.show();
        }).fail(function () {
            flash('Data tidak ditemukan.', 'danger');
        });
    });

    // Simpan (tambah / ubah)
    $('#formPeminjaman').on('submit', function (e) {
        e.preventDefault();
        clearErrors();

        const id = $('#peminjaman_id').val();
        const fd = new FormData(this);
        let url = urlStore;

        if (id) {
            url = urlBase + '/' + id;
            fd.append('_method', 'PUT');
        }

        $('#btnSimpan').prop('disabled', true);

        $.ajax({
            url: url,
            type: 'POST',
            data: fd,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function (res) {
                modal.hide();
                flash(res.message);
                loadData();
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    $.each(xhr.responseJSON.errors, function (field, msgs) {
                        $('#' + field).addClass('is-invalid');
                        $('#err-' + field).text(msgs[0]);
                    });
                } else {
                    flash((xhr.responseJSON && xhr.responseJSON.message) || 'Terjadi kesalahan.', 'danger');
                }
            },
            complete: function () {
                $('#btnSimpan').prop('disabled', false);
            }
        });
    });

    // Hapus
    $('#tbody').on('click', '.btn-hapus', function () {
        if (!confirm('Yakin hapus data peminjaman ini?')) return;
        const id = $(this).data('id');

        $.ajax({
            url: urlBase + '/' + id,
            type: 'POST',
            data: { _method: 'DELETE' },
            dataType: 'json',
            success: function (res) {
                flash(res.message);
                loadData();
            },
            error: function (xhr) {
                flash((xhr.responseJSON && xhr.responseJSON.message) || 'Gagal menghapus data.', 'danger');
            }
        });
    });

    loadData();
});
</script>
@endpush
