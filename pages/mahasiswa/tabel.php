<!-- Content Wrapper -->
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2 align-items-center">
        <div class="col-sm-6">
          <h1 class="mb-0">Data Mahasiswa</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right mb-0">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active">Mahasiswa</li>
          </ol>
        </div>
      </div>
      <div class="row mt-2 align-items-center">
        <div class="col-md-8">
          <form class="form-inline" method="get" action="index.php">
            <input type="hidden" name="page" value="mahasiswa">
            <input type="text" name="search" class="form-control mr-2" style="width: 200px;" placeholder="Cari Mahasiswa..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
            <button type="submit" class="btn btn-secondary btn-sm">Cari</button>
          </form>
        </div>
        <div class="col-md-4 text-md-right mt-2 mt-md-0">
          <a href="index.php?page=mahasiswa&action=tambah" class="btn btn-primary btn-sm">+ Tambah Mahasiswa</a>
        </div>
      </div>
      <?php if (isset($_GET['search']) && $_GET['search'] !== ''): ?>
        <div class="row mt-3">
          <div class="col-12">
            <div class="alert alert-info py-2 px-3 mb-0">
              Menampilkan hasil pencarian untuk: <strong><?php echo htmlspecialchars($_GET['search']); ?></strong>
              <a href="index.php?page=mahasiswa" class="close">&times;</a>
            </div>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <section class="content">
    <div class="card">
      <div class="card-body table-responsive">
        <table class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>NIM</th>
              <th>Nama</th>
              <th>Jurusan</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>123456</td>
              <td>Asep</td>
              <td>Informatika</td>
              <td>
                <a href="index.php?page=mahasiswa&action=edit&id=123456" class="btn btn-warning btn-sm">Edit</a>
              </td>
            </tr>
            <!-- Tambahkan data dinamis -->
          </tbody>
        </table>
      </div>
    </div>
  </section>
</div>
