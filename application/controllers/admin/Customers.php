<?php defined('BASEPATH') or exit('No direct script access allowed');

class Customers extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->file(APPPATH . 'controllers/admin/Login.php');
        Login::check_login();

        $this->load->model('General_model');
        $this->load->library(array(
            'session',
            'form_validation'
        ));

        $this->load->helper(array(
            'url',
            'form'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Customers List
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $search = trim($this->input->get('search', true) ?? '');
        $status = $this->input->get('status', true);
        $sort   = trim($this->input->get('sort', true) ?? 'newest');
        $page   = (int)($this->input->get('page', true) ?: 1);
        $limit  = 10;
        $offset = ($page - 1) * $limit;

        $this->db->select('users.*, 
            COUNT(DISTINCT orders.id) as total_orders, 
            COALESCE(SUM(CASE WHEN orders.status != "cancelled" THEN orders.total_amount ELSE 0 END), 0) as total_spent,
            MAX(orders.created_at) as last_order_date');
        $this->db->from('users');
        $this->db->join('orders', 'orders.user_id = users.id', 'left');
        $this->db->where('users.role', 0); // Customer role

        if ($search !== '') {
            $this->db->group_start()
                ->like('users.name', $search)
                ->or_like('users.email', $search)
                ->or_like('users.mobile', $search)
                ->or_like('users.shop_name', $search)
                ->or_like('users.gst_number', $search)
                ->group_end();
        }

        if ($status !== null && $status !== '') {
            $this->db->where('users.is_active', (int)$status);
        }

        $this->db->group_by('users.id');

        // Count total matching records
        $total_records = $this->db->count_all_results('', false);
        $total_pages   = ceil($total_records / $limit);

        switch ($sort) {
            case 'oldest':
                $this->db->order_by('users.created_at', 'ASC');
                break;
            case 'most_orders':
                $this->db->order_by('total_orders', 'DESC');
                break;
            case 'highest_spent':
                $this->db->order_by('total_spent', 'DESC');
                break;
            case 'name_asc':
                $this->db->order_by('users.name', 'ASC');
                break;
            default:
                $this->db->order_by('users.created_at', 'DESC');
        }

        $this->db->limit($limit, $offset);
        $data['customers']     = $this->db->get()->result();
        $data['offset']        = $offset;
        $data['current_page']  = $page;
        $data['pagination']    = $this->generate_pagination_ajax($page, $total_pages);
        $data['total_records'] = $total_records;
        $data['page_title']    = 'Customers';

        // Overall stats
        $data['total_customers_count'] = $this->db->where('role', 0)->count_all_results('users');
        $data['active_customers_count'] = $this->db->where('role', 0)->where('is_active', 1)->count_all_results('users');

        $this->load->view('admin/includes/header', $data);
        $this->load->view('admin/customer_list', $data);
        $this->load->view('admin/includes/footer', $data);
    }

    /*
    |--------------------------------------------------------------------------
    | AJAX: Get Customers list with filters and pagination
    |--------------------------------------------------------------------------
    */
    public function get_customers()
    {
        $search = trim($this->input->post('search', true) ?? '');
        $status = $this->input->post('status', true);
        $sort   = trim($this->input->post('sort', true) ?? 'newest');
        $page   = (int)($this->input->post('page', true) ?: 1);
        $limit  = 10;
        $offset = ($page - 1) * $limit;

        $this->db->select('users.*, 
            COUNT(DISTINCT orders.id) as total_orders, 
            COALESCE(SUM(CASE WHEN orders.status != "cancelled" THEN orders.total_amount ELSE 0 END), 0) as total_spent,
            MAX(orders.created_at) as last_order_date');
        $this->db->from('users');
        $this->db->join('orders', 'orders.user_id = users.id', 'left');
        $this->db->where('users.role', 0);

        if ($search !== '') {
            $this->db->group_start()
                ->like('users.name', $search)
                ->or_like('users.email', $search)
                ->or_like('users.mobile', $search)
                ->or_like('users.shop_name', $search)
                ->or_like('users.gst_number', $search)
                ->group_end();
        }

        if ($status !== null && $status !== '') {
            $this->db->where('users.is_active', (int)$status);
        }

        $this->db->group_by('users.id');

        $total_records = $this->db->count_all_results('', false);
        $total_pages   = ceil($total_records / $limit);

        switch ($sort) {
            case 'oldest':
                $this->db->order_by('users.created_at', 'ASC');
                break;
            case 'most_orders':
                $this->db->order_by('total_orders', 'DESC');
                break;
            case 'highest_spent':
                $this->db->order_by('total_spent', 'DESC');
                break;
            case 'name_asc':
                $this->db->order_by('users.name', 'ASC');
                break;
            default:
                $this->db->order_by('users.created_at', 'DESC');
        }

        $this->db->limit($limit, $offset);
        $customers = $this->db->get()->result();

        $html       = $this->generate_customers_html($customers, $offset);
        $pagination = $this->generate_pagination_ajax($page, $total_pages);

        echo json_encode([
            'status'        => true,
            'html'          => $html,
            'pagination'    => $pagination,
            'total_records' => $total_records,
            'current_page'  => $page,
            'total_pages'   => $total_pages,
            'csrf_hash'     => $this->security->get_csrf_hash()
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Single Customer
    |--------------------------------------------------------------------------
    */
    public function delete($id = 0)
    {
        $id = (int)($id ?: $this->input->post('id'));
        if (!$id) {
            if ($this->input->is_ajax_request()) {
                echo json_encode([
                    'status'    => false,
                    'message'   => 'Invalid customer ID.',
                    'csrf_hash' => $this->security->get_csrf_hash()
                ]);
                return;
            }
            $this->session->set_flashdata('error', 'Invalid customer ID.');
            redirect('admin/customers');
            return;
        }

        $customer = $this->db->get_where('users', ['id' => $id, 'role' => 0])->row();
        if (!$customer) {
            if ($this->input->is_ajax_request()) {
                echo json_encode([
                    'status'    => false,
                    'message'   => 'Customer not found or cannot be deleted.',
                    'csrf_hash' => $this->security->get_csrf_hash()
                ]);
                return;
            }
            $this->session->set_flashdata('error', 'Customer not found or cannot be deleted.');
            redirect('admin/customers');
            return;
        }

        $this->cleanup_customer_data([$id]);

        if ($this->input->is_ajax_request()) {
            echo json_encode([
                'status'    => true,
                'message'   => 'Customer deleted successfully.',
                'csrf_hash' => $this->security->get_csrf_hash()
            ]);
            return;
        }

        $this->session->set_flashdata('success', 'Customer deleted successfully.');
        redirect('admin/customers');
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Selected Customers (Bulk Delete Selected)
    |--------------------------------------------------------------------------
    */
    public function delete_selected()
    {
        $ids = $this->input->post('ids');
        if (empty($ids) || !is_array($ids)) {
            echo json_encode([
                'status'    => false,
                'message'   => 'Please select at least one customer to delete.',
                'csrf_hash' => $this->security->get_csrf_hash()
            ]);
            return;
        }

        $valid_ids = array_filter(array_map('intval', $ids));
        if (empty($valid_ids)) {
            echo json_encode([
                'status'    => false,
                'message'   => 'Invalid customer selection.',
                'csrf_hash' => $this->security->get_csrf_hash()
            ]);
            return;
        }

        // Only delete customers with role = 0
        $customers = $this->db->where_in('id', $valid_ids)->where('role', 0)->get('users')->result();
        if (empty($customers)) {
            echo json_encode([
                'status'    => false,
                'message'   => 'No matching customers found to delete.',
                'csrf_hash' => $this->security->get_csrf_hash()
            ]);
            return;
        }

        $actual_ids = array_column($customers, 'id');
        $this->cleanup_customer_data($actual_ids);

        echo json_encode([
            'status'    => true,
            'message'   => count($actual_ids) . ' customer(s) deleted successfully.',
            'csrf_hash' => $this->security->get_csrf_hash()
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Delete All Customers
    |--------------------------------------------------------------------------
    */
    public function delete_all()
    {
        $customers = $this->db->where('role', 0)->get('users')->result();
        if (empty($customers)) {
            echo json_encode([
                'status'    => false,
                'message'   => 'No customers available to delete.',
                'csrf_hash' => $this->security->get_csrf_hash()
            ]);
            return;
        }

        $actual_ids = array_column($customers, 'id');
        $this->cleanup_customer_data($actual_ids);

        echo json_encode([
            'status'    => true,
            'message'   => 'All customers (' . count($actual_ids) . ') have been deleted successfully.',
            'csrf_hash' => $this->security->get_csrf_hash()
        ]);
    }

    private function cleanup_customer_data(array $customer_ids)
    {
        if (empty($customer_ids)) return;

        // Clean up cart items
        $this->db->where_in('user_id', $customer_ids)->delete('cart_items');

        // Clean up user addresses
        $this->db->where_in('user_id', $customer_ids)->delete('user_addresses');

        // Clean up login OTPs
        $this->db->where_in('user_id', $customer_ids)->delete('user_login_otps');

        // Clean up trusted devices
        $this->db->where_in('user_id', $customer_ids)->delete('user_trusted_devices');

        // Find customer orders and items
        $orders = $this->db->where_in('user_id', $customer_ids)->get('orders')->result();
        if (!empty($orders)) {
            $order_ids = array_column($orders, 'id');
            $this->db->where_in('order_id', $order_ids)->delete('order_items');
            $this->db->where_in('id', $order_ids)->delete('orders');
        }

        // Clean up damage refund requests if table exists
        if ($this->db->table_exists('damage_refund_requests')) {
            $refunds = $this->db->where_in('user_id', $customer_ids)->get('damage_refund_requests')->result();
            if (!empty($refunds)) {
                $refund_ids = array_column($refunds, 'id');
                if ($this->db->table_exists('damage_refund_request_files')) {
                    $this->db->where_in('request_id', $refund_ids)->delete('damage_refund_request_files');
                }
                if ($this->db->table_exists('damage_refund_images')) {
                    $this->db->where_in('request_id', $refund_ids)->delete('damage_refund_images');
                }
                $this->db->where_in('id', $refund_ids)->delete('damage_refund_requests');
            }
        }

        // Delete users (only where role = 0)
        $this->db->where_in('id', $customer_ids)->where('role', 0)->delete('users');
    }

    /*
    |--------------------------------------------------------------------------
    | View Customer Details
    |--------------------------------------------------------------------------
    */
    public function view($id = 0)
    {
        $id = (int)$id;
        $customer = $this->db->get_where('users', ['id' => $id])->row();

        if (!$customer) {
            $this->session->set_flashdata('error', 'Customer not found.');
            redirect('admin/customers');
        }

        // Fetch Saved Addresses
        $addresses = $this->db
            ->order_by('is_default', 'DESC')
            ->order_by('id', 'DESC')
            ->get_where('user_addresses', ['user_id' => $id])
            ->result();

        // Fetch Orders History
        $this->db->select('orders.*, 
            user_addresses.city, 
            user_addresses.state, 
            user_addresses.full_name as delivery_name,
            user_addresses.mobile as delivery_phone');
        $this->db->from('orders');
        $this->db->join('user_addresses', 'user_addresses.id = orders.address_id', 'left');
        $this->db->where('orders.user_id', $id);
        $this->db->order_by('orders.created_at', 'DESC');
        $orders = $this->db->get()->result();

        // Fetch items preview for each order
        foreach ($orders as $order) {
            $order->items = $this->db->select('order_items.*, products.name as product_name, products.image')
                ->from('order_items')
                ->join('products', 'products.id = order_items.product_id', 'left')
                ->where('order_items.order_id', $order->id)
                ->get()
                ->result();
        }

        // Calculate summary stats
        $total_orders = count($orders);
        $total_spent = 0;
        $completed_orders = 0;
        $pending_orders = 0;
        $cancelled_orders = 0;

        foreach ($orders as $order) {
            if ($order->status === 'delivered') {
                $completed_orders++;
                $total_spent += floatval($order->total_amount);
            } elseif ($order->status === 'cancelled') {
                $cancelled_orders++;
            } else {
                $pending_orders++;
                if ($order->payment_status === 'paid') {
                    $total_spent += floatval($order->total_amount);
                }
            }
        }

        $data['customer']         = $customer;
        $data['addresses']        = $addresses;
        $data['orders']           = $orders;
        $data['total_orders']     = $total_orders;
        $data['total_spent']      = $total_spent;
        $data['completed_orders'] = $completed_orders;
        $data['pending_orders']   = $pending_orders;
        $data['cancelled_orders'] = $cancelled_orders;
        $data['page_title']       = 'Customer Details - ' . ($customer->name ?: 'Customer #' . $customer->id);

        $this->load->view('admin/includes/header', $data);
        $this->load->view('admin/customer_detail', $data);
        $this->load->view('admin/includes/footer', $data);
    }

    /*
    |--------------------------------------------------------------------------
    | Generate Customers Table HTML
    |--------------------------------------------------------------------------
    */
    private function generate_customers_html($customers, $offset = 0)
    {
        if (empty($customers)) {
            return '
                <tr>
                    <td colspan="10" style="text-align:center; padding:70px 20px; color:#666;">
                        <i class="fas fa-users" style="font-size:48px; margin-bottom:16px; display:block; opacity:0.3; color: var(--primary-red);"></i>
                        <p class="fw-bold text-white mb-1" style="font-size:15px;">No customers found</p>
                        <p style="font-size:13px; color:#999; margin:0;">Try adjusting your search query or filters.</p>
                    </td>
                </tr>
            ';
        }

        $html = '';
        foreach ($customers as $i => $cust) {
            $serial = $offset + $i + 1;
            $view_url = site_url('admin/customers/view/' . $cust->id);

            $name_esc      = htmlspecialchars($cust->name ?: 'N/A', ENT_QUOTES, 'UTF-8');
            $email_esc     = htmlspecialchars($cust->email ?: 'N/A', ENT_QUOTES, 'UTF-8');
            $mobile_esc    = htmlspecialchars($cust->mobile ?: 'N/A', ENT_QUOTES, 'UTF-8');
            $shop_name_esc = htmlspecialchars($cust->shop_name ?: '', ENT_QUOTES, 'UTF-8');
            $gst_esc       = htmlspecialchars($cust->gst_number ?: '', ENT_QUOTES, 'UTF-8');
            $address_esc   = htmlspecialchars($cust->address ?: '', ENT_QUOTES, 'UTF-8');

            $status_badge = ($cust->is_active == 1)
                ? '<span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2.5 py-1" style="font-size:11px; font-weight:600;"><i class="fas fa-check-circle me-1"></i>Active</span>'
                : '<span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1" style="font-size:11px; font-weight:600;"><i class="fas fa-ban me-1"></i>Inactive</span>';

            $avatar_initial = strtoupper(substr($cust->name ?: 'C', 0, 1));
            $avatar_html = '';
            if (!empty($cust->image)) {
                $avatar_url = (strpos($cust->image, 'http') === 0) ? $cust->image : base_url('uploads/profile/' . $cust->image);
                $avatar_html = '<img src="' . $avatar_url . '" alt="' . $name_esc . '" style="width:36px; height:36px; border-radius:50%; object-fit:cover; border:1px solid var(--border-color);">';
            } else {
                $avatar_html = '<div style="width:36px; height:36px; border-radius:50%; background:rgba(224, 16, 32, 0.15); color:var(--primary-red); display:flex; align-items:center; justify-content:center; font-weight:700; font-size:14px; border:1px solid rgba(224,16,32,0.3);">' . $avatar_initial . '</div>';
            }

            $shop_info_html = '';
            if (!empty($shop_name_esc)) {
                $shop_info_html = '<div class="text-white small fw-semibold mt-0.5"><i class="fas fa-store text-muted-custom me-1"></i>' . $shop_name_esc . '</div>';
            }

            $orders_count = (int)$cust->total_orders;
            $spent_amount = '₹ ' . number_format((float)$cust->total_spent, 2);
            $joined_date  = !empty($cust->created_at) ? date('d M Y', strtotime($cust->created_at)) : 'N/A';

            $html .= '
                <tr class="border-bottom transition-all" style="border-color: rgba(255, 255, 255, 0.05) !important;">
                    <td class="py-3 px-3 text-center">
                        <input type="checkbox" class="customer-checkbox custom-checkbox" value="' . $cust->id . '">
                    </td>
                    <td class="py-3 px-4 text-muted-custom fw-medium">' . $serial . '</td>
                    <td class="py-3 px-3">
                        <div class="d-flex align-items-center gap-3">
                            ' . $avatar_html . '
                            <div>
                                <div class="fw-bold text-white">' . $name_esc . '</div>
                                ' . $shop_info_html . '
                            </div>
                        </div>
                    </td>
                    <td class="py-3 px-3">
                        <div class="text-white fw-medium"><i class="fas fa-phone text-muted-custom me-1" style="font-size:11px;"></i>' . $mobile_esc . '</div>
                        <div class="text-muted-custom small mt-0.5"><i class="fas fa-envelope text-muted-custom me-1" style="font-size:11px;"></i>' . $email_esc . '</div>
                    </td>
                    <td class="py-3 px-3">
                        <div class="text-white" style="font-size:13px; max-width:200px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;" title="' . $address_esc . '">
                            ' . ($address_esc ?: '<span class="text-muted-custom" style="font-style:italic;">No address</span>') . '
                        </div>
                    </td>
                    <td class="py-3 px-3">
                        <span class="badge" style="background:rgba(255,255,255,0.06); color:#fff; font-size:12px; padding:6px 10px; border-radius:6px; font-weight:600;">
                            <i class="fas fa-shopping-bag me-1 text-muted-custom"></i>' . $orders_count . ' order' . ($orders_count != 1 ? 's' : '') . '
                        </span>
                    </td>
                    <td class="py-3 px-3">
                        <div class="fw-bold" style="color:#4caf50; font-size:14px;">' . $spent_amount . '</div>
                    </td>
                    <td class="py-3 px-3">' . $status_badge . '</td>
                    <td class="py-3 px-3 text-light-gray" style="font-size: 13px;">' . $joined_date . '</td>
                    <td class="py-3 px-4 text-end">
                        <div class="d-inline-flex gap-2">
                            <a href="' . $view_url . '" class="action-btn view" title="View Customer Details" style="border-color: #2196f3; color: #2196f3; background: rgba(33, 150, 243, 0.05);">
                                <i class="fas fa-eye"></i>
                            </a>
                            <button type="button" class="action-btn delete delete-single-btn" data-id="' . $cust->id . '" data-name="' . $name_esc . '" title="Delete Customer" style="border-color: #e01020; color: #e01020; background: rgba(224, 16, 32, 0.05);">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            ';
        }

        return $html;
    }

    /*
    |--------------------------------------------------------------------------
    | Pagination Link Generator
    |--------------------------------------------------------------------------
    */
    private function generate_pagination($current_page, $total_pages, $search, $status, $sort)
    {
        if ($total_pages <= 1) {
            return '';
        }

        $html  = '<div class="custom-pagination">';
        $html .= '<div class="pagination-container">';

        $query_params = function($p) use ($search, $status, $sort) {
            return http_build_query([
                'page'   => $p,
                'search' => $search,
                'status' => $status,
                'sort'   => $sort
            ]);
        };

        if ($current_page > 1) {
            $html .= '<a href="' . site_url('admin/customers?' . $query_params($current_page - 1)) . '" class="pagination-btn" title="Previous"><i class="fas fa-chevron-left"></i></a>';
        } else {
            $html .= '<button class="pagination-btn disabled" disabled><i class="fas fa-chevron-left"></i></button>';
        }

        $start_page = max(1, $current_page - 1);
        $end_page   = min($total_pages, $start_page + 2);

        if ($end_page - $start_page < 2) {
            $start_page = max(1, $end_page - 2);
        }

        for ($i = $start_page; $i <= $end_page; $i++) {
            $active = $i == $current_page ? 'active' : '';
            $html .= '<a href="' . site_url('admin/customers?' . $query_params($i)) . '" class="pagination-btn ' . $active . '">' . $i . '</a>';
        }

        if ($end_page < $total_pages) {
            if ($end_page < $total_pages - 1) {
                $html .= '<span class="pagination-dots">...</span>';
            }
            $html .= '<a href="' . site_url('admin/customers?' . $query_params($total_pages)) . '" class="pagination-btn">' . $total_pages . '</a>';
        }

        if ($current_page < $total_pages) {
            $html .= '<a href="' . site_url('admin/customers?' . $query_params($current_page + 1)) . '" class="pagination-btn" title="Next"><i class="fas fa-chevron-right"></i></a>';
        } else {
            $html .= '<button class="pagination-btn disabled" disabled><i class="fas fa-chevron-right"></i></button>';
        }

        $html .= '</div>';
        $html .= '</div>';

        return $html;
    }

    private function generate_pagination_ajax($current_page, $total_pages)
    {
        if ($total_pages <= 1) {
            return '';
        }

        $html  = '<div class="custom-pagination">';
        $html .= '<div class="pagination-container">';

        if ($current_page > 1) {
            $html .= '<button class="pagination-btn" data-page="' . ($current_page - 1) . '" title="Previous"><i class="fas fa-chevron-left"></i></button>';
        } else {
            $html .= '<button class="pagination-btn disabled" disabled><i class="fas fa-chevron-left"></i></button>';
        }

        $start_page = max(1, $current_page - 1);
        $end_page   = min($total_pages, $start_page + 2);

        if ($end_page - $start_page < 2) {
            $start_page = max(1, $end_page - 2);
        }

        for ($i = $start_page; $i <= $end_page; $i++) {
            $active = $i == $current_page ? 'active' : '';
            $html .= '<button class="pagination-btn ' . $active . '" data-page="' . $i . '">' . $i . '</button>';
        }

        if ($end_page < $total_pages) {
            if ($end_page < $total_pages - 1) {
                $html .= '<span class="pagination-dots">...</span>';
            }
            $html .= '<button class="pagination-btn" data-page="' . $total_pages . '">' . $total_pages . '</button>';
        }

        if ($current_page < $total_pages) {
            $html .= '<button class="pagination-btn" data-page="' . ($current_page + 1) . '" title="Next"><i class="fas fa-chevron-right"></i></button>';
        } else {
            $html .= '<button class="pagination-btn disabled" disabled><i class="fas fa-chevron-right"></i></button>';
        }

        $html .= '</div>';
        $html .= '</div>';

        return $html;
    }
}
