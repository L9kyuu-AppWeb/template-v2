<!-- Content Wrapper -->
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1>Edit Dosen</h1>
    </div>
  </section>

  <section class="content">
    <div class="card">
      <div class="card-body">
        <form method="post" action="#">
          <div class="form-group">
            <label>NIP</label>
            <input type="text" class="form-control" name="nip" value="987654" readonly>
          </div>
          <div class="form-group">
            <label>Nama</label>
            <input type="text" class="form-control" name="nama" value="Budi">
          </div>
          <div class="form-group">
            <label>Bidang</label>
            <input type="text" class="form-control" name="bidang" value="TI">
          </div>
          <button type="submit" class="btn btn-primary">Update</button>
          <a href="index.php?page=dosen" class="btn btn-secondary">Batal</a>
        </form>
      </div>
    </div>
  </section>
</div>
