<?php defined('BASEPATH') or exit('No direct script access allowed');

class Profile extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library(array('session', 'form_validation', 'pagination'));
        $this->load->helper(array('url', 'form'));
        $this->load->database();

        // Strict authentication check
        if (!$this->session->userdata('retail_logged_in') || !$this->session->userdata('retail_id')) {
            redirect('login');
        }
    }

    private function get_logged_in_user_id()
    {
        return (int) $this->session->userdata('retail_id');
    }

    public function index()
    {
        $user_id = $this->get_logged_in_user_id();

        // 1. Fetch profile info
        $data['user'] = $this->db->get_where('retail_users', array('id' => $user_id))->row();

        // 2. Fetch saved addresses (default first)
        $data['addresses'] = $this->db
            ->order_by('is_default', 'DESC')
            ->order_by('id', 'DESC')
            ->get_where('retail_user_addresses', array('user_id' => $user_id))
            ->result();

        // 3. Paginated orders (newest first)
        $config = array();
        $config['base_url'] = site_url('profile');
        $config['total_rows'] = $this->db->where('user_id', $user_id)->where('is_deleted_by_user', 0)->count_all_results('retail_orders');
        $config['per_page'] = 5;
        $config['page_query_string'] = TRUE;
        $config['query_string_segment'] = 'page';
        $config['reuse_query_string'] = TRUE;

        // Custom pagination styling (Bootstrap 5 dark theme compatible)
        $config['full_tag_open'] = '<nav><ul class="pagination pagination-sm justify-content-center">';
        $config['full_tag_close'] = '</ul></nav>';
        $config['first_tag_open'] = '<li class="page-item">';
        $config['first_tag_close'] = '</li>';
        $config['last_tag_open'] = '<li class="page-item">';
        $config['last_tag_close'] = '</li>';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="page-item active"><span class="page-link" style="background-color:#dc2626; border-color:#dc2626;">';
        $config['cur_tag_close'] = '</span></li>';
        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';
        $config['attributes'] = array('class' => 'page-link bg-dark text-white border-secondary');

        $this->pagination->initialize($config);

        $page = $this->input->get('page') ? (int) $this->input->get('page') : 0;

        $this->db->select('ro.*, COUNT(roi.id) as total_item_types');
        $this->db->from('retail_orders ro');
        $this->db->join('retail_order_items roi', 'ro.id = roi.order_id', 'left');
        $this->db->where('ro.user_id', $user_id);
        $this->db->where('ro.is_deleted_by_user', 0);
        $this->db->group_by('ro.id');
        $this->db->order_by('ro.id', 'DESC');
        $this->db->limit($config['per_page'], $page);
        
        $data['orders'] = $this->db->get()->result();

        // Also fetch product preview string for each order
        foreach ($data['orders'] as $order) {
            $items = $this->db->select('product_name, quantity')
                ->get_where('retail_order_items', array('order_id' => $order->id))
                ->result();
            
            $summary_arr = array();
            foreach ($items as $item) {
                $summary_arr[] = $item->product_name . ' (Qty: ' . $item->quantity . ')';
            }
            $order->item_summary = implode(', ', $summary_arr);
        }

        $data['cart_count'] = $this->db->where('user_id', $user_id)->count_all_results('retail_cart_items');

        // Set default active tab
        $data['active_tab'] = $this->input->get('tab') ? trim($this->input->get('tab')) : 'profile';

        $this->load->view('header', $data);
        $this->load->view('profile_view', $data);
        $this->load->view('footer', $data);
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

    public function update_profile()
    {
        $user_id = $this->get_logged_in_user_id();

        // Set validation rules
        $this->form_validation->set_rules('name', 'Name', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|max_length[150]');
        $this->form_validation->set_rules('mobile', 'Mobile', 'required|trim|numeric|exact_length[10]');
        $this->form_validation->set_rules('shop_name', 'Shop Name', 'trim|max_length[150]');
        $this->form_validation->set_rules('gst_number', 'GST Number', 'trim|max_length[20]');
        $this->form_validation->set_rules('address', 'Address', 'trim|max_length[500]');

        if ($this->form_validation->run() === FALSE) {
            $this->send_json_response(FALSE, validation_errors());
            return;
        }

        // Email and mobile uniqueness check
        $exists_email = $this->db->where('email', $this->input->post('email', TRUE))
            ->where('id !=', $user_id)
            ->get('retail_users')
            ->row();
        
        if ($exists_email) {
            $this->send_json_response(FALSE, 'Email address is already registered.');
            return;
        }

        $exists_mobile = $this->db->where('mobile', $this->input->post('mobile', TRUE))
            ->where('id !=', $user_id)
            ->get('retail_users')
            ->row();

        if ($exists_mobile) {
            $this->send_json_response(FALSE, 'Mobile number is already registered.');
            return;
        }

        $data = array(
            'name'       => trim($this->input->post('name', TRUE)),
            'email'      => trim($this->input->post('email', TRUE)),
            'mobile'     => trim($this->input->post('mobile', TRUE)),
            'shop_name'  => trim($this->input->post('shop_name', TRUE)) ?: null,
            'gst_number' => trim($this->input->post('gst_number', TRUE)) ?: null,
            'address'    => trim($this->input->post('address', TRUE)) ?: null,
            'updated_at' => date('Y-m-d H:i:s')
        );

        $this->db->where('id', $user_id)->update('retail_users', $data);

        // Update session info
        $this->session->set_userdata('retail_name', $data['name']);
        $this->session->set_userdata('retail_email', $data['email']);
        $this->session->set_userdata('retail_shop_name', $data['shop_name']);

        $this->send_json_response(TRUE, 'Profile updated successfully.');
    }

    public function upload_avatar()
    {
        $user_id = $this->get_logged_in_user_id();

        // Ensure directory exists
        $upload_dir = './uploads/profile/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $config['upload_path']   = $upload_dir;
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['max_size']      = 2048; // 2MB
        $config['encrypt_name']  = TRUE;

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('avatar')) {
            $this->send_json_response(FALSE, $this->upload->display_errors('', ''));
            return;
        }

        $upload_data = $this->upload->data();
        $file_name = $upload_data['file_name'];

        // Get old avatar
        $user = $this->db->get_where('retail_users', array('id' => $user_id))->row();
        if ($user && !empty($user->image)) {
            $old_path = $upload_dir . $user->image;
            if (file_exists($old_path)) {
                @unlink($old_path);
            }
        }

        // Update database
        $this->db->where('id', $user_id)->update('retail_users', array('image' => $file_name, 'updated_at' => date('Y-m-d H:i:s')));
        $this->session->set_userdata('retail_image', $file_name);

        $this->send_json_response(TRUE, 'Profile photo uploaded successfully.', array('image_url' => base_url('uploads/profile/' . $file_name)));
    }

    public function add_address()
    {
        $user_id = $this->get_logged_in_user_id();

        $this->form_validation->set_rules('full_name', 'Full Name', 'required|trim|max_length[150]');
        $this->form_validation->set_rules('mobile', 'Mobile', 'required|trim|numeric|exact_length[10]');
        $this->form_validation->set_rules('address_line1', 'Address Line 1', 'required|trim|max_length[255]');
        $this->form_validation->set_rules('address_line2', 'Address Line 2', 'trim|max_length[255]');
        $this->form_validation->set_rules('landmark', 'Landmark', 'trim|max_length[150]');
        $this->form_validation->set_rules('city', 'City', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('state', 'State', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('pincode', 'Pincode', 'required|trim|numeric|exact_length[6]');

        if ($this->form_validation->run() === FALSE) {
            $this->send_json_response(FALSE, validation_errors());
            return;
        }

        $is_default = $this->input->post('is_default') ? 1 : 0;

        $data = array(
            'user_id'       => $user_id,
            'full_name'     => trim($this->input->post('full_name', TRUE)),
            'mobile'        => trim($this->input->post('mobile', TRUE)),
            'address_line1' => trim($this->input->post('address_line1', TRUE)),
            'address_line2' => trim($this->input->post('address_line2', TRUE)) ?: null,
            'landmark'      => trim($this->input->post('landmark', TRUE)) ?: null,
            'city'          => trim($this->input->post('city', TRUE)),
            'state'         => trim($this->input->post('state', TRUE)),
            'pincode'       => trim($this->input->post('pincode', TRUE)),
            'country'       => 'India',
            'is_default'    => $is_default,
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s')
        );

        $this->db->trans_start();

        if ($is_default === 1) {
            // Unset all other defaults
            $this->db->where('user_id', $user_id)->update('retail_user_addresses', array('is_default' => 0));
        } else {
            // If this is the first address, make it default automatically
            $count = $this->db->where('user_id', $user_id)->count_all_results('retail_user_addresses');
            if ($count === 0) {
                $data['is_default'] = 1;
            }
        }

        $this->db->insert('retail_user_addresses', $data);
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->send_json_response(FALSE, 'Database transaction failed.');
        } else {
            $this->send_json_response(TRUE, 'Address added successfully.');
        }
    }

    public function edit_address($id)
    {
        $user_id = $this->get_logged_in_user_id();
        $id = (int) $id;

        // Verify ownership
        $address = $this->db->get_where('retail_user_addresses', array('id' => $id, 'user_id' => $user_id))->row();
        if (!$address) {
            $this->send_json_response(FALSE, 'Address not found or unauthorized.');
            return;
        }

        if ($this->input->method() === 'get') {
            // Return address data as JSON for the edit modal/form
            $this->send_json_response(TRUE, 'Address loaded.', array('address' => $address));
            return;
        }

        $this->form_validation->set_rules('full_name', 'Full Name', 'required|trim|max_length[150]');
        $this->form_validation->set_rules('mobile', 'Mobile', 'required|trim|numeric|exact_length[10]');
        $this->form_validation->set_rules('address_line1', 'Address Line 1', 'required|trim|max_length[255]');
        $this->form_validation->set_rules('address_line2', 'Address Line 2', 'trim|max_length[255]');
        $this->form_validation->set_rules('landmark', 'Landmark', 'trim|max_length[150]');
        $this->form_validation->set_rules('city', 'City', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('state', 'State', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('pincode', 'Pincode', 'required|trim|numeric|exact_length[6]');

        if ($this->form_validation->run() === FALSE) {
            $this->send_json_response(FALSE, validation_errors());
            return;
        }

        $is_default = $this->input->post('is_default') ? 1 : 0;

        $data = array(
            'full_name'     => trim($this->input->post('full_name', TRUE)),
            'mobile'        => trim($this->input->post('mobile', TRUE)),
            'address_line1' => trim($this->input->post('address_line1', TRUE)),
            'address_line2' => trim($this->input->post('address_line2', TRUE)) ?: null,
            'landmark'      => trim($this->input->post('landmark', TRUE)) ?: null,
            'city'          => trim($this->input->post('city', TRUE)),
            'state'         => trim($this->input->post('state', TRUE)),
            'pincode'       => trim($this->input->post('pincode', TRUE)),
            'is_default'    => $is_default,
            'updated_at'    => date('Y-m-d H:i:s')
        );

        $this->db->trans_start();

        if ($is_default === 1) {
            // Unset all other defaults for this user
            $this->db->where('user_id', $user_id)->update('retail_user_addresses', array('is_default' => 0));
        }

        $this->db->where('id', $id)->where('user_id', $user_id)->update('retail_user_addresses', $data);
        
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->send_json_response(FALSE, 'Database transaction failed.');
        } else {
            $this->send_json_response(TRUE, 'Address updated successfully.');
        }
    }

    public function delete_address($id)
    {
        $user_id = $this->get_logged_in_user_id();
        $id = (int) $id;

        // Verify ownership
        $address = $this->db->get_where('retail_user_addresses', array('id' => $id, 'user_id' => $user_id))->row();
        if (!$address) {
            $this->send_json_response(FALSE, 'Address not found or unauthorized.');
            return;
        }

        $this->db->trans_start();
        $this->db->where('id', $id)->where('user_id', $user_id)->delete('retail_user_addresses');

        // If we deleted the default address, make the newest remaining address default
        if ($address->is_default == 1) {
            $next_address = $this->db
                ->order_by('id', 'DESC')
                ->get_where('retail_user_addresses', array('user_id' => $user_id), 1)
                ->row();
            
            if ($next_address) {
                $this->db->where('id', $next_address->id)->update('retail_user_addresses', array('is_default' => 1));
            }
        }
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->send_json_response(FALSE, 'Database transaction failed.');
        } else {
            $this->send_json_response(TRUE, 'Address deleted successfully.');
        }
    }

    public function set_default_address($id)
    {
        $user_id = $this->get_logged_in_user_id();
        $id = (int) $id;

        // Verify ownership
        $address = $this->db->get_where('retail_user_addresses', array('id' => $id, 'user_id' => $user_id))->row();
        if (!$address) {
            $this->send_json_response(FALSE, 'Address not found or unauthorized.');
            return;
        }

        $this->db->trans_start();
        // Unset all other defaults
        $this->db->where('user_id', $user_id)->update('retail_user_addresses', array('is_default' => 0));
        // Set this as default
        $this->db->where('id', $id)->where('user_id', $user_id)->update('retail_user_addresses', array('is_default' => 1));
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->send_json_response(FALSE, 'Database transaction failed.');
        } else {
            $this->send_json_response(TRUE, 'Default address set successfully.');
        }
    }

    public function invoice($order_id)
    {
        $user_id = $this->get_logged_in_user_id();
        $order_id = (int) $order_id;

        // Fetch order belonging to user
        $order = $this->db->get_where('retail_orders', array('id' => $order_id, 'user_id' => $user_id))->row();
        if (!$order) {
            show_404();
        }

        // Fetch address
        $address = $this->db->get_where('retail_user_addresses', array('id' => $order->address_id))->row();
        // Fetch user profile info
        $user = $this->db->get_where('retail_users', array('id' => $user_id))->row();

        // Fetch order items and HSN codes
        $this->db->select('roi.*, rp.hsn_code');
        $this->db->from('retail_order_items roi');
        $this->db->join('retail_products rp', 'roi.product_id = rp.id', 'left');
        $this->db->where('roi.order_id', $order_id);
        $items = $this->db->get()->result();

        $data['order'] = $order;
        $data['address'] = $address;
        $data['user'] = $user;
        $data['items'] = $items;

        $this->load->view('invoice_view', $data);
    }

    public function cancel_order($order_id)
    {
        $user_id = $this->get_logged_in_user_id();
        $order_id = (int) $order_id;

        // Verify ownership and valid cancellation statuses (pending or processing)
        $order = $this->db->get_where('retail_orders', array('id' => $order_id, 'user_id' => $user_id))->row();
        if (!$order) {
            $this->send_json_response(FALSE, 'Order not found.');
            return;
        }

        if (!in_array($order->status, array('pending', 'processing'))) {
            $this->send_json_response(FALSE, 'Only pending or processing orders can be cancelled.');
            return;
        }

        // Start transaction
        $this->db->trans_start();

        // 1. Update order status to cancelled
        $this->db->where('id', $order_id)->update('retail_orders', array(
            'status'     => 'cancelled',
            'updated_at' => date('Y-m-d H:i:s')
        ));

        // 2. Log change to retail_order_status_history
        $this->db->insert('retail_order_status_history', array(
            'order_id'   => $order_id,
            'status'     => 'cancelled',
            'remarks'    => 'Order cancelled by customer.',
            'changed_by' => 'User ' . $user_id,
            'created_at' => date('Y-m-d H:i:s')
        ));

        // 3. Restore product stocks
        $items = $this->db->get_where('retail_order_items', array('order_id' => $order_id))->result();
        foreach ($items as $item) {
            $product = $this->db->get_where('retail_products', array('id' => $item->product_id))->row();
            if ($product) {
                $new_stock = $product->stock + $item->quantity;
                $this->db->where('id', $item->product_id)->update('retail_products', array('stock' => $new_stock));
            }
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->send_json_response(FALSE, 'Failed to cancel the order. Please try again.');
        } else {
            $this->send_json_response(TRUE, 'Order cancelled successfully and stock restored.');
        }
    }

    public function delete_order($order_id)
    {
        $user_id = $this->get_logged_in_user_id();
        $order_id = (int) $order_id;

        // Verify ownership
        $order = $this->db->get_where('retail_orders', array('id' => $order_id, 'user_id' => $user_id))->row();
        if (!$order) {
            $this->send_json_response(FALSE, 'Order not found.');
            return;
        }

        // Soft delete for customer by setting is_deleted_by_user = 1
        $update = $this->db->where('id', $order_id)->update('retail_orders', array(
            'is_deleted_by_user' => 1,
            'updated_at'         => date('Y-m-d H:i:s')
        ));

        if ($update) {
            $this->send_json_response(TRUE, 'Order removed from your profile.');
        } else {
            $this->send_json_response(FALSE, 'Failed to remove the order. Please try again.');
        }
    }

    public function get_order_details($order_id)
    {
        $user_id = $this->get_logged_in_user_id();
        $order_id = (int) $order_id;

        // Verify order belonging to user
        $order = $this->db->get_where('retail_orders', array('id' => $order_id, 'user_id' => $user_id))->row();
        if (!$order) {
            $this->send_json_response(FALSE, 'Order not found.');
            return;
        }

        // Fetch address
        $address = $this->db->get_where('retail_user_addresses', array('id' => $order->address_id))->row();

        // Fetch order items
        $this->db->select('roi.*, rp.hsn_code');
        $this->db->from('retail_order_items roi');
        $this->db->join('retail_products rp', 'roi.product_id = rp.id', 'left');
        $this->db->where('roi.order_id', $order_id);
        $items = $this->db->get()->result();

        // Live track with Shiprocket if synced
        $tracking_info = null;
        if (!empty($order->shiprocket_shipment_id)) {
            try {
                $this->load->library('shiprocket');
                $track_res = $this->shiprocket->track_order($order_id);
                if (!empty($track_res['status']) && !empty($track_res['data'])) {
                    $tracking_info = $track_res['data'];
                    
                    // Update tracking status locally in DB if available
                    if (!empty($tracking_info['tracking_data']['shipment_track'][0]['current_status'])) {
                        $current_status = $tracking_info['tracking_data']['shipment_track'][0]['current_status'];
                        $this->db->where('id', $order_id)->update('orders', ['tracking_status' => $current_status]);
                        $this->db->where('id', $order_id)->update('retail_orders', ['tracking_status' => $current_status]);
                        $order->tracking_status = $current_status;
                    }
                }
            } catch (Exception $e) {
                log_message('error', 'Shiprocket tracking fetch failed in Profile: ' . $e->getMessage());
            }
        }

        $this->send_json_response(TRUE, 'Order details fetched successfully', [
            'order' => $order,
            'address' => $address,
            'items' => $items,
            'tracking' => $tracking_info
        ]);
    }
}

