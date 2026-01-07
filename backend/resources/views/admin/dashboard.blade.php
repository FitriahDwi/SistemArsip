@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

{{-- ====== TOPBAR ====== --}}
@include('layouts.topbar')

{{-- ====== KONTEN DASHBOARD ====== --}}
<div class="container-fluid p-0"><!-- hapus padding default supaya mepet -->

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
    </div>

    <!-- Content Row -->
            <div class="row">
              <!-- Info Card -->
              <div class="col-xl-3 col-md-6 mb-4">
                <div class="card bg-info text-white shadow h-100 py-2">
                  <div class="card-body">
                    <div
                      class="text-xs font-weight-bold text-white text-uppercase mb-1"
                    >
                      Jumlah Arsip Keseluruhan
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-white">1200</div>
                  </div>
                </div>
              </div>

              <!-- Success Card -->
              <div class="col-xl-3 col-md-6 mb-4">
                <div class="card bg-success text-white shadow h-100 py-2">
                  <div class="card-body">
                    <div
                      class="text-xs font-weight-bold text-white text-uppercase mb-1"
                    >
                      Arsip Diterima (Week)
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-white">500</div>
                  </div>
                </div>
              </div>

              <!-- Warning Card -->
              <div class="col-xl-3 col-md-6 mb-4">
                <div class="card bg-warning text-white shadow h-100 py-2">
                  <div class="card-body">
                    <div
                      class="text-xs font-weight-bold text-white text-uppercase mb-1"
                    >
                      Arsip KANIM
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-white">700</div>
                  </div>
                </div>
              </div>

              <!-- Secondary Card -->
              <div class="col-xl-3 col-md-6 mb-4">
                <div class="card bg-secondary text-white shadow h-100 py-2">
                  <div class="card-body">
                    <div
                      class="text-xs font-weight-bold text-white text-uppercase mb-1"
                    >
                      Arsip ULP
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-white">500</div>
                  </div>
                </div>
              </div>
            </div>
            <!-- End Content Row -->

    {{-- Form Cek Permohonan --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Cek Permohonan</h6>
        </div>
        <div class="card-body">
            <form id="cekPermohonanForm">
                <div class="row mb-3">
                    <div class="col-md-3">
                        <input type="text" class="form-control" id="nomorPermohonan" placeholder="Nomor Permohonan">
                    </div>
                    <div class="col-md-3">
                        <input type="text" class="form-control" id="nomorPaspor" placeholder="Nomor Paspor">
                    </div>
                    <div class="col-md-3">
                        <input type="text" class="form-control" id="namaPemohon" placeholder="Nama Pemohon">
                    </div>
                    <div class="col-md-3">
                        <input type="date" class="form-control" id="tglLahir">
                    </div>
                </div>
                <button type="button" class="btn btn-primary" onclick="cekPermohonan()">
                    CEK PERMOHONAN
                </button>
            </form>
        </div>
    </div>

    {{-- Tabel Hasil --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Hasil Cek Permohonan</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Nomor Permohonan</th>
                            <th>Nomor Paspor</th>
                            <th>Nama Pemohon</th>
                            <th>Tanggal Lahir</th>
                            <th>Alur / Lokasi</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody id="tabelBody"></tbody>
                </table>
            </div>
        </div>
    </div>

</div> {{-- end container-fluid --}}

@endsection


{{-- ====== JAVASCRIPT ASLI KAMU (TETAP ADA) ====== --}}
@push('js')
<script>
const dataPermohonan = [
    { nomorPermohonan: "10811170009234567", nomorPaspor: "6412347", namaPemohon: "Steve William Anderson", tglLahir: "2003-03-12", alur: "PENYERAHAN" },
    { nomorPermohonan: "10811170009234568", nomorPaspor: "6412348", namaPemohon: "Anna Maria Johnson", tglLahir: "2001-07-05", alur: "SELESAI" },
    { nomorPermohonan: "10811170009234569", nomorPaspor: "6412349", namaPemohon: "Michael Scott", tglLahir: "1999-11-15", alur: "WAWANCARA" }
];

const peminjamOptions = ["DOKLAN","TIKIM","ARSIP","TU","INTELDAKIM","PEMOHON"];

function cekPermohonan() {
    const nomorPermohonanInput = document.getElementById("nomorPermohonan").value.toLowerCase();
    const nomorPasporInput = document.getElementById("nomorPaspor").value.toLowerCase();
    const namaPemohonInput = document.getElementById("namaPemohon").value.toLowerCase();
    const tglLahirInput = document.getElementById("tglLahir").value;

    const hasil = dataPermohonan.filter(item =>
        (nomorPermohonanInput === "" || item.nomorPermohonan.toLowerCase().includes(nomorPermohonanInput)) &&
        (nomorPasporInput === "" || item.nomorPaspor.toLowerCase().includes(nomorPasporInput)) &&
        (namaPemohonInput === "" || item.namaPemohon.toLowerCase().includes(namaPemohonInput)) &&
        (tglLahirInput === "" || item.tglLahir === tglLahirInput)
    );

    const tbody = document.getElementById("tabelBody");
    tbody.innerHTML = "";

    hasil.forEach(item => {
        let statusValue = item.status || (item.alur === "SELESAI" ? "Selesai" : "Dalam Proses");
        let keteranganValue = item.keterangan || "-";

        let keteranganHTML = "-";
        if(item.alur === "SELESAI" && statusValue === "Dipinjam") {
            const tanggalValue = keteranganValue.includes(" ") ? keteranganValue.split(" ")[1] : "2025-03-12";
            const selectedPeminjam = keteranganValue.includes(" ") ? keteranganValue.split(" ")[0] : peminjamOptions[0];
            const peminjamOptionsHTML = peminjamOptions.map(opt =>
                `<option value="${opt}" ${opt===selectedPeminjam?"selected":""}>${opt}</option>`
            ).join("");

            keteranganHTML = `
                <div class="d-flex">
                    <select class="form-control mr-2" onchange="ubahKeteranganPeminjam('${item.nomorPermohonan}', this.value)">
                        ${peminjamOptionsHTML}
                    </select>
                    <input type="date" class="form-control" value="${tanggalValue}"
                        onchange="ubahTanggalPeminjam('${item.nomorPermohonan}', this.value)">
                </div>
            `;
        }

        tbody.innerHTML += `
            <tr>
                <td>${item.nomorPermohonan}</td>
                <td>${item.nomorPaspor}</td>
                <td>${item.namaPemohon}</td>
                <td>${item.tglLahir}</td>
                <td>${item.alur}</td>
                <td>
                    ${item.alur === "SELESAI" ? `
                        <select class="form-control" onchange="ubahStatus('${item.nomorPermohonan}', this.value)">
                            <option value="Selesai" ${statusValue==="Selesai"?"selected":""}>Selesai</option>
                            <option value="Dipinjam" ${statusValue==="Dipinjam"?"selected":""}>Dipinjam</option>
                            <option value="Dimusnahkan" ${statusValue==="Dimusnahkan"?"selected":""}>Dimusnahkan</option>
                        </select>` : statusValue}
                </td>
                <td>${keteranganHTML}</td>
            </tr>
        `;
    });
}

function ubahStatus(nomorPermohonan, value){
    const item = dataPermohonan.find(d => d.nomorPermohonan === nomorPermohonan);
    item.status = value;
    if(value !== "Dipinjam") item.keterangan = "-";
    cekPermohonan();
}

function ubahKeteranganPeminjam(nomorPermohonan, peminjam){
    const item = dataPermohonan.find(d => d.nomorPermohonan === nomorPermohonan);
    const tanggal = item.keterangan?.split(" ")[1] || "2025-03-12";
    item.keterangan = `${peminjam} ${tanggal}`;
}

function ubahTanggalPeminjam(nomorPermohonan, tanggal){
    const item = dataPermohonan.find(d => d.nomorPermohonan === nomorPermohonan);
    const peminjam = item.keterangan?.split(" ")[0] || peminjamOptions[0];
    item.keterangan = `${peminjam} ${tanggal}`;
}
</script>
@endpush
