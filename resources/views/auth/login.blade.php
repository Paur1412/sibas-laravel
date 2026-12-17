<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - SIBAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body style="background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%); height: 100vh;" class="d-flex align-items-center justify-content-center">
    <div class="card shadow-lg border-0 p-4" style="width: 380px; border-radius: 16px;">
        <div class="text-center mb-4">
            <i class="bi bi-recycle text-success" style="font-size: 4rem;"></i>
            <h2 class="fw-bold text-success mb-0">SIBAS</h2>
            <small class="text-muted">Sistem Informasi Bank Sampah</small>
        </div>
        @if($errors->any())
            <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
        @endif
        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <input type="text" name="username" class="form-control form-control-lg" placeholder="Masukkan username" value="{{ old('username') }}" required>
            </div>
            <div class="mb-3">
                <input type="password" name="password" class="form-control form-control-lg" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn btn-success btn-lg w-100 fw-bold">LOGIN</button>
        </form>
        <p class="text-center text-muted mt-4 mb-0 fst-italic"><small>Bank Sampah, Lingkungan Lebih Bersih</small></p>
    </div>
</body>
</html>