<!-- Content Wrapper -->
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1>Tambah Dosen</h1>
    </div>
  </section>

  <section class="content">
    <div class="card">
      <div class="card-body">
        <form method="post" action="#">
          <div class="form-group">
            <label>NIP</label>
            <input type="text" class="form-control" name="nip" required>
          </div>
          <div class="form-group">
            <label>Nama</label>
            <input type="text" class="form-control" name="nama" required>
          </div>
          <div class="form-group">
            <label>Bidang</label>
            <input type="text" class="form-control" name="bidang" required>
          </div>
          <button type="submit" class="btn btn-success">Simpan</button>
          <a href="index.php?page=dosen" class="btn btn-secondary">Batal</a>
        </form>
      </div>
    </div>
  </section>
</div>
