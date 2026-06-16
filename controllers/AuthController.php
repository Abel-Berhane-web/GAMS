<?php
/**
 * GAMS - Auth Controller
 * Login: password only | Register: form + OTP email verification
 * Forgot Password: temp password emailed -> forced change
 */
class AuthController extends Controller {

    public function loginPage(): void {
        $this->view('auth.login', ['title' => 'Login']);
    }

    public function login(): void {
        $this->validateCsrf();
        $email = $this->sanitize($this->input('email', ''));
        $password = $this->input('password', '');

        if (empty($email) || empty($password)) {
            Session::flash('danger', 'Email and password are required.');
            $this->redirect('/login');
        }

        $user = $this->db->fetch("SELECT * FROM users WHERE email = ?", [$email]);
        if (!$user || !password_verify($password, $user['password'])) {
            Session::flash('danger', 'Invalid email or password.');
            $this->audit('login_failed', 'user', null, "Failed login for: $email");
            $this->redirect('/login');
        }

        if ($user['status'] === 'suspended') {
            Session::flash('danger', 'Your account has been suspended. Contact the Agriculture Office.');
            $this->redirect('/login');
        }

        // Login successful
        Session::login($user);
        $this->db->update('users', ['last_login' => date('Y-m-d H:i:s')], 'id = ?', [$user['id']]);
        $this->audit('login_success', 'user', $user['id']);

        // Check if must change password
        if ($user['must_change_password'] || $user['temp_password_flag']) {
            Session::flash('warning', 'You must change your password before continuing.');
            $this->redirect('/change-password');
        }

        // Check farmer pending approval
        if ($user['role'] === 'farmer' && $user['status'] === 'pending') {
            $this->redirect('/pending-approval');
        }


        // Redirect by role
        $map = [
            'admin' => '/admin/dashboard',
            'office_head' => '/staff/dashboard',
            'staff' => '/staff/dashboard',
            'farmer' => '/farmer/dashboard',
            'buyer' => '/buyer/dashboard',
        ];
        Session::flash('success', 'Welcome back, ' . $user['full_name'] . '!');
        $this->redirect($map[$user['role']] ?? '/');
    }

    public function registerPage(): void {
        $this->view('auth.register', ['title' => 'Register']);
    }

    public function registerFarmerPage(): void {
        $this->view('auth.register-farmer', ['title' => 'Register as Farmer']);
    }

    public function registerFarmer(): void {
        $this->validateCsrf();
        $name  = $this->sanitize($this->input('full_name', ''));
        $email = $this->sanitize($this->input('email', ''));
        $phone = $this->sanitize($this->input('phone', ''));
        $password = $this->input('password', '');
        $kebele  = $this->sanitize($this->input('kebele', ''));
        $woreda  = $this->sanitize($this->input('woreda', ''));
        $farmLoc = $this->sanitize($this->input('farm_location', ''));
        $prodTypes = $this->sanitize($this->input('product_types', ''));

        // ── Field Validation ──
        $errors = $this->validateRegistrationFields($name, $email, $phone, $password);

        // Validate location fields (letters, numbers, spaces, hyphens only)
        if (!empty($woreda) && !preg_match('/^[\p{L}\p{N}\s\-\.]+$/u', $woreda)) {
            $errors[] = 'Woreda contains invalid characters.';
        }
        if (!empty($kebele) && !preg_match('/^[\p{L}\p{N}\s\-\.]+$/u', $kebele)) {
            $errors[] = 'Kebele contains invalid characters.';
        }

        if (!empty($errors)) {
            Session::flash('danger', implode('<br>', $errors));
            $this->redirect('/register/farmer');
            return;
        }

        if ($this->db->fetch("SELECT id FROM users WHERE email = ?", [$email])) {
            Session::flash('danger', 'Email already registered.');
            $this->redirect('/register/farmer');
            return;
        }

        // Upload national ID if provided
        $idImage = null;
        if (!empty($_FILES['national_id']['name'])) {
            $idImage = $this->uploadFile($_FILES['national_id'], $this->config['uploads']['ids_dir'], $this->config['uploads']['allowed_docs']);
        }

        try {
            $this->db->beginTransaction();
            $userId = $this->db->insert('users', [
                'full_name' => $name, 'email' => $email, 'phone' => $phone,
                'password' => password_hash($password, PASSWORD_BCRYPT),
                'role' => 'farmer', 'status' => 'pending',
            ]);
            $this->db->insert('farmer_details', [
                'user_id' => $userId, 'national_id_image' => $idImage,
                'farm_location' => $farmLoc, 'kebele' => $kebele,
                'woreda' => $woreda, 'product_types' => $prodTypes,
            ]);
            $this->db->insert('wallets', ['user_id' => $userId, 'balance' => 0]);

            // Generate and send OTP
            $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $this->db->insert('otp_codes', [
                'email' => $email, 'code' => $otp, 'purpose' => 'registration',
                'expires_at' => date('Y-m-d H:i:s', strtotime('+10 minutes')),
            ]);

            $mailer = new Mailer();
            $mailer->sendOTP($email, $otp);

            $this->db->commit();
            $this->audit('farmer_registered', 'user', $userId);

            // Notify staff about new farmer registration
            $staffUsers = $this->db->fetchAll("SELECT id FROM users WHERE role IN ('staff','office_head') AND status = 'active'");
            foreach ($staffUsers as $s) {
                $this->notify($s['id'], 'New Farmer Registration', "$name has registered and needs verification.", 'warning', '/staff/verify-farmers');
            }

            Session::set('otp_email', $email);
            Session::flash('success', 'Registration successful! Check your email for verification code.');
            $this->redirect('/verify-otp');
        } catch (Exception $e) {
            $this->db->rollback();
            Session::flash('danger', 'Registration failed. Please try again.');
            $this->redirect('/register/farmer');
        }
    }

