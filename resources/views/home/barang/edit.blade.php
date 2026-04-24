<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark">
                        <h4 class="mb-0">Edit Barang</h4>
                    </div>
                    <div class="card-body">
                        <form action="/barang/{{ $item->id }}" method="POST">
                            @csrf
                            @method('PUT') 
                            
                            <div class="mb-3">
                                <label class="form-label">Nama Barang</label>
                                <input type="text" name="nama_barang" class="form-control" value="{{ $item->nama_barang }}">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Id Jenis Barang</label>
                                <select class="form-select" name="id_jenis" required>
                                    @foreach($id_jenis as $ij)
                                        <option value="{{ $ij->id_jenis }}" {{ ($item->id_jenis ?? '') == $ij->id_jenis ? 'selected' : '' }}>
                                            {{ $ij->id_jenis }} ({{ $ij->nama_jenis }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Harga</label>
                                <input type="number" name="harga" class="form-control" value="{{ $item->harga }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Stok</label>
                                <input type="number" name="stok" class="form-control" value="{{ $item->stok }}">
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="/barang" class="btn btn-secondary">Kembali</a>
                                <button type="submit" class="btn btn-primary">Update Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</html>