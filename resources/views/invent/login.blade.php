<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
            width: 100%;
            max-width: 400px;
        }
        .login-header {
            background: linear-gradient(135deg, #2c3e50, #3498db);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        .login-header h2 {
            margin: 0;
            font-weight: 700;
        }
        .login-header p {
            margin: 10px 0 0 0;
            opacity: 0.9;
        }
        .login-body {
            padding: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-label {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
        }
        .input-group {
            position: relative;
        }
        .input-group-text {
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            border-right: none;
        }
        .form-control {
            border: 2px solid #e9ecef;
            border-left: none;
            padding: 12px 15px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #3498db;
            box-shadow: none;
        }
        .form-control:focus + .input-group-text {
            border-color: #3498db;
        }
        .btn-login {
            background: linear-gradient(135deg, #3498db, #2c3e50);
            border: none;
            color: white;
            padding: 12px;
            font-weight: 600;
            font-size: 1.1rem;
            border-radius: 10px;
            transition: all 0.3s ease;
            width: 100%;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
        }
        .register-link {
            text-align: center;
            margin-top: 20px;
        }
        .security-badge {
            background: #e8f5e8;
            border: 1px solid #4caf50;
            color: #2e7d32;
            padding: 10px;
            border-radius: 8px;
            font-size: 0.9rem;
            margin-bottom: 20px;
        }
        .alert {
            border-radius: 10px;
            border: none;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h2><i class="fas fa-boxes me-2"></i>Inventory Login</h2>
            <p>Secure Access: Each user has a personal dashboard URL</p>
        </div>
        
        <div class="login-body">
            <!-- Display Success/Error Messages -->
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <i class="fas fa-exclamation-circle me-2"></i>{{ $error }}<br>
                    @endforeach
                </div>
            @endif

            <!-- Security Notice -->
            <div class="security-badge">
                <i class="fas fa-shield-alt me-2"></i>
                <strong>Secure Access:</strong> Role-based dashboard protection
            </div>

            <!-- Login Form -->
            <form action="{{ route('invent.login.store') }}" method="POST" id="loginForm">
                @csrf
                
                <div class="form-group">
                    <label for="email" class="form-label">
                        <i class="fas fa-envelope me-2"></i>Email Address
                    </label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-envelope"></i>
                        </span>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="{{ old('email') }}" placeholder="Enter your email" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock me-2"></i>Password
                    </label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input type="password" class="form-control" id="password" name="password" 
                               placeholder="Enter your password" required>
                        <span class="input-group-text" style="cursor: pointer;" onclick="togglePassword()">
                            <i class="fas fa-eye" id="passwordToggle"></i>
                        </span>
                    </div>
                </div>

                <div class="form-group form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label" for="remember">Remember me</label>
                </div>

                <button type="submit" class="btn-login" id="loginButton">
                    <i class="fas fa-sign-in-alt me-2"></i>Login to Dashboard
                </button>
            </form>

            <div class="register-link">
                <p class="mb-2">Don't have an account?</p>
                <a href="{{ route('invent.register') }}" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-user-plus me-1"></i>Register Now
                </a>
            </div>

            <!-- Password Reset Section -->
            <div class="mt-4">
                <div class="accordion" id="passwordResetAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#passwordResetCollapse">
                                <i class="fas fa-key me-2"></i>Forgot Password?
                            </button>
                        </h2>
                        <div id="passwordResetCollapse" class="accordion-collapse collapse" data-bs-parent="#passwordResetAccordion">
                            <div class="accordion-body">
                                <form action="{{ route('password.update.direct') }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="reset_email" class="form-label">Email Address</label>
                                        <input type="email" class="form-control" id="reset_email" name="email" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="reset_password" class="form-label">New Password</label>
                                        <input type="password" class="form-control" id="reset_password" name="password" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="reset_password_confirmation" class="form-label">Confirm New Password</label>
                                        <input type="password" class="form-control" id="reset_password_confirmation" name="password_confirmation" required>
                                    </div>
                                    <button type="submit" class="btn btn-warning btn-sm w-100">
                                        <i class="fas fa-redo me-1"></i>Reset Password
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const passwordToggle = document.getElementById('passwordToggle');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordToggle.classList.remove('fa-eye');
                passwordToggle.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                passwordToggle.classList.remove('fa-eye-slash');
                passwordToggle.classList.add('fa-eye');
            }
        }

        // Form submission handling
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const loginButton = document.getElementById('loginButton');
            const originalText = loginButton.innerHTML;
            
            // Show loading state
            loginButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Logging in...';
            loginButton.disabled = true;
            
            // Form will submit normally
        });

        // Auto-focus on email field
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('email').focus();
        });

        // Show reset messages
        @if(session('reset_success'))
            setTimeout(() => {
                const accordion = new bootstrap.Collapse(document.getElementById('passwordResetCollapse'));
                accordion.show();
            }, 500);
        @endif
    </script>
</body>
</html>