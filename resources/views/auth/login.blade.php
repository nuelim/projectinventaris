<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Inventaris Aset</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        /* CSS Manual - Tanpa Tailwind/Breeze */
        
        /* Reset dasar */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body, html {
            height: 100%;
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa; /* Latar belakang abu-abu sangat muda */
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column; /* Untuk menempatkan copyright di bawah */
        }

        /* Kontainer untuk card login */
        .login-container {
            width: 100%;
            max-width: 420px; /* Lebar card */
            margin-bottom: 2rem; /* Jarak ke footer */
        }

        /* Card Formulir Login */
        .login-card {
            background-color: #ffffff;
            padding: 2.5rem; /* Jarak di dalam card */
            border-radius: 12px; /* Sudut membulat */
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.07);
            border: 1px solid #e9ecef;
        }

        /* Judul */
        .login-title {
            text-align: center;
            font-size: 1.75rem;
            font-weight: 700;
            color: #212529;
        }

        /* Sub-judul */
        .login-subtitle {
            text-align: center;
            font-size: 0.95rem;
            color: #6c757d;
            margin-top: 0.5rem;
            margin-bottom: 2rem;
        }

        /* Grup formulir (label + input) */
        .form-group {
            margin-bottom: 1.25rem;
        }
        
        /* Label */
        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: #495057;
        }

        .form-label .required {
            color: #dc3545; /* Warna merah untuk bintang */
        }

        /* Input field */
        .form-input {
            width: 100%;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            border: 1px solid #ced4da;
            border-radius: 8px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-input:focus {
            outline: none;
            border-color: #0d6efd; /* Biru saat fokus */
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.2);
        }

        /* Kontainer untuk input password + ikon */
        .password-wrapper {
            position: relative;
        }

        /* Ikon mata */
        .toggle-password {
            position: absolute;
            top: 50%;
            right: 1rem;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6c757d;
            font-size: 1.1rem;
        }
        
        /* Input password jika ada ikon */
        .form-input.password-input {
            padding-right: 3rem; /* Memberi ruang untuk ikon */
        }

        /* Opsi tambahan (Keep me signed in) */
        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            font-size: 0.875rem;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            cursor: pointer;
        }

        .checkbox-group input {
            margin-right: 0.5rem;
            cursor: pointer;
        }
        
        .checkbox-group label {
            color: #495057;
            cursor: pointer;
        }

        /* Tombol Login */
        .login-button {
            width: 100%;
            padding: 0.85rem 1rem;
            font-size: 1rem;
            font-weight: 600;
            color: #ffffff;
            background-color: #0d6efd; /* Warna biru */
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .login-button:hover {
            background-color: #0b5ed7; /* Biru lebih gelap saat hover */
        }

        /* Footer Copyright */
        .copyright {
            font-size: 0.875rem;
            color: #6c757d;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="login-card">
            
            <h2 class="login-title">Login to account</h2>
            
            <p class="login-subtitle">Enter your email & password to login</p>

            @if ($errors->any())
            <div style="background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 0.75rem 1.25rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 0.9rem;">
             {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf <div class="form-group">
                    <label for="email" class="form-label">
                        Email address <span class="required">*</span>
                    </label>
                    <input id="email" class="form-input" type="email" name="email" required autofocus>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">
                        Password <span class="required">*</span>
                    </label>
                    <div class="password-wrapper">
                        <input id="password" class="form-input password-input" type="password" name="password" required>
                        <span id="togglePassword" class="toggle-password">
                            <i class="fa-solid fa-eye"></i>
                        </span>
                    </div>
                </div>

                <div class="form-options">
                    <div class="checkbox-group">
                        <input id="remember_me" type="checkbox" name="remember">
                        <label for="remember_me">Keep me signed in</label>
                    </div>
                </div>

                <div class="form-group">
                    <button type="submit" class="login-button">
                        Login
                    </button>
                </div>

            </form>
        </div>
    </div>

    <footer class="copyright">
        Copyright © 2025 Nuel. All rights reserved.
    </footer>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');
        const icon = togglePassword.querySelector('i');

        togglePassword.addEventListener('click', function () {
            // Ganti tipe input
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            
            // Ganti ikon
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        });
    </script>

</body>
</html>