    public function registerBuyerPage(): void {
        $this->view('auth.register-buyer', ['title' => 'Register as Buyer']);
    }

    public function registerBuyer(): void {
        $this->validateCsrf();
        $name  = $this->sanitize($this->input('full_name', ''));
        $email = $this->sanitize($this->input('email', ''));
        $phone = $this->sanitize($this->input('phone', ''));
        $password = $this->input('password', '');

        // ── Field Validation ──
        $errors = $this->validateRegistrationFields($name, $email, $phone, $password);

        if (!empty($errors)) {
            Session::flash('danger', implode('<br>', $errors));
            $this->redirect('/register/buyer');
            return;
        }

        if ($this->db->fetch("SELECT id FROM users WHERE email = ?", [$email])) {
            Session::flash('danger', 'Email already registered.');
            $this->redirect('/register/buyer');
            return;
        }

        try {
            $this->db->beginTransaction();
            $userId = $this->db->insert('users', [
                'full_name' => $name, 'email' => $email, 'phone' => $phone,
                'password' => password_hash($password, PASSWORD_BCRYPT),
                'role' => 'buyer', 'status' => 'pending',
            ]);
            $this->db->insert('wallets', ['user_id' => $userId, 'balance' => 0]);

            $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $this->db->insert('otp_codes', [
                'email' => $email, 'code' => $otp, 'purpose' => 'registration',
                'expires_at' => date('Y-m-d H:i:s', strtotime('+10 minutes')),
            ]);

            $mailer = new Mailer();
            $mailer->sendOTP($email, $otp);

            $this->db->commit();
            $this->audit('buyer_registered', 'user', $userId);

            Session::set('otp_email', $email);
            Session::flash('success', 'Check your email for the verification code.');
            $this->redirect('/verify-otp');
        } catch (Exception $e) {
            $this->db->rollback();
            Session::flash('danger', 'Registration failed. Please try again.');
            $this->redirect('/register/buyer');
        }
    }

    public function otpPage(): void {
        $email = Session::get('otp_email');
        if (!$email) { $this->redirect('/register'); }
        $this->view('auth.verify-otp', ['title' => 'Verify Email', 'email' => $email]);
    }

    public function verifyOtp(): void {
        $this->validateCsrf();
        $email = Session::get('otp_email');
        $code = $this->sanitize($this->input('otp', ''));

        if (!$email || empty($code)) {
            Session::flash('danger', 'Invalid request.');
            $this->redirect('/verify-otp');
        }

        $otp = $this->db->fetch(
            "SELECT * FROM otp_codes WHERE email = ? AND code = ? AND purpose = 'registration' AND used_at IS NULL AND expires_at > NOW() ORDER BY id DESC LIMIT 1",
            [$email, $code]
        );

        if (!$otp) {
            Session::flash('danger', 'Invalid or expired code. Please try again.');
            $this->redirect('/verify-otp');
        }

        // Mark OTP used
        $this->db->update('otp_codes', ['used_at' => date('Y-m-d H:i:s')], 'id = ?', [$otp['id']]);

        // Verify user email
        $user = $this->db->fetch("SELECT * FROM users WHERE email = ?", [$email]);
        if ($user) {
            $newStatus = ($user['role'] === 'buyer') ? 'active' : 'pending';
            $this->db->update('users', [
                'email_verified_at' => date('Y-m-d H:i:s'),
                'status' => $newStatus,
            ], 'id = ?', [$user['id']]);

            Session::remove('otp_email');

            if ($user['role'] === 'buyer') {
                // Buyer: active immediately
                $user['status'] = 'active';
                Session::login($user);
                Session::flash('success', 'Email verified! Welcome to GAMS.');
                $this->redirect('/buyer/dashboard');
            } else {
                // Farmer: pending staff approval
                Session::login($user);
                $this->redirect('/pending-approval');
            }
        }

        Session::flash('danger', 'User not found.');
        $this->redirect('/register');
    }

