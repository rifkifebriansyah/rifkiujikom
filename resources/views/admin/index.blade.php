@extends('layouts.master')

@section('content')
<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-primary">Admin</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active">Admin</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- Main content -->
    <section class="content">
        <div class="container d-flex justify-content-center">
            <div class="card w-100 shadow" style="max-width: 900px; border-radius: 12px;">
                <!-- HEADER CARD -->
                <div class="card-header d-flex justify-content-between align-items-center bg-gradient-neon text-white"
                     style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
                    <h3 class="card-title mb-0">Data Penjualan</h3>
                    <a href="{{ route('penjualan.create') }}" class="btn btn-light btn-sm text-primary fw-bold shadow-sm">
                        Tambah Penjualan
                    </a>
                </div>
                <!-- CARD BODY -->
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover text-center mb-0">
                            <thead class="table-info">
                            <tr>
                                <th>No</th>
                                <th>Nama Admin</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th width="180px">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                                    <tr>
                                      @forelse ($admin as $u)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $u->nama_admin }}</td>
                                    <td>{{ $u->username }}</td>
                                    <td>{{ $u->email }}</td>
                                    <td>
                                        <a href="{{ route('admin.edit', $u->id) }}" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('admin.destroy', $u->id) }}"
                                            method="POST"
                                            style="display:inline;"
                                            onsubmit="return confirm('Yakin mau hapus data ini ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">Tidak ada data admin.</td>
                                </tr>
                                    </tr>
                                  @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<style>
    .table-hover tbody tr:hover {
        background-color: #b3e5fc;
    }

    .bg-gradient-neon {
        background: linear-gradient(90deg, #00f0ff 0%, #0077ff 100%);
    }

    .btn-light.text-primary:hover {
        background-color: #e0f7ff;
    }

    .table-info th {
        background-color: #4fc3f7;
        color: white;
    }
</style>
@endsection
