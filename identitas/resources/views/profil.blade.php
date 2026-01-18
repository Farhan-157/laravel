<!DOCTYPE html>
<html>
<head>
    <title>Profil & Skill</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: sans-serif; background: #f4f7f6; padding: 20px; display: flex; justify-content: center; }
        .container { width: 850px; background: #fff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow: hidden; }
        .nav { background: #343a40; color: #fff; padding: 15px; display: flex; justify-content: space-between; }
        .section { padding: 30px; border-bottom: 1px solid #eee; }
        .prof-flex { display: flex; gap: 20px; align-items: center; }
        .img-circle { width: 120px; height: 120px; border-radius: 50%; border: 3px solid #007bff; }
        .input-box { background: #f8f9fa; padding: 15px; display: flex; gap: 10px; margin-bottom: 20px; border: 1px solid #ddd; }
        table { width: 100%; border-collapse: collapse; }
        table, th, td { border: 1px solid #dee2e6; padding: 10px; text-align: left; }
        th { background: #f8f9fa; }
        .btn-blue { background: #007bff; color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer; text-decoration: none; }
        .btn-red { background: #dc3545; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav">
            <span>Website Profil Mahasiswa</span>
            <button class="btn-blue">Profil Saya</button>
        </div>

        <div class="section">
            <h2>Profil Saya</h2>
            <div class="prof-flex">
                <img src="{{ asset('images/iden.jpeg') }}" class="img-circle">
                <div>
                    <h3 style="margin:0">Mohamad Bayu Saputra</h3>
                    <p>Mahasiswa Program Studi Ilmu Komputer Universitas Djuanda Semester 4.</p>
                </div>
            </div>
        </div>

        <div class="section">
            <h3><i class="fa fa-clipboard"></i> Daftar Skill</h3>
            <div class="input-box">
                <form action="/skill" method="POST" style="display:flex; width:100%; gap:10px">
                    @csrf
                    <input type="text" name="name" placeholder="Contoh: Laravel" style="flex:1; padding:8px" required>
                    <button type="submit" class="btn-blue">Tambah</button>
                </form>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Skill</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($skills as $index => $skill)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $skill->name }}</td>
                        <td>
                            <form action="/skill/{{ $skill->id }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-red">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <br>
            <a href="/" style="color: #666; text-decoration: none;"><i class="fa fa-arrow-left"></i> Kembali</a>
        </div>
    </div>
</body>
</html>