<?php defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->file(APPPATH . 'controllers/retail/Login.php');
        Login::check_login();

        $this->load->model('General_model');

        $this->load->library([
            'session',
            'form_validation',
            'upload'
        ]);

        $this->load->helper([
            'url',
            'form'
        ]);
    }

    public function index()
    {
        $user_id = $this->session->userdata('retail_id');

        // Check if retail tables exist
        $has_retail_orders = $this->db->table_exists('retail_orders');
        $has_retail_products = $this->db->table_exists('retail_products');

        // REVENUE STATS
        if ($has_retail_orders) {
            $total_rev = $this->db
                ->select('SUM(total_amount) as total')
                ->where('retailer_id', $user_id)
                ->where('payment_status', 'paid')
                ->get('retail_orders')->row();
            $data['total_revenue'] = (float)($total_rev->total ?? 0);

            $today_rev = $this->db
                ->select('SUM(total_amount) as total')
                ->where('retailer_id', $user_id)
                ->where('payment_status', 'paid')
                ->where('DATE(created_at)', date('Y-m-d'))
                ->get('retail_orders')->row();
            $data['today_revenue'] = (float)($today_rev->total ?? 0);

            $month_rev = $this->db
                ->select('SUM(total_amount) as total')
                ->where('retailer_id', $user_id)
                ->where('payment_status', 'paid')
                ->where('MONTH(created_at)', date('m'))
                ->where('YEAR(created_at)', date('Y'))
                ->get('retail_orders')->row();
            $data['month_revenue'] = (float)($month_rev->total ?? 0);

            // ORDER STATS
            $data['total_orders'] = $this->db->where('retailer_id', $user_id)->count_all_results('retail_orders');
            $data['pending_orders'] = $this->db->where('retailer_id', $user_id)->where('status', 'pending')->count_all_results('retail_orders');
            $data['processing_orders'] = $this->db->where('retailer_id', $user_id)->where_in('status', ['processing', 'confirmed', 'shipped'])->count_all_results('retail_orders');
            $data['completed_orders'] = $this->db->where('retailer_id', $user_id)->where('status', 'delivered')->count_all_results('retail_orders');

            // RECENT ORDERS
            $this->db->select('retail_orders.*, retail_users.name as customer_name, retail_users.mobile');
            $this->db->from('retail_orders');
            $this->db->join('retail_users', 'retail_users.id = retail_orders.user_id', 'left');
            $this->db->where('retail_orders.retailer_id', $user_id);
            $this->db->order_by('retail_orders.id', 'DESC');
            $this->db->limit(8);
            $data['recent_orders'] = $this->db->get()->result_array();

            // REVENUE CHART DATA (Last 7 Days)
            $revenue_chart = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = date('Y-m-d', strtotime("-$i days"));
                $rev_row = $this->db
                    ->select('SUM(total_amount) as total')
                    ->where('retailer_id', $user_id)
                    ->where('payment_status', 'paid')
                    ->where('DATE(created_at)', $date)
                    ->get('retail_orders')->row();

                $revenue_chart[] = [
                    'date' => date('M d', strtotime($date)),
                    'amount' => (float)($rev_row->total ?? 0)
                ];
            }
            $data['revenue_chart'] = json_encode($revenue_chart);
        } else {
            $data['total_revenue'] = 0.0;
            $data['today_revenue'] = 0.0;
            $data['month_revenue'] = 0.0;
            $data['total_orders'] = 0;
            $data['pending_orders'] = 0;
            $data['processing_orders'] = 0;
            $data['completed_orders'] = 0;
            $data['recent_orders'] = [];
            
            $revenue_chart = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = date('Y-m-d', strtotime("-$i days"));
                $revenue_chart[] = [
                    'date' => date('M d', strtotime($date)),
                    'amount' => 0.0
                ];
            }
            $data['revenue_chart'] = json_encode($revenue_chart);
        }

        // PRODUCT STATS
        if ($has_retail_products) {
            $data['total_products'] = $this->db->where('user_id', $user_id)->count_all_results('retail_products');
            $data['active_products'] = $this->db->where('user_id', $user_id)->where('is_active', 1)->count_all_results('retail_products');
            $data['low_stock_count'] = $this->db->where('user_id', $user_id)->where('stock <', 100)->count_all_results('retail_products');
            $data['out_of_stock'] = $this->db->where('user_id', $user_id)->where('stock', 0)->count_all_results('retail_products');

            // LOW STOCK PRODUCTS
            $this->db->select('id, name, stock, image');
            $this->db->where('user_id', $user_id);
            $this->db->where('stock <', 100);
            $this->db->order_by('stock', 'ASC');
            $this->db->limit(5);
            $data['low_stock_products'] = $this->db->get('retail_products')->result_array();
        } else {
            $data['total_products'] = 0;
            $data['active_products'] = 0;
            $data['low_stock_count'] = 0;
            $data['out_of_stock'] = 0;
            $data['low_stock_products'] = [];
        }

        // CUSTOMER STATS (retail_users table role = 0)
        $data['total_customers'] = $this->db->where('role', 0)->count_all_results('retail_users');

        // ORDER STATUS CHART
        $data['order_status_chart'] = json_encode([
            'pending' => $data['pending_orders'],
            'processing' => $data['processing_orders'],
            'completed' => $data['completed_orders']
        ]);

        $data['page_title'] = 'Retailer Dashboard';

        $this->load->view('retail/header', $data);
        $this->load->view('retail/dashboard_view', $data);
        $this->load->view('retail/footer', $data);
    }

    /*
    |--------------------------------------------------------------------------
    | Edit/View Retail User Profile
    |--------------------------------------------------------------------------
    */
    public function profile()
    {
        $user_id = $this->session->userdata('retail_id');
        $user = $this->General_model->getOne('retail_users', array('id' => $user_id));

        if (!$user) {
            redirect('retail/admin/login');
        }

        if ($this->input->post()) {
            $this->form_validation->set_rules(
                'name',
                'Name',
                'required|min_length[2]|max_length[100]'
            );

            $this->form_validation->set_rules(
                'shop_name',
                'Shop Name',
                'required|min_length[2]|max_length[150]'
            );

            $this->form_validation->set_rules(
                'email',
                'Email',
                'required|valid_email'
            );

            $this->form_validation->set_rules(
                'mobile',
                'Mobile Number',
                'required|numeric|min_length[10]|max_length[15]'
            );

            if ($this->input->post('password')) {
                $this->form_validation->set_rules(
                    'password',
                    'Password',
                    'min_length[6]'
                );

                $this->form_validation->set_rules(
                    'confirm_password',
                    'Confirm Password',
                    'matches[password]'
                );
            }

            if ($this->form_validation->run() == TRUE) {
                // Email uniqueness check excluding current user
                $email = trim($this->input->post('email', TRUE));
                $email_exists = $this->General_model->getOne('retail_users', array(
                    'email' => $email,
                    'id !=' => $user_id
                ));

                if ($email_exists) {
                    $data['error'] = 'Email is already used by another account';
                } else {
                    $image = $user->image;

                    if (!empty($_FILES['image']['name'])) {
                        @mkdir('./uploads/profile/', 0777, TRUE);

                        $config['upload_path']   = './uploads/profile/';
                        $config['allowed_types'] = 'jpg|jpeg|png|webp';
                        $config['max_size']      = 2048;
                        $config['file_name']     = 'retail_profile_' . $user_id . '_' . time();

                        $this->upload->initialize($config);

                        if ($this->upload->do_upload('image')) {
                            if (!empty($user->image) && file_exists('./uploads/profile/' . $user->image)) {
                                @unlink('./uploads/profile/' . $user->image);
                            }
                            $image = $this->upload->data('file_name');
                        }
                    }

                    $update_data = array(
                        'name'       => $this->input->post('name', TRUE),
                        'shop_name'  => $this->input->post('shop_name', TRUE),
                        'email'      => $email,
                        'mobile'     => $this->input->post('mobile', TRUE),
                        'address'    => $this->input->post('address', TRUE),
                        'image'      => $image,
                        'updated_at' => date('Y-m-d H:i:s')
                    );

                    if ($this->input->post('password')) {
                        $update_data['password'] = password_hash(
                            $this->input->post('password'),
                            PASSWORD_DEFAULT
                        );
                    }

                    $this->General_model->update('retail_users', array('id' => $user_id), $update_data);

                    // Update session
                    $this->session->set_userdata('retail_name', $update_data['name']);
                    $this->session->set_userdata('retail_email', $update_data['email']);
                    $this->session->set_userdata('retail_shop_name', $update_data['shop_name']);
                    $this->session->set_userdata('retail_image', $image);

                    $this->session->set_flashdata('success', 'Profile Updated Successfully.');
                    redirect('retail/admin/profile');
                }
            } else {
                $data['error'] = validation_errors();
            }
        }

        $data['user'] = $this->General_model->getOne('retail_users', array('id' => $user_id));
        $data['page_title'] = 'Retailer Profile';

        $this->load->view('retail/header', $data);
        $this->load->view('retail/profile_view', $data);
        $this->load->view('retail/footer', $data);
    }
}
