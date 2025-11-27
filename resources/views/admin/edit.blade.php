@extends('layouts.master')
@section('content')
                <div class="row page-titles">
                    <div class="col-md-6 col-8 align-self-center">
                        <h3 class="text-themecolor m-b-0 m-t-0">Dashboard</h3>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Home</a></li>
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ol>
                    </div>
                </div>
                <div class="row">
                <div class="col-sm-12">
                        <div class="card">
                            <div class="card-block">
                                <h4 class="card-title"></h4>
                                <h6 class="card-subtitle"> <code></code></h6>
                                <div class="table-responsive">
                                    <a class="btn btn-primary" href="{{ route('admin.create') }}">Tambah Data Admin</a>
                                    <table class="table" id="dataTable">
                                          <div class="card-body">
    <form action="{{ route('admin.update', $admin->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="" class="form-label">Nama Admin</label>
            <input type="text" class="form-control" name="nama_admin" id=""
                aria-describedby="helpId" placeholder="" value="{{ $admin->nama_admin }}" />
        </div>
            @error('nama_admin')
                <div class="alert alert-danger mt-2">{{ $message }}</div>
            @enderror

            <div class="mb-3">
            <label for="" class="form-label">Username</label>
            <input type="text" class="form-control" name="username" id=""
                aria-describedby="helpId" placeholder="" value="{{ $admin->username }}" />
        </div>
            @error('username')
                <div class="alert alert-danger mt-2">{{ $message }}</div>
            @enderror

            <div class="mb-3">
            <label for="" class="form-label">Password</label>
            <input type="password" class="form-control" name="password" id=""
                aria-describedby="helpId" placeholder="" value="{{old ('password')}}"/>
                </div>
            @error('password')
                <div class="alert alert-danger mt-2">{{ $message }}</div>
            @enderror

            <div class="mb-3">
            <label for="" class="form-label">Email</label>
            <input type="text" class="form-control" name="email" id=""
                aria-describedby="helpId" placeholder="" value="{{ $admin->email }}" />
                </div>
            @error('email')
                <div class="alert alert-danger mt-2">{{ $message }}</div>
            @enderror

            <button class="btn btn-primary" type="submit">Simpan</button>
        <a class="btn btn-warning" href="{{ route('admin.index') }}">Kembali ke Halaman Admin</a>
    </form>

                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
</div>
@endsection
