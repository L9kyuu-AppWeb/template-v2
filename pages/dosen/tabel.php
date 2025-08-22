<!-- Content Wrapper -->
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2 align-items-center">
        <div class="col-sm-6">
          <h1 class="mb-0">Data Dosen</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right mb-0">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active">Dosen</li>
          </ol>
        </div>
      </div>
      <div class="row mt-2 align-items-center">
        <div class="col-md-8">
          <form class="form-inline" method="get" action="index.php">
            <input type="hidden" name="page" value="dosen">
            <input type="text" name="search" class="form-control mr-2" style="width: 200px;" placeholder="Cari Dosen..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
            <button type="submit" class="btn btn-secondary btn-sm">Cari</button>
          </form>
        </div>
        <div class="col-md-4 text-md-right mt-2 mt-md-0">
          <a href="index.php?page=dosen&action=tambah" class="btn btn-primary btn-sm">+ Tambah Dosen</a>
        </div>
      </div>
      <?php if (isset($_GET['search']) && $_GET['search'] !== ''): ?>
        <div class="row mt-3">
          <div class="col-12">
            <div class="alert alert-info py-2 px-3 mb-0">
              Menampilkan hasil pencarian untuk: <strong><?php echo htmlspecialchars($_GET['search']); ?></strong>
              <a href="index.php?page=dosen" class="close">&times;</a>
            </div>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <!-- Card Item 1 -->
        <div class="col-md-6 col-lg-4 mb-4">
          <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <h5 class="card-title mb-2">Budi Santoso</h5>
                  <span class="badge bg-primary mb-2">TI</span>
                  <p class="card-text mb-1"><strong>NIP:</strong> 987654</p>
                  <p class="card-text text-muted mb-0">Email: budi@univ.ac.id</p>
                </div>
                <div>
                  <a href="index.php?page=dosen&action=edit&id=987654" class="btn btn-sm btn-warning" title="Edit">
                    <i class="fas fa-edit"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- Card Item 2 -->
        <div class="col-md-6 col-lg-4 mb-4">
          <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <h5 class="card-title mb-2">Siti Aminah</h5>
                  <span class="badge bg-success mb-2">Matematika</span>
                  <p class="card-text mb-1"><strong>NIP:</strong> 123456</p>
                  <p class="card-text text-muted mb-0">Email: siti@univ.ac.id</p>
                </div>
                <div>
                  <a href="index.php?page=dosen&action=edit&id=123456" class="btn btn-sm btn-warning" title="Edit">
                    <i class="fas fa-edit"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- Card Item 3 -->
        <div class="col-md-6 col-lg-4 mb-4">
          <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <h5 class="card-title mb-2">Agus Prasetyo</h5>
                  <span class="badge bg-info mb-2">Fisika</span>
                  <p class="card-text mb-1"><strong>NIP:</strong> 654321</p>
                  <p class="card-text text-muted mb-0">Email: agus@univ.ac.id</p>
                </div>
                <div>
                  <a href="index.php?page=dosen&action=edit&id=654321" class="btn btn-sm btn-warning" title="Edit">
                    <i class="fas fa-edit"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- Card Item 4 -->
        <div class="col-md-6 col-lg-4 mb-4">
          <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <h5 class="card-title mb-2">Dewi Lestari</h5>
                  <span class="badge bg-danger mb-2">Kimia</span>
                  <p class="card-text mb-1"><strong>NIP:</strong> 789012</p>
                  <p class="card-text text-muted mb-0">Email: dewi@univ.ac.id</p>
                </div>
                <div>
                  <a href="index.php?page=dosen&action=edit&id=789012" class="btn btn-sm btn-warning" title="Edit">
                    <i class="fas fa-edit"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- End Card Items -->
      </div>
    </div>
  </section>
</div>
