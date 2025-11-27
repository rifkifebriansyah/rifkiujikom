@extends('layouts.master')
@section('content')
<div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 fw-bold text-dark">Dashboard</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
              <li class="breadcrumb-item active">Dashboard</li>
            </ol>
          </div>
        </div>
      </div>
    </div>
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-3 col-6">
            <div class="small-box bg-neon shadow-lg">
              <div class="inner">
                <h3>{{ $totalPenjualan }}</h3>
                <p>Penjualan</p>
              </div>
              <div class="icon">
                <i class="ion ion-bag"></i>
              </div>
              <a href="{{ route('penjualan.index') }}" class="small-box-footer text-white">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <div class="col-lg-3 col-6">
            <div class="small-box bg-neon-gradient shadow-lg">
              <div class="inner">
                <h3>{{ $ratePenjualan }}<sup style="font-size: 20px">%</sup></h3>
                <p>Rate Penjualan</p>
              </div>
              <div class="icon">
                <i class="ion ion-stats-bars"></i>
              </div>
              <a href="{{ route('produk.index') }}" class="small-box-footer text-white">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <div class="col-lg-3 col-6">
            <div class="small-box bg-neon-light shadow-lg">
              <div class="inner">
                <h3>{{ $totalProduk }}</h3>
                <p>Produk</p>
              </div>
              <div class="icon">
                <i class="ion ion-pricetag"></i>
              </div>
              <a href="{{ route('produk.create') }}" class="small-box-footer text-white">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <div class="col-lg-3 col-6">
            <div class="small-box bg-neon-dark shadow-lg">
              <div class="inner">
                <h3>{{ $totalPelanggan }}</h3>
                <p>Pelanggan</p>
              </div>
              <div class="icon">
                <i class="ion ion-person"></i>
              </div>
              <a href="{{ route('pelanggan.index') }}" class="small-box-footer text-white">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
        </div>
        <div class="row mt-4">
          <div class="col-12">
            <div class="card shadow-lg rounded-3 card-glow">
              <div class="card-header bg-neon text-white">
                <h3 class="card-title fw-bold">Progress Overview</h3>
              </div>
              <div class="card-body table-responsive p-0">
                <table class="table table-hover table-modern text-center mb-0">
                  <thead>
                    <tr>
                      <th>No</th>
                      <th>Task</th>
                      <th>Progress</th>
                      <th>Status</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>1</td>
                      <td>Penjualan Bulan Ini</td>
                      <td>
                        <div class="progress neon-progress">
                          <div class="progress-bar bg-neon" style="width: 55%"></div>
                        </div>
                      </td>
                      <td><span class="badge bg-neon">On Track</span></td>
                    </tr>
                    <tr>
                      <td>2</td>
                      <td>Rate Penjualan</td>
                      <td>
                        <div class="progress neon-progress">
                          <div class="progress-bar bg-neon" style="width: 70%"></div>
                        </div>
                      </td>
                      <td><span class="badge bg-neon">Good</span></td>
                    </tr>
                    <tr>
                      <td>3</td>
                      <td>Produk Terjual</td>
                      <td>
                        <div class="progress neon-progress">
                          <div class="progress-bar bg-neon" style="width: 30%"></div>
                        </div>
                      </td>
                      <td><span class="badge bg-neon">Low</span></td>
                    </tr>
                    <tr>
                      <td>4</td>
                      <td>Pelanggan Baru</td>
                      <td>
                        <div class="progress neon-progress">
                          <div class="progress-bar bg-neon" style="width: 90%"></div>
                        </div>
                      </td>
                      <td><span class="badge bg-neon">Excellent</span></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
</div>
<style>
.small-box {
    border-radius: 1rem;
    color: #fff;
    padding: 20px;
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
}
.small-box .inner h3 {
    font-size: 2rem;
    font-weight: 700;
}
.small-box .icon {
    position: absolute;
    top: 10px;
    right: 10px;
    font-size: 60px;
    opacity: 0.2;
    transition: all 0.3s ease;
}
.small-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,212,255,0.4);
}
.small-box-footer {
    display: inline-block;
    margin-top: 10px;
    font-weight: 600;
}
.bg-neon { background-color: #00d4ff !important; }

.bg-neon-gradient { background: linear-gradient(90deg, #00d4ff, #1ecaff) !important; }

.bg-neon-light { background-color: #1ecaff !important; }

.bg-neon-dark { background-color: #00fff2 !important; }

.card-glow { background-color: #ffffff; border-radius: 1rem; transition: all 0.3s ease; box-shadow: 0 8px 20px rgba(0,212,255,0.2); }

.card-glow:hover { box-shadow: 0 15px 40px rgba(0,212,255,0.4); transform: translateY(-5px); }

.card-header.bg-neon { background: linear-gradient(90deg, #00d4ff, #1ecaff); color: #fff; }

.table-modern { width: 100%; border-collapse: separate; border-spacing: 0; }

.table-modern thead tr { background: #e0f7ff; color: #0052d4; font-weight: 600; }

.table-modern tbody tr { transition: all 0.3s ease; cursor: pointer; }

.table-modern tbody tr:hover { background: #c0f0ff; transform: scale(1.01); }

.progress.neon-progress { height: 10px; background: #e0f7ff; border-radius: 5px; overflow: hidden; }

.progress-bar.bg-neon { background-color: #00d4ff; transition: width 1s ease-in-out; border-radius: 5px; }

.badge.bg-neon { background-color: #00d4ff; color: #fff; padding: 5px 10px; border-radius: 10px; }

.small-box .icon:hover { opacity: 0.4; transform: scale(1.1); transition: 0.3s; }
</style>

<script>
document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll('.progress-bar').forEach(bar => {
        let width = bar.style.width;
        bar.style.width = '0';
        setTimeout(() => { bar.style.width = width; }, 200);
    });
});
</script>
@endsection
