<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reset Password - Inventory Telkomsel</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #e10000 0%, #b30000 100%); color: white; padding: 20px; text-align: center; }
        .content { background: #f9f9f9; padding: 20px; }
        .button { display: inline-block; padding: 12px 24px; background: #e10000; color: white; text-decoration: none; border-radius: 5px; }
        .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Inventory Telkomsel</h1>
            <h2>Reset Password</h2>
        </div>
        
        <div class="content">
            <p>Halo <strong>{{ $user->name }}</strong>,</p>
            
            <p>Kami menerima permintaan reset password untuk akun Anda.</p>
            
            <p>Silakan klik tombol di bawah ini untuk reset password:</p>
            
            <p style="text-align: center;">
                <a href="{{ url('reset-password/'.$token) }}" class="button">
                    Reset Password
                </a>
            </p>
            
            <p>Atau copy link berikut ke browser Anda:</p>
            <p><code>{{ url('reset-password/'.$token) }}</code></p>
            
            <p><strong>Link ini berlaku 1 jam.</strong> Jika Anda tidak meminta reset password, abaikan email ini.</p>
        </div>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} Inventory Telkomsel. All rights reserved.</p>
        </div>
    </div>
</body>
</html>