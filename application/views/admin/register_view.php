<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-red: #E01020;
            --dark-red: #C02020;
            --black: #000000;
            --dark-gray: #111111;
            --card-bg: #1A1A1A;
            --white-text: #FFFFFF;
            --border-color: #333333;
        }

        body {
            background: linear-gradient(135deg, var(--dark-gray) 0%, var(--black) 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white-text);
            padding: 20px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 480px;
        }

        .login-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 15px;
            padding: 45px 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.8);
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-logo {
            text-align: center;
            margin-bottom: 35px;
        }

        .login-logo-icon {
            font-size: 55px;
            color: var(--primary-red);
            margin-bottom: 12px;
            display: block;
        }

        .login-logo h1 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .login-logo p {
            font-size: 13px;
            color: #999;
            margin: 0;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--white-text);
            margin-bottom: 7px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 11px 15px;
            font-size: 13.5px;
            color: var(--white-text);
            transition: all 0.3s;
            width: 100%;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: var(--primary-red);
            box-shadow: 0 0 0 3px rgba(224, 16, 32, 0.1);
            outline: none;
            color: var(--white-text);
        }

        .form-control:hover {
            border-color: var(--primary-red);
        }

        .input-group {
            position: relative;
        }

        .input-group .form-control {
            padding-left: 42px;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary-red);
            font-size: 14px;
            pointer-events: none;
            z-index: 2;
        }

        .password-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            cursor: pointer;
            font-size: 14px;
            transition: color 0.2s;
            z-index: 10;
        }

        .password-toggle:hover {
            color: var(--primary-red);
        }

        .btn-login {
            background: linear-gradient(135deg, var(--primary-red), var(--dark-red));
            color: #fff;
            border: none;
            padding: 13px 20px;
            font-size: 14px;
            font-weight: 700;
            border-radius: 8px;
            width: 100%;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 8px;
            box-shadow: 0 5px 20px rgba(224, 16, 32, 0.3);
            transition: all 0.3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(224, 16, 32, 0.5);
        }

        .alert {
            border-radius: 8px;
            padding: 12px 15px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .alert-danger {
            background: rgba(224, 16, 32, 0.1);
            color: #ff6b6b;
            border: 1px solid rgba(224, 16, 32, 0.3);
        }

        .alert-success {
            background: rgba(76, 175, 80, 0.1);
            color: #81c784;
            border: 1px solid rgba(76, 175, 80, 0.3);
        }

        .login-footer {
            text-align: center;
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid var(--border-color);
        }

        .login-footer p {
            font-size: 13px;
            color: #999;
            margin: 0;
        }

        .login-footer a {
            color: var(--primary-red);
            text-decoration: none;
            font-weight: 600;
        }

        .login-footer a:hover {
            color: var(--dark-red);
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 30px 20px;
            }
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
            margin-top: 15px;
            margin-bottom: 20px;
        }

        .input-group-append-link {
            color: var(--primary-red);
            font-size: 12px;
            text-decoration: none;
            cursor: pointer;
            transition: color 0.2s;
        }

        .input-group-append-link:hover {
            color: var(--dark-red);
            text-decoration: underline;
        }

        .d-none {
            display: none !important;
        }
    </style>
</head>

<body>
    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-logo">
                <i class="fas fa-gopuram login-logo-icon"></i>
                <h1>Create Account</h1>
                <p>Register your shop admin account</p>
            </div>

            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success" id="flashSuccessAlert">
                    <i class="fas fa-check-circle me-2"></i>
                    <?= $this->session->flashdata('success'); ?>
                </div>
            <?php endif; ?>

            <div id="alertMsg" class="alert d-none"></div>

            <form id="registerForm" onsubmit="handleRegister(event)">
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
                            name="mobile"
                            id="mobile"
                            class="form-control"
                            placeholder="Enter mobile number"
                            maxlength="10"
                            pattern="[0-9]{10}"
                            value="<?= isset($_POST['mobile']) ? $_POST['mobile'] : '' ?>"
                            required>
                    </div>
                </div>

                <div class="form-group otp-group" id="otpGroup">
                    <label>Enter OTP</label>
                    <div class="input-group">
                        <i class="fas fa-key input-icon"></i>
                        <input type="text" name="otp" id="otp" class="form-control" placeholder="Enter 6-digit OTP" maxlength="6" pattern="[0-9]{6}">
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <span id="timerText" style="font-size: 12px; color: #aaa !important;"></span>
                        <a href="javascript:void(0)" id="resendBtn" onclick="resendOtp()" class="d-none input-group-append-link">Resend OTP</a>
                    </div>
                </div>

                <button type="submit" id="submitBtn" class="btn-login">
                    <i class="fas fa-user-plus me-2"></i> Create Account
                </button>
            </form>

            <div class="login-footer">
                <p>Already have an account? <a href="<?= site_url('admin/login') ?>">Sign in</a></p>
            </div>
        </div>
    </div>

    <script>
        let otpSent = false;
        let countdownTimer;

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

                    const response = await fetch('<?= site_url("admin/login/send_register_otp") ?>', {
                        method: 'POST',
                        body: formData
                    });
                    const data = await response.json();

                    updateCsrf(data.csrf_hash);

                    if (data.success) {
                        if (data.direct_register) {
                            // Direct registration & login
                            submitBtn.innerHTML = `<i class="fas fa-spinner fa-spin me-2"></i> Creating Account...`;
                            await verifyAndRegister(mobile, '', csrfName, data.csrf_hash);
                        } else {
                            otpSent = true;
                            // Show OTP field
                            document.getElementById('otpGroup').classList.add('show');
                            document.getElementById('otp').setAttribute('required', 'required');
                            
                            // Make other inputs readonly so they can't change details mid-verification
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
                // Step 2: Verify OTP and Register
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

                // If direct register, pass the rest of the details as well
                if (mobile === '8160348894') {
                    formData.append('name', document.getElementById('name').value.trim());
                    formData.append('shop_name', document.getElementById('shop_name').value.trim());
                    formData.append('email', document.getElementById('email').value.trim());
                }

                const response = await fetch('<?= site_url("admin/login/verify_register_otp") ?>', {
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

                const response = await fetch('<?= site_url("admin/login/send_register_otp") ?>', {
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
            
            // Re-enable form fields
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
