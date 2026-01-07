@extends('layouts.admin')

@section('title', 'Penyimpanan Berkas')

@section('content')

@include('layouts.topbar')

{{-- ====== PAGE HEADING ====== --}}
<h1 class="h3 mb-2 text-gray-800">Penyimpanan Berkas</h1>

{{-- ====== TABEL PENYIMPANAN BERKAS ====== --}}
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Tabel Penyimpanan Berkas</h6>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Nomor Permohonan</th>
                        <th>Nama Pemohon</th>
                        <th>Tgl Lahir</th>
                        <th>No Paspor</th>
                        <th>Alur / Lokasi</th>
                        <th>Lemari</th>
                        <th>Loker</th>
                        <th>Slot</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    {{-- DATA AKAN DIISI DARI DATABASE / API --}}
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

{{-- ====== JAVASCRIPT (TIDAK DIHAPUS) ====== --}}
@push('js')
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="vendor/jquery-easing/jquery.easing.min.js"></script>

<script src="js/sb-admin-2.min.js"></script>

<script src="vendor/datatables/jquery.dataTables.min.js"></script>
<script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

<script src="js/demo/datatables-demo.js"></script>
@endpush
