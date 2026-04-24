    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Daftar Jenis Barang</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-light">
        <nav class="navbar navbar-expand-lg bg-dark navbar-dark"> <div class="container-fluid">
        <a class="navbar-brand" href="#">Inventory</a>
        <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
        <div class="navbar-nav">
            <a class="nav-link" href="{{ url('/barang') }}">Barang</a>
            <a class="nav-link active" href="{{ url('/jenis') }}">Jenis</a>
        </div>
        </div>
    </div>
    </nav>
        <div class="container mt-5">
            <div class="card shadow">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Daftar Jenis Barang</h4>
                    <a href="{{ url('/jenis/create') }}" class="btn btn-sm btn-light">+ Tambah Data Jenis Barang</a>
                </div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID Jenis Barang</th>
                                <th>Nama Jenis</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($jenis as $item)
                                <tr>
                                    <td>{{ $item->id_jenis }}</td>
                                    <td>{{ $item->nama_jenis }}</td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ url('/jenis/' . $item->id_jenis . '/edit') }}" class="btn btn-sm btn-warning">Edit</a>

                                            <form action="{{ url('/jenis/' . $item->id_jenis) }}" method="POST" id="delete-form-{{ $item->id_jenis }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete('{{ $item->id_jenis }}')">Hapus</button>
                                            </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script>
        function confirmDelete(id_jenis) {
            Swal.fire({
                title: 'Yakin mau hapus?',
                text: "Aslina?!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Kalau user klik "Ya", jalankan form submit-nya
                    document.getElementById('delete-form-' + id_jenis).submit();
                }
            })
        }
    </script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>

