<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses Diblokir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%); min-height: 100vh; display: flex; align-items: center; }
        .card { border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4 col-sm-8 col-11">
            <div class="card p-4 text-center">
                <h1 class="display-1">locked</h1>
                <h3 class="text-danger">Akses Diblokir!</h3>
                <p class="text-muted">Anda telah salah memasukkan password sebanyak 3 kali. Program ditutup!</p>
                <a href="{{ route('login') }}" class="btn btn-danger w-100">Coba Lagi</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>