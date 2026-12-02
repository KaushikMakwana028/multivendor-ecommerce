<?php defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('General_model');
        $this->load->library(array('session', 'form_validation'));
        $this->load->helper(array('url', 'form'));
    }

    private function redirect_if_logged()
    {
        if ($this->session->userdata('retail_id')) {
            redirect('/');
        }
    }

    public function login()
    {
        $this->redirect_if_logged();
        $this->load->view('login_view');
    }

    public function register()
    {
        $this->redirect_if_logged();
        $this->load->view('register_view');
    }

    public function logout()
    {
        $this->session->unset_userdata('retail_id');
        $this->session->unset_userdata('retail_name');
        $this->session->unset_userdata('retail_email');
        $this->session->unset_userdata('retail_role');
        $this->session->unset_userdata('retail_shop_name');
        $this->session->unset_userdata('retail_image');
        $this->session->unset_userdata('retail_logged_in');

        $this->session->sess_destroy();
        redirect('/');
    }

    private function send_json_response($status, $message, $extra = [])
    {
        $response = array_merge([
            'success' => $status,
            'message' => $message,
            'csrf_name' => $this->security->get_csrf_token_name(),
            'csrf_hash' => $this->security->get_csrf_hash()
        ], $extra);
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }

    public function send_login_otp()
    {
        $mobile = trim($this->input->post('mobile', TRUE) ?? '');
        
        if (empty($mobile)) {
            $this->send_json_response(FALSE, 'Mobile number is required.');
            return;
        }
        
        if (!is_numeric($mobile) || strlen($mobile) !== 10) {
            $this->send_json_response(FALSE, 'Please enter a valid 10-digit mobile number.');
            return;
        }

        // Direct login bypass
        $bypass_numbers = array('9099780463', '8128966157', '8160348894');
        if (in_array($mobile, $bypass_numbers)) {
            $user = $this->General_model->getOne('retail_users', array('mobile' => $mobile, 'is_active' => 1));
            if (!$user) {
                $u = $this->General_model->getOne('users', array('mobile' => $mobile));
                $new_id = $this->General_model->insert('retail_users', array(
                    'name'       => $u ? $u->name : 'Retail User',
                    'shop_name'  => $u ? $u->shop_name : '',
                    'email'      => $u ? $u->email : $mobile . '@retail.com',
                    'mobile'     => $mobile,
                    'password'   => '',
                    'role'       => 0,
                    'is_active'  => 1,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ));
                $user = $this->General_model->getOne('retail_users', array('id' => $new_id));
            }
            $this->do_login_session($user);
            $this->send_json_response(TRUE, 'Direct login allowed.', array('direct_login' => TRUE, 'redirect' => site_url('/')));
            return;
        }

        // Check if user exists and has active status in retail_users
        $user = $this->General_model->getOne('retail_users', array('mobile' => $mobile, 'is_active' => 1));
        if (!$user) {
            $this->send_json_response(FALSE, 'This mobile number is not registered. Please register first.');
            return;
        }

        // Generate OTP
        $otp = (string) random_int(100000, 999999);

        // Clear old OTPs
        $this->db->where('user_id', (int) $user->id)->delete('user_login_otps');

        // Insert new OTP
        $this->db->insert('user_login_otps', array(
            'user_id'    => (int) $user->id,
            'otp'        => $otp,
            'expires_at' => date('Y-m-d H:i:s', strtotime('+5 minutes')),
        ));

        // Send SMS
        $this->send_otp_via_sms($mobile, $otp);

        $this->send_json_response(TRUE, 'OTP sent successfully to your mobile number.');
    }

    public function verify_login_otp()
    {
        $mobile = trim($this->input->post('mobile', TRUE) ?? '');
        $otp    = trim($this->input->post('otp', TRUE) ?? '');

        if (empty($mobile)) {
            $this->send_json_response(FALSE, 'Mobile number is required.');
            return;
        }

        // Check if user exists and has active status in retail_users
        $user = $this->General_model->getOne('retail_users', array('mobile' => $mobile, 'is_active' => 1));
        if (!$user) {
            $this->send_json_response(FALSE, 'User not found or inactive.');
            return;
        }

        $bypass_numbers = array('9099780463', '8128966157', '8160348894');
        if (in_array($mobile, $bypass_numbers)) {
            // Direct login bypass
            $user = $this->General_model->getOne('retail_users', array('mobile' => $mobile, 'is_active' => 1));
            if (!$user) {
                $user = $this->General_model->getOne('retail_users', array('mobile' => $mobile));
            }
            if ($user) {
                $this->do_login_session($user);
                $this->send_json_response(TRUE, 'Login successful.', array('redirect' => site_url('/')));
                return;
            }
        }

        if (empty($otp)) {
            $this->send_json_response(FALSE, 'OTP is required.');
            return;
        }

        // Verify OTP
        $otp_row = $this->db
            ->where('user_id', (int) $user->id)
            ->where('otp', $otp)
            ->where('expires_at >=', date('Y-m-d H:i:s'))
            ->order_by('id', 'DESC')
            ->get('user_login_otps')
            ->row();

        if (!$otp_row) {
            $this->send_json_response(FALSE, 'OTP is incorrect or has expired.');
            return;
        }

        // Clean up OTP
        $this->db->where('id', $otp_row->id)->delete('user_login_otps');

        // Log in session
        $this->do_login_session($user);

        $this->send_json_response(TRUE, 'Login successful.', array('redirect' => site_url('/')));
    }

    public function send_register_otp()
    {
        $name      = trim($this->input->post('name', TRUE) ?? '');
        $shop_name = trim($this->input->post('shop_name', TRUE) ?? '');
        $email     = trim($this->input->post('email', TRUE) ?? '');
        $mobile    = trim($this->input->post('mobile', TRUE) ?? '');

        // Validation (shop_name is optional for customers)
        if (empty($name) || empty($email) || empty($mobile)) {
            $this->send_json_response(FALSE, 'Name, email, and mobile number are required.');
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->send_json_response(FALSE, 'Please enter a valid email address.');
            return;
        }

        if (!is_numeric($mobile) || strlen($mobile) !== 10) {
            $this->send_json_response(FALSE, 'Please enter a valid 10-digit mobile number.');
            return;
        }

        // Check if email or mobile exists in retail_users
        $exists_email = $this->General_model->getOne('retail_users', array('email' => $email));
        if ($exists_email) {
            $this->send_json_response(FALSE, 'Email is already registered.');
            return;
        }

        $exists_mobile = $this->General_model->getOne('retail_users', array('mobile' => $mobile));
        if ($exists_mobile) {
            $this->send_json_response(FALSE, 'Mobile number is already registered.');
            return;
        }

        // Direct registration bypass
        if (in_array($mobile, array('9099780463', '8128966157', '8160348894'))) {
            $this->send_json_response(TRUE, 'Direct registration allowed.', array('direct_register' => TRUE));
            return;
        }

        // Generate OTP
        $otp = (string) random_int(100000, 999999);

        // Clear old registration OTPs for this mobile
        $this->db->where('mobile', $mobile)->delete('user_registration_otps');

        // Insert new OTP and user_data json
        $user_data = array(
            'name'       => $name,
            'shop_name'  => $shop_name,
            'email'      => $email,
            'mobile'     => $mobile,
            'password'   => '',
            'role'       => 0,
            'is_active'  => 1
        );

        $this->db->insert('user_registration_otps', array(
            'mobile'     => $mobile,
            'otp'        => $otp,
            'user_data'  => json_encode($user_data),
            'expires_at' => date('Y-m-d H:i:s', strtotime('+5 minutes'))
        ));

        // Send SMS
        $this->send_otp_via_sms($mobile, $otp);

        $this->send_json_response(TRUE, 'OTP sent successfully to your mobile number.');
    }

    public function verify_register_otp()
    {
        $mobile = trim($this->input->post('mobile', TRUE) ?? '');
        $otp    = trim($this->input->post('otp', TRUE) ?? '');

        if (empty($mobile)) {
            $this->send_json_response(FALSE, 'Mobile number is required.');
            return;
        }

        // If direct registration (mobile 9099780463, 8128966157, 8160348894)
        if (in_array($mobile, array('9099780463', '8128966157', '8160348894'))) {
            // Check if already registered
            $exists = $this->General_model->getOne('retail_users', array('mobile' => $mobile));
            if ($exists) {
                $this->send_json_response(FALSE, 'Mobile number is already registered.');
                return;
            }

            // Read the other fields sent by JS
            $name      = trim($this->input->post('name', TRUE) ?? '');
            $shop_name = trim($this->input->post('shop_name', TRUE) ?? '');
            $email     = trim($this->input->post('email', TRUE) ?? '');

            $insert_data = array(
                'name'       => $name,
                'shop_name'  => $shop_name,
                'email'      => $email,
                'mobile'     => $mobile,
                'password'   => '',
                'role'       => 0,
                'is_active'  => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            );

            $insert_id = $this->General_model->insert('retail_users', $insert_data);
            if ($insert_id) {
                $user = $this->General_model->getOne('retail_users', array('id' => $insert_id));
                $this->do_login_session($user);
                $this->send_json_response(TRUE, 'Registration and Login successful.', array('redirect' => site_url('/')));
            } else {
                $this->send_json_response(FALSE, 'Registration failed.');
            }
            return;
        }

        if (empty($otp)) {
            $this->send_json_response(FALSE, 'OTP is required.');
            return;
        }

        // Verify OTP
        $otp_row = $this->db
            ->where('mobile', $mobile)
            ->where('otp', $otp)
            ->where('expires_at >=', date('Y-m-d H:i:s'))
            ->order_by('id', 'DESC')
            ->get('user_registration_otps')
            ->row();

        if (!$otp_row) {
            $this->send_json_response(FALSE, 'OTP is incorrect or has expired.');
            return;
        }

        // Retrieve user_data
        $user_data = json_decode($otp_row->user_data, true);
        if (!$user_data) {
            $this->send_json_response(FALSE, 'Registration data is corrupted or invalid.');
            return;
        }

        // Insert user
        $insert_data = array(
            'name'       => $user_data['name'],
            'shop_name'  => $user_data['shop_name'],
            'email'      => $user_data['email'],
            'mobile'     => $user_data['mobile'],
            'password'   => $user_data['password'],
            'role'       => $user_data['role'] ?? 0,
            'is_active'  => $user_data['is_active'] ?? 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        $insert_id = $this->General_model->insert('retail_users', $insert_data);

        if ($insert_id) {
            // Clean up registration OTP
            $this->db->where('id', $otp_row->id)->delete('user_registration_otps');

            // Log in user
            $user = $this->General_model->getOne('retail_users', array('id' => $insert_id));
            $this->do_login_session($user);

            $this->send_json_response(TRUE, 'Registration successful.', array('redirect' => site_url('/')));
        } else {
            $this->send_json_response(FALSE, 'Registration failed. Please try again.');
        }
    }

    private function do_login_session($user)
    {
        $session_data = array(
            'retail_id'    => $user->id,
            'retail_name'  => $user->name,
            'retail_email' => $user->email,
            'retail_role'  => $user->role,
            'retail_shop_name' => $user->shop_name,
            'retail_image' => $user->image,
            'retail_logged_in' => TRUE
        );

        $this->session->set_userdata($session_data);

        // Merge guest session cart into database retail_cart_items table
        $guest_cart = $this->session->userdata('cart');
        if (!empty($guest_cart) && is_array($guest_cart)) {
            foreach ($guest_cart as $item) {
                $pid = (int) $item['product_id'];
                $qty = (int) $item['quantity'];

                // Get product stock
                $product = $this->db->get_where('retail_products', array('id' => $pid, 'is_active' => 1))->row();
                if (!$product) continue;

                // Check if already in user's cart in DB
                $existing = $this->db->get_where('retail_cart_items', array('user_id' => $user->id, 'product_id' => $pid))->row();
                if ($existing) {
                    $new_qty = min($existing->quantity + $qty, $product->stock);
                    $this->db->where('id', $existing->id)->update('retail_cart_items', array('quantity' => $new_qty, 'updated_at' => date('Y-m-d H:i:s')));
                } else {
                    $new_qty = min($qty, $product->stock);
                    $this->db->insert('retail_cart_items', array(
                        'user_id'    => $user->id,
                        'product_id' => $pid,
                        'quantity'   => $new_qty,
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s')
                    ));
                }
            }
            // Clear guest cart session
            $this->session->unset_userdata('cart');
        }
    }

    private function send_otp_via_sms(string $mobileNo, string $otp): bool
    {
        $cleanMobile = substr(preg_replace('/[^0-9]/', '', $mobileNo), -10);
        if (in_array($cleanMobile, array('9099780463', '8128966157', '8160348894'), true)) {
            return true;
        }

        $message = "Hi $mobileNo\n\nYour Verification OTP is $otp Do not share this OTP with anyone for security reasons.\n\nRegards\nOMKARENT";

        $params = [
            'user'     => 'Fitcketsp',
            'key'      => '81a6b2f99cXX',
            'mobile'   => '91' . $mobileNo,
            'message'  => $message,
            'senderid' => 'OENTER',
            'accusage' => '1',
            'entityid' => '1401487200000053882',
            'tempid'   => '1407168611506367587',
        ];

        $url = 'http://mobicomm.dove-sms.com/submitsms.jsp?' . http_build_query($params);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            log_message('error', 'OTP SMS cURL Error: ' . curl_error($ch));
            curl_close($ch);
            return false;
        }

        curl_close($ch);
        log_message('info', "OTP sent to $mobileNo. Response: $response");

        return true;
    }
}
