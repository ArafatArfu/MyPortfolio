<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Reset Code - MyPortfolio</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .verify-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            padding: 40px;
            width: 100%;
            max-width: 420px;
        }
        .verify-logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .verify-logo i {
            font-size: 50px;
            color: #667eea;
        }
        .form-control {
            border-radius: 5px;
            padding: 12px 15px;
        }
        .btn-verify {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 5px;
            padding: 12px;
            font-weight: 600;
            width: 100%;
        }
        .btn-verify:hover {
            background: linear-gradient(135deg, #5a6fd6 0%, #6a4190 100%);
        }
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        .back-link a {
            color: #667eea;
            text-decoration: none;
        }
        .back-link a:hover {
            text-decoration: underline;
        }
        .code-input {
            font-size: 24px;
            text-align: center;
            letter-spacing: 10px;
            font-weight: bold;
        }
        .info-box {
            background: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 20px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="verify-card">
        <div class="verify-logo">
            <i class="fas fa-shield-alt"></i>
            <h3 class="mt-3">Enter Reset Code</h3>
            <p class="text-muted">We've sent a 6-digit code to your email</p>
        </div>

        @if(session('info'))
            <div class="info-box">{!! session('info') !!}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('password.verify.code') }}">
            @csrf
            <div class="form-group">
                <label>6-Digit Code</label>
                <input type="text" name="code" class="form-control code-input" 
                       placeholder="000000" maxlength="6" pattern="[0-9]{6}" 
                       required autofocus autocomplete="off">
                <small class="form-text text-muted">Enter the 6-digit code sent to your email/mobile</small>
            </div>
            <button type="submit" class="btn btn-primary btn-verify">
                <i class="fas fa-check-circle mr-2"></i> Verify Code
            </button>
        </form>

        <div class="back-link">
            <a href="{{ route('password.request') }}">
                <i class="fas fa-arrow-left mr-1"></i> Didn't receive code? Request again
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-format code input
        $('input[name="code"]').on('input', function() {
            $(this).val($(this).val().replace(/[^0-9]/g, ''));
        });
    </script>
</body>
</html>
