<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Jenis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-warning text-dark">
                        <h4 class="mb-0">Edit Data Jenis</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ url('/jenis/' . $item->id_jenis) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-3 form-group">
                                <label class="nama_jenis">Nama Jenis</label>
                                <input type="text" class="form-control" name="nama_jenis" value="{{ $item->nama_jenis }}" required>
                            </div>
                            <div class="d-flex justify-content-between">
                                <a href="/jenis" class="btn btn-secondary">Kembali</a>
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>