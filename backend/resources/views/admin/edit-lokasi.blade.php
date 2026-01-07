@extends('layouts.admin')

@section('title', 'Edit Lokasi')

@section('content')

{{-- ====== TOPBAR ====== --}}
@include('layouts.topbar')

{{-- ====== KONTEN EDIT LOKASI ====== --}}
<div class="container-fluid p-0"><!-- hapus padding default supaya mepet -->

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Lokasi</h1>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Lokasi</h6>
        </div>
        <div class="card-body">
            <form id="editLokasiForm">

                <!-- Lemari -->
                <div class="form-group">
                    <label for="lemari">Lemari</label>
                    <input
                        type="text"
                        id="lemari"
                        class="form-control"

                    >
                </div>

                <!-- Loker -->
                <div class="form-group">
                    <label for="loker">Loker</label>
                    <input
                        type="text"
                        id="loker"
                        class="form-control"

                    >
                </div>

                <!-- Slot -->
                <div class="form-group">
                    <label for="slot">Slot</label>
                    <input
                        type="text"
                        id="slot"
                        class="form-control"

                    >
                </div>

                <button type="submit" class="btn btn-warning">
                    Simpan Perubahan
                </button>

            </form>
        </div>
    </div>

</div> {{-- end container-fluid --}}

@endsection

{{-- ====== JAVASCRIPT EDIT LOKASI ====== --}}
@push('js')
<script>
document.getElementById('editLokasiForm').addEventListener('submit', function (e) {
    e.preventDefault();

    const lemari = document.getElementById('lemari').value.trim();
    const loker  = document.getElementById('loker').value.trim();
    const slot   = document.getElementById('slot').value.trim();

    if (!lemari || !loker || !slot) {
        alert('Silakan lengkapi Lemari, Loker, dan Slot!');
        return;
    }

    alert(`Lokasi berhasil diperbarui:\n${lemari} / ${loker} / ${slot}`);

    // nanti bisa diganti:
    // axios.put(route, data)
    // atau form submit ke controller Laravel
});
</script>
@endpush
