<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview Email - Sistem Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-info text-white">
                        <h4 class="mb-0">Simulasi Email Terkirim</h4>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <strong>Catatan:</strong> Ini adalah simulasi email. Dalam lingkungan production, email ini akan dikirim ke inbox Anda.
                        </div>
                        
                        <div class="email-simulation border p-4 bg-white">
                            <h5>Reset Password Sistem Inventory</h5>
                            <hr>
                            <p><strong>Kepada:</strong> {{ $user['email'] }}</p>
                            <p><strong>Dari:</strong> system@inventory.com</p>
                            <hr>
                            
                            <p>Halo {{ $user['name'] }},</p>
                            <p>Kami menerima permintaan reset password untuk akun Anda. Klik tombol di bawah untuk membuat password baru:</p>
                            
                            <div class="text-center my-4">
                                <a href="{{ route('password.reset', $token) }}" class="btn btn-primary btn-lg">Reset Password Saya</a>
                            </div>
                            
                            <p>Link ini akan kedaluwarsa dalam 1 jam. Jika Anda tidak meminta reset password, abaikan email ini.</p>
                            <p>Terima kasih,<br>Tim Support Sistem Inventory</p>
                        </div>
                        
                        <div class="mt-4">
                            <p class="text-center">Klik tombol di bawah untuk melanjutkan proses reset password:</p>
                            <div class="text-center">
                                <a href="{{ route('password.reset', $token) }}" class="btn btn-success">Lanjutkan ke Reset Password</a>
                                <a href="{{ route('password.request') }}" class="btn btn-secondary">Kembali</a>
                            </div>
                            
                            <div class="mt-3 text-center">
                                <small class="text-muted">
                                    Token untuk testing: <code>{{ $token }}</code><br>
                                    Simpan token ini untuk keperluan testing.
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>