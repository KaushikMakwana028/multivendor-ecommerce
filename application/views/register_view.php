<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Create Account - Ghanshyam Murti Bhandar</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6 CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-red: #dc2626;
            --hover-red: #b91c1c;
            --gold: #d4af37;
            --gold-border: rgba(212, 175, 55, 0.28);
            --bg-dark: #09090b;
            --card-bg: rgba(20, 20, 24, 0.94);
            --field-bg: rgba(12, 12, 16, 0.9);
            --white-text: #f4f4f5;
            --muted-text: #a1a1aa;
            --border-color: rgba(255, 255, 255, 0.09);
        }

        html {
            min-height: 100%;
            overflow-x: hidden;
            background: var(--bg-dark);
        }

        body {
            background-color: var(--bg-dark);
            background-image:
                radial-gradient(circle at 18% 12%, rgba(212, 175, 55, 0.1) 0%, transparent 45%),
                radial-gradient(circle at 82% 88%, rgba(220, 38, 38, 0.1) 0%, transparent 45%);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white-text);
            padding: 28px 16px;
            position: relative;
        }

        h1, h2, h3, h4, .portal-badge, .btn-login {
            font-family: 'Outfit', sans-serif;
        }

        .glow-orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            pointer-events: none;
            z-index: 0;
            opacity: 0.45;
        }

        .glow-orb.one {
            width: 260px;
            height: 260px;
            top: -80px;
            left: -80px;
            background: rgba(212, 175, 55, 0.28);
        }

        .glow-orb.two {
            width: 240px;
            height: 240px;
            bottom: -70px;
            right: -70px;
            background: rgba(220, 38, 38, 0.26);
        }

        .login-wrapper {
            width: 100%;
            max-width: 470px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .login-card {
            background: var(--card-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 36px 32px 30px;
            box-shadow: 0 24px 70px rgba(0, 0, 0, 0.65);
            animation: slideUp 0.55s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            overflow: hidden;
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--gold), var(--primary-red), var(--gold), transparent);
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .login-logo {
            text-align: center;
            margin-bottom: 24px;
        }

        .logo-ring {
            margin: 0 auto 14px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-ring img {
            max-width: 185px;
            width: 100%;
            height: auto;
            object-fit: contain;
        }

        .portal-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 14px;
            background: rgba(212, 175, 55, 0.1);
            border: 1px solid var(--gold-border);
            color: var(--gold);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            border-radius: 999px;
            margin-bottom: 12px;
        }

        .login-logo h1 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 4px;
            color: var(--white-text);
        }

        .login-logo p {
            font-size: 13.5px;
            color: var(--muted-text);
            margin: 0;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--muted-text);
            margin-bottom: 7px;
            text-transform: uppercase;
            letter-spacing: 0.9px;
        }

        .input-group {
            position: relative;
            display: flex;
            align-items: center;
            background: var(--field-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 0 6px;
            transition: border-color 0.25s, box-shadow 0.25s;
        }

        .input-group.focused {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.12);
        }

        .form-control {
            background-color: transparent !important;
            border: none;
            border-radius: 0;
            padding: 12px 8px 12px 36px;
            font-size: 15px;
            color: var(--white-text) !important;
            width: 100%;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.28);
        }

        .form-control:focus {
            outline: none;
            box-shadow: none;
            color: var(--white-text) !important;
            background-color: transparent !important;
        }

        .form-control[readonly] {
            opacity: 0.6;
        }

        .form-control:-webkit-autofill,
        .form-control:-webkit-autofill:hover,
        .form-control:-webkit-autofill:focus,
        .form-control:-webkit-autofill:active {
            -webkit-text-fill-color: var(--white-text) !important;
            -webkit-box-shadow: 0 0 0 1000px #0c0c10 inset !important;
            box-shadow: 0 0 0 1000px #0c0c10 inset !important;
            caret-color: var(--white-text);
            transition: background-color 9999s ease-in-out 0s, color 9999s ease-in-out 0s;
        }

        .autofill-decoy {
            position: absolute !important;
            width: 1px !important;
            height: 1px !important;
            opacity: 0 !important;
            pointer-events: none !important;
            left: -9999px !important;
            top: -9999px !important;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            color: #71717a;
            font-size: 14px;
            pointer-events: none;
            z-index: 2;
            transition: color 0.25s;
        }

        .input-group.focused .input-icon {
            color: var(--gold);
        }

        #otp {
            letter-spacing: 6px;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
        }

        .btn-login {
            background: linear-gradient(135deg, var(--primary-red), var(--hover-red));
            color: #fff;
            border: none;
            padding: 14px 20px;
            font-size: 14px;
            font-weight: 700;
            border-radius: 12px;
            width: 100%;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 6px;
            box-shadow: 0 8px 22px rgba(220, 38, 38, 0.3);
            transition: transform 0.2s, box-shadow 0.2s, opacity 0.2s;
        }

        .btn-login:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(220, 38, 38, 0.45);
        }

        .btn-login:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        .alert {
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 13px;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
        }

        .alert-danger {
            background: rgba(220, 38, 38, 0.12);
            color: #fca5a5;
            border: 1px solid rgba(220, 38, 38, 0.3);
        }

        .alert-success {
            background: rgba(22, 163, 74, 0.12);
            color: #86efac;
            border: 1px solid rgba(22, 163, 74, 0.3);
        }

        .login-footer {
            text-align: center;
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px solid var(--border-color);
        }

        .login-footer p {
            font-size: 13.5px;
            color: var(--muted-text);
            margin: 0;
        }

        .login-footer a {
            color: var(--gold);
            text-decoration: none;
            font-weight: 600;
        }

        .login-footer a:hover {
            color: #fff;
            text-decoration: underline;
        }

        .otp-group {
            max-height: 0;
            opacity: 0;
            overflow: hidden;
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .otp-group.show {
            max-height: 150px;
            opacity: 1;
            margin-top: 2px;
            margin-bottom: 18px;
        }

        .input-group-append-link {
            color: var(--gold);
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .input-group-append-link:hover {
            color: #fff;
            text-decoration: underline;
        }

        .d-none {
            display: none !important;
        }

        @media (max-width: 480px) {
            body {
                padding: 16px 12px;
            }
            .login-card {
                padding: 26px 20px 24px;
                border-radius: 16px;
            }
            .logo-ring img {
                max-width: 165px;
            }
        }
    </style>
</head>
<body>
    <div class="glow-orb one"></div>
    <div class="glow-orb two"></div>

    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-logo">
                <div class="logo-ring">
                    <a href="<?= site_url('/') ?>">
                        <img src="<?php echo base_url('uploads/ghanshyam-murti-logo-dark-bg.png'); ?>" alt="Ghanshyam Murti Bhandar">
                    </a>
                </div>
                <span class="portal-badge"><i class="fas fa-user-plus"></i> Customer Registration</span>
                <h1>Create Your Account</h1>
                <p>Join Ghanshyam Murti Bhandar for seamless ordering &amp; tracking</p>
            </div>

            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success" id="flashSuccessAlert">
                    <i class="fas fa-check-circle me-2"></i>
                    <?= $this->session->flashdata('success'); ?>
                </div>
            <?php endif; ?>

            <div id="alertMsg" class="alert d-none"></div>
            <form id="registerForm" onsubmit="handleRegister(event)" autocomplete="off">
                <input type="text" name="fakeusernameremembered" class="autofill-decoy" tabindex="-1" aria-hidden="true" autocomplete="off">
                <input type="password" name="fakepasswordremembered" class="autofill-decoy" tabindex="-1" aria-hidden="true" autocomplete="new-password">

                <input type="hidden" id="csrfToken"
                    name="<?= $this->security->get_csrf_token_name(); ?>"
                    value="<?= $this->security->get_csrf_hash(); ?>">

                <div class="form-group">
                    <label>Full Name</label>
                    <div class="input-group">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text"
                            name="name"
                            id="name"
                            class="form-control"
                            placeholder="Enter your full name"
                            autocomplete="off"
                            data-lpignore="true"
                            data-1p-ignore
                            required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Shop / Business Name <span class="text-secondary fw-normal" style="text-transform:none;">(Optional)</span></label>
                    <div class="input-group">
                        <i class="fas fa-store input-icon"></i>
                        <input type="text"
                            name="shop_name"
                            id="shop_name"
                            class="form-control"
                            placeholder="Optional — enter if ordering for a shop"
                            autocomplete="off"
                            data-lpignore="true"
                            data-1p-ignore>
                    </div>
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <div class="input-group">
                        <i class="fas fa-envelope input-icon"></i>
                        <input type="email"
                            name="email"
                            id="email"
                            class="form-control"
                            placeholder="Enter your email address"
                            autocomplete="off"
                            data-lpignore="true"
                            data-1p-ignore
                            required>
                    </div>
                </div>

                <div class="form-group">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="m-0">Mobile Number</label>
                        <a href="javascript:void(0)" id="changeDetailsBtn" onclick="enableDetailsEdit()" class="d-none input-group-append-link">Change Details</a>
                    </div>
                    <div class="input-group">
                        <i class="fas fa-phone input-icon"></i>
                        <input type="text"
                            inputmode="numeric"
                            name="mobile"
                            id="mobile"
                            class="form-control"
                            placeholder="Enter 10-digit mobile number"
                            maxlength="10"
                            pattern="[0-9]{10}"
                            autocomplete="off"
                            data-lpignore="true"
                            data-1p-ignore
                            required>
                    </div>
                </div>

                <div class="form-group otp-group" id="otpGroup">
                    <label>Enter OTP</label>
                    <div class="input-group">
                        <i class="fas fa-key input-icon"></i>
                        <input type="text" inputmode="numeric" name="otp" id="otp" class="form-control" placeholder="000000" maxlength="6" pattern="[0-9]{6}" autocomplete="one-time-code" data-lpignore="true" data-1p-ignore>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <span id="timerText" style="font-size: 12px; color: #a1a1aa !important;"></span>
                        <a href="javascript:void(0)" id="resendBtn" onclick="resendOtp()" class="d-none input-group-append-link">Resend OTP</a>
                    </div>
                </div>

                <button type="submit" id="submitBtn" class="btn-login">
                    <i class="fas fa-user-plus me-2"></i> Create Account
                </button>
            </form>

            <div class="login-footer">
                <p>Already have an account? <a href="<?= site_url('login') ?>">Sign in</a></p>
                <p class="mt-2"><a href="<?= site_url('/') ?>" class="text-secondary"><i class="fa-solid fa-arrow-left me-1"></i> Back to Store</a></p>
            </div>
        </div>
    </div>

    <script>
        let otpSent = false;
        let countdownTimer;

        document.querySelectorAll('.input-group').forEach(function(group) {
            const input = group.querySelector('.form-control');
            if (!input) return;
            input.addEventListener('focus', () => group.classList.add('focused'));
            input.addEventListener('blur', () => group.classList.remove('focused'));
        });

        function showAlert(type, message) {
            const flashAlert = document.getElementById('flashSuccessAlert');
            if (flashAlert) flashAlert.classList.add('d-none');

            const alertDiv = document.getElementById('alertMsg');
            alertDiv.className = `alert alert-${type}`;
            alertDiv.innerHTML = `<i class="fas ${type === 'danger' ? 'fa-exclamation-circle' : 'fa-check-circle'} me-2"></i>${message}`;
            alertDiv.classList.remove('d-none');
        }

        function hideAlert() {
            document.getElementById('alertMsg').classList.add('d-none');
        }

        function updateCsrf(csrfHash) {
            document.getElementById('csrfToken').value = csrfHash;
        }

        async function handleRegister(e) {
            e.preventDefault();
            hideAlert();

            const name = document.getElementById('name').value.trim();
            const shop_name = document.getElementById('shop_name').value.trim();
            const email = document.getElementById('email').value.trim();
            const mobile = document.getElementById('mobile').value.trim();

            const csrfName = document.getElementById('csrfToken').name;
            const csrfHash = document.getElementById('csrfToken').value;

            const submitBtn = document.getElementById('submitBtn');
            const originalBtnHtml = submitBtn.innerHTML;

            if (!otpSent) {
                if (mobile.length !== 10 || isNaN(mobile)) {
                    showAlert('danger', 'Please enter a valid 10-digit mobile number.');
                    return;
                }

                submitBtn.disabled = true;
                submitBtn.innerHTML = `<i class="fas fa-spinner fa-spin me-2"></i> Sending OTP...`;

                try {
                    const formData = new FormData();
                    formData.append('name', name);
                    formData.append('shop_name', shop_name);
                    formData.append('email', email);
                    formData.append('mobile', mobile);
                    formData.append(csrfName, csrfHash);

                    const response = await fetch('<?= site_url("login/send_register_otp") ?>', {
                        method: 'POST',
                        body: formData
                    });
                    const data = await response.json();

                    updateCsrf(data.csrf_hash);

                    if (data.success) {
                        if (data.direct_register) {
                            submitBtn.innerHTML = `<i class="fas fa-spinner fa-spin me-2"></i> Creating Account...`;
                            await verifyAndRegister(mobile, '', csrfName, data.csrf_hash);
                        } else {
                            otpSent = true;
                            document.getElementById('otpGroup').classList.add('show');
                            document.getElementById('otp').setAttribute('required', 'required');

                            document.getElementById('name').setAttribute('readonly', 'readonly');
                            document.getElementById('shop_name').setAttribute('readonly', 'readonly');
                            document.getElementById('email').setAttribute('readonly', 'readonly');
                            document.getElementById('mobile').setAttribute('readonly', 'readonly');
                            document.getElementById('changeDetailsBtn').classList.remove('d-none');

                            submitBtn.disabled = false;
                            submitBtn.innerHTML = `<i class="fas fa-user-plus me-2"></i> Verify &amp; Register`;

                            showAlert('success', data.message);
                            startTimer();
                        }
                    } else {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalBtnHtml;
                        showAlert('danger', data.message);
                    }
                } catch (err) {
                    console.error(err);
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnHtml;
                    showAlert('danger', 'An error occurred. Please try again.');
                }
            } else {
                const otp = document.getElementById('otp').value.trim();
                if (otp.length !== 6 || isNaN(otp)) {
                    showAlert('danger', 'Please enter a valid 6-digit OTP.');
                    return;
                }

                submitBtn.disabled = true;
                submitBtn.innerHTML = `<i class="fas fa-spinner fa-spin me-2"></i> Registering...`;

                await verifyAndRegister(mobile, otp, csrfName, csrfHash);
            }
        }

        async function verifyAndRegister(mobile, otp, csrfName, csrfHash) {
            const submitBtn = document.getElementById('submitBtn');
            const originalBtnHtml = submitBtn.innerHTML;

            try {
                const formData = new FormData();
                formData.append('mobile', mobile);
                formData.append('otp', otp);
                formData.append(csrfName, csrfHash);

                if (['8160348894', '9099780463', '8128966157'].includes(mobile)) {
                    formData.append('name', document.getElementById('name').value.trim());
                    formData.append('shop_name', document.getElementById('shop_name').value.trim());
                    formData.append('email', document.getElementById('email').value.trim());
                }

                const response = await fetch('<?= site_url("login/verify_register_otp") ?>', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();

                updateCsrf(data.csrf_hash);

                if (data.success) {
                    showAlert('success', data.message);
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 900);
                } else {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnHtml;
                    showAlert('danger', data.message);
                }
            } catch (err) {
                console.error(err);
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnHtml;
                showAlert('danger', 'Verification failed. Please try again.');
            }
        }

        function startTimer() {
            clearInterval(countdownTimer);
            let timeLeft = 30;
            const timerText = document.getElementById('timerText');
            const resendBtn = document.getElementById('resendBtn');

            resendBtn.classList.add('d-none');
            timerText.classList.remove('d-none');
            timerText.innerText = `Resend OTP in ${timeLeft}s`;

            countdownTimer = setInterval(() => {
                timeLeft--;
                if (timeLeft <= 0) {
                    clearInterval(countdownTimer);
                    timerText.classList.add('d-none');
                    resendBtn.classList.remove('d-none');
                } else {
                    timerText.innerText = `Resend OTP in ${timeLeft}s`;
                }
            }, 1000);
        }

        async function resendOtp() {
            const name = document.getElementById('name').value.trim();
            const shop_name = document.getElementById('shop_name').value.trim();
            const email = document.getElementById('email').value.trim();
            const mobile = document.getElementById('mobile').value.trim();

            const csrfName = document.getElementById('csrfToken').name;
            const csrfHash = document.getElementById('csrfToken').value;

            try {
                const formData = new FormData();
                formData.append('name', name);
                formData.append('shop_name', shop_name);
                formData.append('email', email);
                formData.append('mobile', mobile);
                formData.append(csrfName, csrfHash);

                const response = await fetch('<?= site_url("login/send_register_otp") ?>', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();

                updateCsrf(data.csrf_hash);

                if (data.success) {
                    showAlert('success', 'OTP resent successfully.');
                    startTimer();
                } else {
                    showAlert('danger', data.message);
                }
            } catch (err) {
                console.error(err);
                showAlert('danger', 'Failed to resend OTP. Please try again.');
            }
        }

        function enableDetailsEdit() {
            otpSent = false;
            clearInterval(countdownTimer);

            document.getElementById('otp').removeAttribute('required');
            document.getElementById('otp').value = '';

            document.getElementById('otpGroup').classList.remove('show');
            document.getElementById('changeDetailsBtn').classList.add('d-none');

            document.getElementById('name').removeAttribute('readonly');
            document.getElementById('shop_name').removeAttribute('readonly');
            document.getElementById('email').removeAttribute('readonly');
            document.getElementById('mobile').removeAttribute('readonly');

            const submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = false;
            submitBtn.innerHTML = `<i class="fas fa-user-plus me-2"></i> Create Account`;

            hideAlert();
        }
    </script>
    <?php $this->load->view('common_swal'); ?>
</body>
</html>
