<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Mahasiswa</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* BACKGROUND SEPERTI DI GAMBAR */
        body { 
            background: #1c5894; /* Abu-abu terang */
            background-image: linear-gradient(135deg, #e7514e 25%, #3584d2 100%);
            background-attachment: fixed;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0; 
            padding: 40px 20px; 
        }

        .container { 
            max-width: 950px; 
            margin: auto; 
            background: white; 
            border-radius: 12px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
            overflow: hidden; 
        }

        /* Navbar & Header */
        .navbar { background: #212529; color: white; padding: 15px 25px; display: flex; justify-content: space-between; align-items: center; }
        .navbar span { font-weight: bold; }
        .btn-top { background: #007bff; color: white; border: none; padding: 8px 18px; border-radius: 6px; text-decoration: none; font-size: 14px; }

        /* Profile Section */
        .content-section { padding: 40px; }
        .profile-flex { display: flex; gap: 40px; align-items: center; border-bottom: 1px solid #074078; padding-bottom: 40px; margin-bottom: 30px; }
        .profile-img { width: 180px; height: 180px; border-radius: 50%; border: 4px solid #007bff; object-fit: cover; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        
        .profile-info h1 { margin: 0; font-size: 28px; color: #333; }
        .profile-info p { color: #666; font-size: 16px; margin: 10px 0; }
        .profile-info ul { list-style: none; padding: 0; color: #555; }
        .profile-info ul li { margin-bottom: 5px; }

        /* Social Links */
        .social-links { margin-top: 20px; display: flex; flex-direction: column; gap: 10px; }
        .social-item { display: flex; align-items: center; gap: 10px; text-decoration: none; font-size: 14px; font-weight: 500; }
        .wa-link { color: #25d366; }
        .ig-link { color: #e4405f; }

        /* Skill Section (Backend) */
        h3 { color: #333; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        .input-box { display: flex; gap: 10px; margin-bottom: 25px; }
        .input-box input { flex: 1; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; }
        .btn-add { background: #007bff; color: white; border: none; padding: 0 25px; border-radius: 6px; cursor: pointer; font-weight: bold; }

        table { width: 100%; border-collapse: collapse; background: #fff; }
        table th { background: #f8f9fa; border: 1px solid #dee2e6; padding: 15px; text-align: left; color: #495057; }
        table td { border: 1px solid #dee2e6; padding: 15px; color: #666; }
        .btn-delete { background: #dc3545; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; }
        
        .footer { margin-top: 30px; display: flex; justify-content: space-between; align-items: center; }
        .btn-back { color: #6c757d; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>

<div class="container">
    <div class="navbar">
        <span>profil mahasiswa</span>
        <a href="#" class="btn-top">Profil Saya</a>
    </div>

    <div class="content-section">
        <div class="profile-flex">
            <img src="{{ asset('images/iden.jpeg') }}" class="profile-img">
            <div class="profile-info">
                <h1>muhamad abdullah farhan</h1>
                <p>Mahasiswa Program Studi Ilmu Komputer Universitas Djuanda.</p>
                <ul>
                    <li><i class="fas fa-university"></i> <strong>Kampus:</strong> Universitas Djuanda</li>
                    <li><i class="fas fa-graduation-cap"></i> <strong>Program Studi:</strong> Ilmu Komputer</li>
                    <li><i class="fas fa-calendar-alt"></i> <strong>Semester:</strong> 1</li>
                </ul>
                
                <div class="social-links">
                    <a href="https://wa.me/6285782504478" target="_blank" class="social-item wa-link">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" width="20"> WhatsApp: 085782504478
                    </a>
                    <a href="https://instagram.com/m.abdullah__farhan" target="_blank" class="social-item ig-link">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/e/e7/Instagram_logo_2016.svg" width="20"> Instagram: @m.abdullah__farhan
                    </a>
                </div>
            </div>
        </div>

        <h3><i class="fas fa-tasks"></i> Daftar Skill</h3>
        
        <form action="/skill" method="POST" class="input-box">
            @csrf
            <input type="text" name="name" placeholder="Masukkan Skill Baru..." required>
            <button type="submit" class="btn-add">Tambah</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Nama Skill</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($skills as $index => $skill)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $skill->name }}</td>
                    <td>
                        <form action="/skill/{{ $skill->id }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="footer">
            <a href="/" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali ke Profil</a>
        </div>
    </div>
</div>

</body>
</html>