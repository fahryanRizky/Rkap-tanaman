<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PTPN4 - Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Root variables */
        :root {
            --ptpn-orange: #f57c00;
            --ptpn-orange-light: #ffb74d;
            --ptpn-orange-dark: #e65100;
            --ptpn-green: #2e7d32;
            --ptpn-green-light: #4caf50;
            --ptpn-green-dark: #1b5e20;
            --light-gray: #f5f5f5;
            --white: #ffffff;
            --off-white: #fafafa;
            --dark-gray: #333333;
            --red: #e53935;
            --red-dark: #c62828;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: var(--light-gray);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        /* Card container */
        .card-container {
            width: 100%;
            max-width: 900px;
            min-height: 550px;
            position: relative;
            perspective: 1000px;
        }

        .card {
            width: 100%;
            height: 100%;
            position: absolute;
            transform-style: preserve-3d;
            transition: transform 0.8s;
        }

        .card.flipped {
            transform: rotateY(180deg);
        }

        /* Card sides */
        .card-front, .card-back {
            width: 100%;
            min-height: 550px;
            position: absolute;
            backface-visibility: hidden;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .card-front {
            background-color: white;
            display: flex;
            flex-direction: row;
        }

        .card-back {
            background: linear-gradient(135deg, var(--ptpn-green-dark) 0%, var(--ptpn-green) 100%);
            transform: rotateY(180deg);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            color: white;
        }

        /* Login side */
        .login-image {
            flex: 1;
            background: linear-gradient(135deg, var(--ptpn-green-dark) 0%, var(--ptpn-green) 50%, var(--ptpn-orange) 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            color: white;
        }

        .logo {
            width: 150px;
            height: 150px;
            margin-bottom: 30px;
            object-fit: contain;
        }

        .welcome-text {
            text-align: center;
        }

        .welcome-text h2 {
            font-size: 2rem;
            margin-bottom: 15px;
        }

        .welcome-text p {
            font-size: 1rem;
            opacity: 0.9;
        }

        .login-form {
            flex: 1;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background-color: var(--off-white);
        }

        .login-header {
            margin-bottom: 30px;
        }

        .login-header h1 {
            font-size: 2rem;
            color: var(--dark-gray);
            margin-bottom: 10px;
        }

        .login-header p {
            color: #666;
            font-size: 0.95rem;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.9rem;
            color: var(--dark-gray);
            font-weight: 500;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--ptpn-green);
            box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.1);
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 40px;
            cursor: pointer;
            color: #777;
        }

        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            font-size: 0.9rem;
        }

        .remember-me {
            display: flex;
            align-items: center;
        }

        .remember-me input {
            margin-right: 8px;
        }

        .forgot-password {
            color: var(--ptpn-green);
            text-decoration: none;
        }

        .login-button {
            background: var(--ptpn-green);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 20px;
            width: 100%;
            max-width: 30rem;
            box-sizing: border-box;
        }

        .login-button:hover {
            background: var(--ptpn-green-dark);
        }

        .register-link {
            text-align: center;
            font-size: 0.9rem;
            color: #666;
        }

        .register-link a {
            color: var(--ptpn-orange);
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        /* Admin contact side */
        .admin-contact {
            text-align: center;
            max-width: 400px;
        }

        .admin-contact h2 {
            font-size: 2rem;
            margin-bottom: 20px;
        }

        .admin-contact p {
            margin-bottom: 30px;
            font-size: 1.1rem;
        }

        .whatsapp-number {
            background-color: white;
            color: var(--ptpn-green);
            padding: 15px 25px;
            border-radius: 50px;
            font-size: 1.2rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .whatsapp-icon {
            margin-right: 10px;
            font-size: 1.4rem;
        }

        .back-button {
            background-color: var(--ptpn-orange);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .back-button:hover {
            background-color: var(--ptpn-orange-dark);
        }

        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.5);
        }

        .modal-content {
            background-color: #fff;
            margin: 15% auto;
            padding: 30px;
            border: 1px solid #888;
            width: 90%;
            max-width: 400px;
            border-radius: 10px;
            text-align: center;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: scale(0.9);}
            to {opacity: 1; transform: scale(1);}
        }

        .modal-content h3 {
            margin-bottom: 15px;
            font-size: 1.2rem;
            color: var(--ptpn-green-dark);
        }

        .modal-content p {
            font-size: 0.95rem;
            color: #333;
            margin-bottom: 25px;
        }

        .modal-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .modal-button {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .modal-button.cancel {
            background-color: #ccc;
            color: #333;
        }

        .modal-button.contact {
            background-color: var(--ptpn-green);
            color: #fff;
        }

        .modal-button.contact:hover {
            background-color: var(--ptpn-green-dark);
        }

        /* Inactive Account Modal */
        .inactive-modal .modal-content {
            border-top: 5px solid var(--red);
            padding-top: 20px;
        }

        .inactive-modal .modal-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            background-color: #ffebee;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .inactive-modal .modal-icon svg {
            width: 40px;
            height: 40px;
            fill: var(--red);
        }

        .inactive-modal h3 {
            color: var(--red);
            font-size: 1.4rem;
            margin-bottom: 15px;
        }

        .inactive-modal p {
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .inactive-modal .contact-admin {
            background-color: var(--ptpn-green);
            color: white;
            padding: 12px 20px;
            border-radius: 6px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 15px;
            transition: all 0.3s ease;
        }

        .inactive-modal .contact-admin:hover {
            background-color: var(--ptpn-green-dark);
        }

        .inactive-modal .try-again {
            background-color: transparent;
            border: none;
            color: #666;
            text-decoration: underline;
            cursor: pointer;
            font-size: 0.9rem;
            margin-top: 10px;
            display: inline-block;
        }

        .inactive-modal .try-again:hover {
            color: var(--ptpn-orange);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .card-front {
                flex-direction: column;
            }
            .login-image, .login-form {
                padding: 30px 20px;
            }
            .logo {
                width: 100px;
                height: 100px;
            }
            .card-container, .card-front, .card-back {
                min-height: 750px;
            }
            .modal-content {
                margin: 30% auto;
                padding: 20px;
            }
            .inactive-modal .modal-icon {
                width: 70px;
                height: 70px;
            }
            .inactive-modal .modal-icon svg {
                width: 35px;
                height: 35px;
            }
        }

        .error {
            color: #e65100;
        }
    </style>
</head>
<body>
    <div class="card-container">
        <div class="card" id="card">
            <!-- Front side - Login form -->
            <div class="card-front">
                <div class="login-image">
                    <img src="{{ asset('storage/foto/ptpnLogo.jpg') }}" alt="PTPN4 Logo" class="logo">
                    <div class="welcome-text">
                        <h2>Selamat Datang</h2>
                        <p>Portal Sistem Manajemen PTPN4</p>
                    </div>
                </div>
                <div class="login-form">
                    <div class="login-header">
                        <h1>Masuk</h1>
                        <p>Silakan masukkan kredensial Anda untuk melanjutkan</p>
                    </div>
                    <div class="login-container">
                        <form method="POST" action="{{ route('masuk') }}" id="loginForm">
                            @csrf
                            <div class="form-group">
                                <label for="username">Username</label>
                                <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="Masukkan username anda" required>
                                @error('username')
                                <span class="error">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="password">Password</label>
                                <input type="password" id="password" name="password" value="{{ old('password') }}" placeholder="Password anda untuk login" required>
                                @error('plant')
                                <span class="error">{{ $message }}</span>
                                @enderror
                            </div>
                            <button type="submit" class="login-button">Masuk</button>
                            <div class="register-link">
                                Belum punya akun? <a href="#" id="contactAdmin">Hubungi admin</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Back side - Admin contact -->
            <div class="card-back">
                <div class="admin-contact">
                    <h2>Kontak Admin</h2>
                    <p>Silakan hubungi admin melalui WhatsApp untuk mendapatkan akun baru:</p>
                    <div class="whatsapp-number">
                        <a href="https://wa.me/6281906221325" target="_blank" style="display: flex; align-items: center; gap: 8px; text-decoration: none; color: inherit;">
                            <img src="https://img.icons8.com/color/48/000000/whatsapp.png" alt="WhatsApp Icon" width="24" height="24"/>
                            0819 0622 1325
                        </a>
                    </div>
                    <button class="back-button" id="backButton">Kembali ke Login</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Inactive Account Modal -->
    <div id="inactiveAccountModal" class="modal inactive-modal">
        <div class="modal-content">
            <div class="modal-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.42 0-8-3.58-8-8 0-1.85.63-3.55 1.69-4.9L16.9 18.31C15.55 19.37 13.85 20 12 20zm6.31-3.1L7.1 5.69C8.45 4.63 10.15 4 12 4c4.42 0 8 3.58 8 8 0 1.85-.63 3.55-1.69 4.9z"/>
                </svg>
            </div>
            <h3>Akun Tidak Aktif</h3>
            <p>Maaf, akun Anda saat ini tidak aktif. Hal ini mungkin karena:</p>
            <ul style="text-align: left; margin-bottom: 20px; padding-left: 20px;">
                <li>Akun belum diaktivasi oleh admin</li>
                <li>Akun telah dinonaktifkan</li>
                <li>Masa aktif akun Anda telah berakhir</li>
            </ul>
            <p>Silakan hubungi admin sistem untuk mengaktifkan kembali akun Anda.</p>
            <a href="https://wa.me/6281906221325" target="_blank" class="contact-admin">
                Hubungi Admin
            </a>
            <br>
            <button class="try-again" id="closeInactiveModal">Coba Lagi</button>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const card = document.getElementById('card');
        const contactAdmin = document.getElementById('contactAdmin');
        const backButton = document.getElementById('backButton');
        const inactiveAccountModal = document.getElementById('inactiveAccountModal');
        const closeInactiveModal = document.getElementById('closeInactiveModal');

        // Toggle animasi flip ke belakang (kontak admin)
        contactAdmin.addEventListener('click', function(e) {
            e.preventDefault();
            card.classList.add('flipped');
        });

        backButton.addEventListener('click', function() {
            card.classList.remove('flipped');
        });

        // Tutup modal akun tidak aktif
        closeInactiveModal.addEventListener('click', function() {
            inactiveAccountModal.style.display = 'none';
        });

        // Fungsi ini akan dipanggil dari Laravel jika akun tidak aktif
        window.showInactiveAccountModal = function() {
            inactiveAccountModal.style.display = 'block';
        };

        // Tutup modal jika klik di luar area modal
        window.onclick = function(event) {
            if (event.target === inactiveAccountModal) {
                inactiveAccountModal.style.display = 'none';
            }
        };
    });
</script>

</body>
</html>