    public function forgotPasswordPage(): void {
        $this->view('auth.forgot-password', ['title' => 'Forgot Password']);
    }

    public function forgotPassword(): void {
        $this->validateCsrf();
        $email = $this->sanitize($this->input('email', ''));

        if (empty($email)) {
            Session::flash('danger', 'Please enter your email.');
            $this->redirect('/forgot-password');
        }

        $user = $this->db->fetch("SELECT * FROM users WHERE email = ?", [$email]);
        if ($user) {
            // Generate temp password
            $temp = bin2hex(random_bytes(4)); // 8 char random
            $this->db->update('users', [
                'password' => password_hash($temp, PASSWORD_BCRYPT),
                'must_change_password' => 1,
                'temp_password_flag' => 1,
            ], 'id = ?', [$user['id']]);

            $mailer = new Mailer();
            $mailer->sendTempPassword($email, $user['full_name'], $temp);
            $this->audit('password_reset_sent', 'user', $user['id']);
        }

        // Always show success (prevent email enumeration)
        Session::flash('success', 'If that email exists, a temporary password has been sent.');
        $this->redirect('/login');
    }

    public function changePasswordPage(): void {
        $this->requireAuth();
        $this->view('auth.change-password', ['title' => 'Change Password']);
    }

    public function changePassword(): void {
        $this->requireAuth();
        $this->validateCsrf();
        $newPwd = $this->input('new_password', '');
        $confirmPwd = $this->input('confirm_password', '');

        if (empty($newPwd) || strlen($newPwd) < 6) {
            Session::flash('danger', 'Password must be at least 6 characters.');
            $this->redirect('/change-password');
        }
        if ($newPwd !== $confirmPwd) {
            Session::flash('danger', 'Passwords do not match.');
            $this->redirect('/change-password');
        }

        $userId = Session::userId();
        $this->db->update('users', [
            'password' => password_hash($newPwd, PASSWORD_BCRYPT),
            'must_change_password' => 0,
            'temp_password_flag' => 0,
        ], 'id = ?', [$userId]);

        $user = $this->db->fetch("SELECT * FROM users WHERE id = ?", [$userId]);
        $mailer = new Mailer();
        $mailer->sendPasswordChanged($user['email'], $user['full_name']);
        $this->audit('password_changed', 'user', $userId);

        Session::flash('success', 'Password changed successfully!');
        $map = ['admin'=>'/admin/dashboard','office_head'=>'/staff/dashboard','staff'=>'/staff/dashboard','farmer'=>'/farmer/dashboard','buyer'=>'/buyer/dashboard'];
        $this->redirect($map[$user['role']] ?? '/');
    }

    public function pendingApproval(): void {
        $this->requireAuth();
        $user = $this->db->fetch("SELECT * FROM users WHERE id = ?", [Session::userId()]);
        if ($user['status'] === 'active') {
            $map = ['farmer'=>'/farmer/dashboard','buyer'=>'/buyer/dashboard'];
            $this->redirect($map[$user['role']] ?? '/');
        }
        $this->view('auth.pending-approval', ['title' => 'Pending Approval', 'user' => $user]);
    }

    public function logout(): void {
        $this->audit('logout', 'user', Session::userId());
        Session::destroy();
        session_start();
        $this->redirect('/');
    }

    /**
     * Shared validation for registration fields.
     * Returns an array of error messages (empty = valid).
     */
    private function validateRegistrationFields(string $name, string $email, string $phone, string $password): array {
        $errors = [];

        // Full Name: required, letters/spaces/Amharic characters only, min 3 chars
        if (empty($name)) {
            $errors[] = 'Full name is required.';
        } elseif (strlen($name) < 3) {
            $errors[] = 'Full name must be at least 3 characters.';
        } elseif (!preg_match('/^[\p{L}\s\.\-]+$/u', $name)) {
            $errors[] = 'Full name must contain only letters and spaces (no numbers or special characters).';
        }

        // Email: required, valid format
        if (empty($email)) {
            $errors[] = 'Email is required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }

        // Phone: required, Ethiopian format (09xxxxxxxx or +2519xxxxxxxx)
        if (empty($phone)) {
            $errors[] = 'Phone number is required.';
        } elseif (!preg_match('/^(\+251|0)(9|7)\d{8}$/', preg_replace('/\s+/', '', $phone))) {
            $errors[] = 'Phone number must be a valid Ethiopian number (e.g. 0912345678 or +251912345678).';
        }

        // Password: required, min 6 chars
        if (empty($password)) {
            $errors[] = 'Password is required.';
        } elseif (strlen($password) < 6) {
            $errors[] = 'Password must be at least 6 characters.';
        }

        return $errors;
    }
}
