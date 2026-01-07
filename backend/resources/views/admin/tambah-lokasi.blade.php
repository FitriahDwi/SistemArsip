@extends('layouts.admin')

@section('title', 'Tambah Lokasi')

@section('content')

{{-- ====== TOPBAR ====== --}}
@include('layouts.topbar')

{{-- ====== KONTEN TAMBAH LOKASI ====== --}}
<div class="container-fluid p-0"><!-- hapus padding default supaya mepet -->

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tambah Lokasi</h1>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Tambah Lokasi</h6>
        </div>
        <div class="card-body">
            <form id="tambahLokasiForm">
                <!-- Lemari -->
                <div class="form-group">
                    <label for="lemari">Lemari</label>
                    <select id="lemari" class="form-control">
                        <option value="">-- Pilih Lemari --</option>
                    </select>
                </div>

                <!-- Loker -->
                <div class="form-group">
                    <label for="loker">Loker</label>
                    <select id="loker" class="form-control" disabled>
                        <option value="">-- Pilih Loker --</option>
                    </select>
                </div>

                <!-- Slot -->
                <div class="form-group">
                    <label for="slot">Slot</label>
                    <select id="slot" class="form-control" disabled>
                        <option value="">-- Pilih Slot --</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Lokasi
                </button>
            </form>
        </div>
    </div>

</div> {{-- end container-fluid --}}

@endsection

{{-- ====== JAVASCRIPT TAMBAH LOKASI ====== --}}
@push('js')
<script>
const lemariSelect = document.getElementById('lemari');
const lokerSelect = document.getElementById('loker');
const slotSelect = document.getElementById('slot');

// Generate Lemari A - N
const lemariList = [];
for (let i = 65; i <= 78; i++) { // A - N
    lemariList.push(String.fromCharCode(i));
}

lemariList.forEach(l => {
    lemariSelect.innerHTML += `<option value="${l}">Lemari ${l}</option>`;
});

// Saat Lemari dipilih
lemariSelect.addEventListener('change', function() {
    const lemari = this.value;
    lokerSelect.innerHTML = '<option value="">-- Pilih Loker --</option>';
    slotSelect.innerHTML = '<option value="">-- Pilih Slot --</option>';
    slotSelect.disabled = true;

    if (lemari === '') {
        lokerSelect.disabled = true;
        return;
    }

    // Generate Loker (A1 - A10, dst)
    for (let i = 1; i <= 10; i++) {
        lokerSelect.innerHTML += `<option value="${lemari}${i}">Loker ${lemari}${i}</option>`;
    }

    lokerSelect.disabled = false;
});

// Saat Loker dipilih
lokerSelect.addEventListener('change', function() {
    const loker = this.value;
    slotSelect.innerHTML = '<option value="">-- Pilih Slot --</option>';

    if (loker === '') {
        slotSelect.disabled = true;
        return;
    }

    // Generate Slot (A1-1 sampai A1-10)
    for (let i = 1; i <= 10; i++) {
        slotSelect.innerHTML += `<option value="${loker}-${i}">Slot ${loker}-${i}</option>`;
    }

    slotSelect.disabled = false;
});

// Optional: submit form
document.getElementById('tambahLokasiForm').addEventListener('submit', function(e){
    e.preventDefault();
    const lemari = lemariSelect.value;
    const loker = lokerSelect.value;
    const slot = slotSelect.value;

    if(!lemari || !loker || !slot){
        alert('Silakan pilih Lemari, Loker, dan Slot!');
        return;
    }

    alert(`Lokasi berhasil disimpan: ${lemari} / ${loker} / ${slot}`);
    // Di sini bisa ditambahkan ajax POST ke route Laravel
});
</script>
@endpush
