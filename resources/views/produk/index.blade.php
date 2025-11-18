@extends('layouts.master')
@section('title', 'Aplikasi Toko Buku')
@section('content')
<br>
<div class = "container">
    <h4>Data Produk</h4>
    <!-- Tombol Data Barang -->
    <div class="d-flex align-items-center gap-2">
        <button class = "btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambahProduk">
            + Tambah Data
        </button>
        <a href="{{ route('produk.excel') }}" class="btn btn-primary">Excel</a>
        <a href="{{ route('produk.pdf') }}" class="btn btn-danger" target="_blank">PDF</a>
        <a href="{{ route('produk.chart') }}" class="btn btn-secondary pull-right">Chart</a>
    </div>
    <table class="table table-bordered table-striped" id="tabel-produk">
        <thead>
            <tr>
                <th style="width:1%">No.</th>
                <th style="width:5%">Kode Produk</th>
                <th style="width:5%">Nama Produk</th>
                <th style="width:5%">Kategori</th>
                <th style="width:5%">Harga</th>
                <th style="width:5%">Stok</th>
                <th style="width:5%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($dataProduk as $data)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $data->id }}</td>
                <td>{{ $data->nama_produk }}</td>
                <td>{{ $data->kategori->nama_kategori }}</td>
                <td>{{ number_format($data->harga, 0, ',', '.') }}</td>
                <td>{{ $data->stock }}</td>
                <td>
                    <button class="btn btn-warning btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#modalEditProduk{{ $data -> id}}">
                        Ubah
                    </button>
                    <button class="btn btn-danger btn-sm" data-bs-toggle = "modal"
                    data-bs-target = "#modalHapusProduk{{ $data -> id }}">Hapus</button>
                </td>
            </tr>
            @include('produk.edit', ['data' => $data, 'kategori' => $kategori])
            @include('produk.delete', ['data' => $data])
            @endforeach
        </tbody>
    </table>
</div>

@include('produk.create')

@stop

@push('scripts')
<script>
    $(function() {
        $('#tabel-produk').DataTable();
    });
</script>
@endpush