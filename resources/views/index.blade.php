<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Halaman Mahasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="p-4">
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Navbar</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse  " id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Link</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Dropdown
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Action</a></li>
            <li><a class="dropdown-item" href="#">Another action</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#">Something else here</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link disabled" aria-disabled="true">Disabled</a>
        </li>
      </ul>
      <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>
    </div>
  </div>
</nav>

<div class="container">
    <h2 class="mb-4">Halaman Mahasiswa</h2>

    <div class="row">
      <div class="col-md-6">
        <h4>Data Mahasiswa</h4>
        <table class="table table-dark" id="tabelMahasiswa">
          <thead>
            <tr>
              <th>No</th>
              <th>NIM</th>
              <th>Nama</th>
            </tr>
          </thead>
          <tbody>
  @foreach ($mahasiswa as $index => $mhs)
    <tr>
      <td>{{ $index + 1 }}</td>
      <td>{{ $mhs->nim }}</td>
      <td>{{ $mhs->nama }}</td>
    </tr>
  @endforeach
</tbody>
        </table>
      </div>

      <div class="col-md-6">
        <h4>Form Tambah Mahasiswa</h4>
        <form id="formMahasiswa">
          @csrf
          <div class="mb-3">
            <label for="nim" class="form-label">NIM</label>
            <input type="text" class="form-control" id="nim" name="nim" required>
          </div>
          <div class="mb-3">
            <label for="nama" class="form-label">Nama Mahasiswa</label>
            <input type="text" class="form-control" id="nama" name="nama" required>
          </div>
          <button type="submit" class="btn btn-primary w-100">Simpan</button>
        </form>
      </div>
    </div>
  </div>

  <script>
  $(document).ready(function() {
    $('#formMahasiswa').submit(function(e) {
      e.preventDefault();

      $.ajax({
        url: "{{ route('mahasiswa.store') }}",
        type: "POST",
        data: {
          _token: $('input[name=_token]').val(),
          nim: $('#nim').val(),
          nama: $('#nama').val()
        },
        success: function(response) {
          let no = $('#tabelMahasiswa tbody tr').length + 1;
          $('#tabelMahasiswa tbody').append(`
            <tr>
              <td>${no}</td>
              <td>${response.nim}</td>
              <td>${response.nama}</td>
            </tr>
          `);

          $('#formMahasiswa')[0].reset(); // reset form
        },
        error: function(xhr) {
          alert("Gagal menambahkan data! Pastikan NIM unik dan semua field diisi.");
        }
      });
    });
  });
  </script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>