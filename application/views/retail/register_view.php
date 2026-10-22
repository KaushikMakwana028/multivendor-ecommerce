<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Retailer Registration - Ghanshyam Murti Bhandar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-red: #E01020;
            --dark-red: #C02020;
            --black: #0F0F0F;
            --dark-gray: #141414;
            --card-bg: #1A1A1A;
            --field-bg: #141414;
            --white-text: #FFFFFF;
            --muted-text: #a0aec0;
            --border-color: #2D2D2D;
        }

        html {
            height: 100%;
            overflow-x: hidden;
            background: var(--black);
        }

        body {
            background:
                radial-gradient(circle at 15% 10%, rgba(224, 16, 32, 0.14) 0%, transparent 45%),
                radial-gradient(circle at 85% 90%, rgba(192, 32, 32, 0.12) 0%, transparent 45%),
                radial-gradient(rgba(255, 255, 255, 0.035) 1px, transparent 1px),
                linear-gradient(135deg, var(--dark-gray) 0%, var(--black) 100%);
            background-size: auto, auto, 26px 26px, auto;
            font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100%;
            display: block;
            color: var(--white-text);
            padding: 56px 16px calc(64px + env(safe-area-inset-bottom));
        }

        .login-wrapper {
            width: 100%;
            max-width: 460px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .login-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-top: none;
            border-radius: 20px;
            padding: 44px 34px 34px;
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.65), 0 0 0 1px rgba(255, 255, 255, 0.02) inset;
            animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            overflow: hidden;
        }

        /* decorative gradient accent bar on top of the card */
        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, transparent, var(--primary-red), var(--dark-red), var(--primary-red), transparent);
            background-size: 200% 100%;
            animation: shimmerBar 4s linear infinite;
        }

        @keyframes shimmerBar {
            0% {
                background-position: 0% 0%;
            }

            100% {
                background-position: 200% 0%;
            }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(26px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-logo {
            text-align: center;
            margin-bottom: 26px;
        }

        
        .portal-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 16px;
            background: linear-gradient(135deg, var(--primary-red) 0%, var(--dark-red) 100%);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.6px;
            border-radius: 20px;
            margin-bottom: 18px;
            box-shadow: 0 6px 18px rgba(224, 16, 32, 0.35);
        }

        .login-logo h1 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .login-logo p {
            font-size: 13px;
            color: var(--muted-text);
            margin: 0;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--muted-text);
            margin-bottom: 9px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .input-group {
            position: relative;
            display: flex;
            align-items: center;
            background: var(--field-bg);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 0 4px;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .input-group.focused {
            border-color: var(--primary-red);
            box-shadow: 0 0 0 3px rgba(224, 16, 32, 0.12);
        }

        .form-control {
            background-color: transparent !important;
            border: none;
            border-radius: 0;
            padding: 13px 4px 13px 34px;
            font-size: 16px;
            color: var(--white-text) !important;
            transition: color 0.3s;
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
            opacity: 0.55;
        }

        /* belt-and-braces: force dark theme even if a value IS autofilled */
        .form-control:-webkit-autofill,
        .form-control:-webkit-autofill:hover,
        .form-control:-webkit-autofill:focus,
        .form-control:-webkit-autofill:active {
            -webkit-text-fill-color: var(--white-text) !important;
            -webkit-box-shadow: 0 0 0 1000px var(--field-bg) inset !important;
            box-shadow: 0 0 0 1000px var(--field-bg) inset !important;
            background-color: var(--field-bg) !important;
            caret-color: var(--white-text);
            transition: background-color 9999s ease-in-out 0s, color 9999s ease-in-out 0s;
        }

        /* decoy fields that intercept the browser's autofill engine */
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
            position: relative;
            padding-left: 8px;
            color: #6b6b6b;
            font-size: 14px;
            pointer-events: none;
            z-index: 2;
            transition: color 0.3s;
            display: flex;
            align-items: center;
        }

        .input-group.focused .input-icon {
            color: var(--primary-red);
        }

        #otp {
            letter-spacing: 6px;
            font-weight: 600;
            font-variant-numeric: tabular-nums;
        }

        .btn-login {
            background: linear-gradient(135deg, var(--primary-red) 0%, var(--dark-red) 100%);
            background-size: 200% 100%;
            background-position: 0% 0%;
            color: #fff;
            border: none;
            padding: 15px 20px;
            font-size: 13.5px;
            font-weight: 700;
            border-radius: 10px;
            width: 100%;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            margin-top: 8px;
            box-shadow: 0 8px 24px rgba(224, 16, 32, 0.3);
            transition: background-position 0.5s, transform 0.25s, box-shadow 0.25s, opacity 0.25s;
        }

        @media (hover: hover) {
            .btn-login:hover:not(:disabled) {
                background-position: 100% 0%;
                transform: translateY(-2px);
                box-shadow: 0 12px 32px rgba(224, 16, 32, 0.48);
            }
        }

        .btn-login:active:not(:disabled) {
            transform: translateY(0);
        }

        .btn-login:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        .alert {
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: flex-start;
        }

        .alert-danger {
            background: rgba(244, 67, 54, 0.1);
            color: #ff8a80;
            border: 1px solid rgba(244, 67, 54, 0.3);
        }

        .alert-success {
            background: rgba(76, 175, 80, 0.1);
            color: #81c784;
            border: 1px solid rgba(76, 175, 80, 0.3);
        }

        .login-footer {
            text-align: center;
            margin-top: 26px;
            padding-top: 20px;
            border-top: 1px solid var(--border-color);
        }

        .login-footer p {
            font-size: 13px;
            color: var(--muted-text);
            margin: 0;
        }

        .login-footer a {
            color: var(--primary-red);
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
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .otp-group.show {
            max-height: 150px;
            opacity: 1;
            margin-top: 2px;
            margin-bottom: 20px;
        }

        .input-group-append-link {
            color: var(--primary-red);
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: color 0.2s;
        }

        .input-group-append-link:hover {
            color: #fff;
            text-decoration: underline;
        }

        .d-none {
            display: none !important;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 34px 22px 26px;
                border-radius: 16px;
            }

            .login-logo h1 {
                font-size: 19px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .login-card,
            .login-card::before {
                animation: none;
            }
        }
    </style>
</head>

<body>
    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-logo">
                <span class="portal-badge"><i class="fas fa-user-plus"></i> Retailer Registration</span>
                <h1>Create Account</h1>
                <p>Register your retailer business account</p>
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
                    <label>Your Name</label>
                    <div class="input-group">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text"
                            name="name"
                            id="name"
                            class="form-control"
                            placeholder="Enter your name"
                            value="<?= isset($_POST['name']) ? $_POST['name'] : '' ?>"
                            autocomplete="off"
                            data-lpignore="true"
                            data-1p-ignore
                            required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Shop Name</label>
                    <div class="input-group">
                        <i class="fas fa-store input-icon"></i>
                        <input type="text"
                            name="shop_name"
                            id="shop_name"
                            class="form-control"
                            placeholder="Enter your shop name"
                            value="<?= isset($_POST['shop_name']) ? $_POST['shop_name'] : '' ?>"
                            autocomplete="off"
                            data-lpignore="true"
                            data-1p-ignore
                            required>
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
                            placeholder="Enter your email"
                            value="<?= isset($_POST['email']) ? $_POST['email'] : '' ?>"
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
                            placeholder="Enter mobile number"
                            maxlength="10"
                            pattern="[0-9]{10}"
                            value="<?= isset($_POST['mobile']) ? $_POST['mobile'] : '' ?>"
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
                        <span id="timerText" style="font-size: 12px; color: #a0aec0 !important;"></span>
                        <a href="javascript:void(0)" id="resendBtn" onclick="resendOtp()" class="d-none input-group-append-link">Resend OTP</a>
                    </div>
                </div>

                <button type="submit" id="submitBtn" class="btn-login">
                    <i class="fas fa-user-plus me-2"></i> Create Account
                </button>
            </form>

            <div class="login-footer">
                <p>Already have an account? <a href="<?= site_url('retail/admin/login') ?>">Sign in</a></p>
            </div>
        </div>
    </div>

    <script>
        let otpSent = false;
        let countdownTimer;

        // focus/blur ring highlight for the underline-style inputs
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

                    const response = await fetch('<?= site_url("retail/admin/login/send_register_otp") ?>', {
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
                            submitBtn.innerHTML = `<i class="fas fa-user-plus me-2"></i> Verify & Register`;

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

                if (mobile === '8160348894') {
                    formData.append('name', document.getElementById('name').value.trim());
                    formData.append('shop_name', document.getElementById('shop_name').value.trim());
                    formData.append('email', document.getElementById('email').value.trim());
                }

                const response = await fetch('<?= site_url("retail/admin/login/verify_register_otp") ?>', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();

                updateCsrf(data.csrf_hash);

                if (data.success) {
                    showAlert('success', data.message);
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 1000);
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

                const response = await fetch('<?= site_url("retail/admin/login/send_register_otp") ?>', {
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