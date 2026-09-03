<?php defined('BASEPATH') or exit('No direct script access allowed');

class Customers extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->file(APPPATH . 'controllers/retail/Login.php');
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
    | Retail Customers List
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $retailer_id = $this->session->userdata('retail_id');
        $search      = trim($this->input->get('search', true) ?? '');
        $status      = $this->input->get('status', true);
        $sort        = trim($this->input->get('sort', true) ?? 'newest');
        $page        = (int)($this->input->get('page', true) ?: 1);
        $limit       = 10;
        $offset      = ($page - 1) * $limit;

        $this->db->select('retail_users.*, 
            COUNT(DISTINCT retail_orders.id) as total_orders, 
            COALESCE(SUM(CASE WHEN retail_orders.status != "cancelled" THEN retail_orders.total_amount ELSE 0 END), 0) as total_spent,
            MAX(retail_orders.created_at) as last_order_date');
        $this->db->from('retail_users');
        $this->db->join('retail_orders', 'retail_orders.user_id = retail_users.id', 'left');
        $this->db->where('retail_users.role', 0); // Customer role

        if ($search !== '') {
            $this->db->group_start()
                ->like('retail_users.name', $search)
                ->or_like('retail_users.email', $search)
                ->or_like('retail_users.mobile', $search)
                ->or_like('retail_users.shop_name', $search)
                ->or_like('retail_users.gst_number', $search)
                ->group_end();
        }

        if ($status !== null && $status !== '') {
            $this->db->where('retail_users.is_active', (int)$status);
        }

        $this->db->group_by('retail_users.id');

        $total_records = $this->db->count_all_results('', false);
        $total_pages   = ceil($total_records / $limit);

        switch ($sort) {
            case 'oldest':
                $this->db->order_by('retail_users.created_at', 'ASC');
                break;
            case 'most_orders':
                $this->db->order_by('total_orders', 'DESC');
                break;
            case 'highest_spent':
                $this->db->order_by('total_spent', 'DESC');
                break;
            case 'name_asc':
                $this->db->order_by('retail_users.name', 'ASC');
                break;
            default:
                $this->db->order_by('retail_users.created_at', 'DESC');
        }

        $this->db->limit($limit, $offset);
        $data['customers']     = $this->db->get()->result();
        $data['pagination']    = $this->generate_pagination($page, $total_pages, $search, $status, $sort);
        $data['total_records'] = $total_records;
        $data['page_title']    = 'Customer Management';

        $data['total_customers_count']  = $this->db->where('role', 0)->count_all_results('retail_users');
        $data['active_customers_count'] = $this->db->where('role', 0)->where('is_active', 1)->count_all_results('retail_users');

        $this->load->view('retail/header', $data);
        $this->load->view('retail/customer_list', $data);
        $this->load->view('retail/footer', $data);
    }

    /*
    |--------------------------------------------------------------------------
    | AJAX: Get Customers list with filters and pagination
    |--------------------------------------------------------------------------
    */
    public function get_customers()
    {
        $retailer_id = $this->session->userdata('retail_id');
        $search      = trim($this->input->post('search', true) ?? '');
        $status      = $this->input->post('status', true);
        $sort        = trim($this->input->post('sort', true) ?? 'newest');
        $page        = (int)($this->input->post('page', true) ?: 1);
        $limit       = 10;
        $offset      = ($page - 1) * $limit;

        $this->db->select('retail_users.*, 
            COUNT(DISTINCT retail_orders.id) as total_orders, 
            COALESCE(SUM(CASE WHEN retail_orders.status != "cancelled" THEN retail_orders.total_amount ELSE 0 END), 0) as total_spent,
            MAX(retail_orders.created_at) as last_order_date');
        $this->db->from('retail_users');
        $this->db->join('retail_orders', 'retail_orders.user_id = retail_users.id', 'left');
        $this->db->where('retail_users.role', 0);

        if ($search !== '') {
            $this->db->group_start()
                ->like('retail_users.name', $search)
                ->or_like('retail_users.email', $search)
                ->or_like('retail_users.mobile', $search)
                ->or_like('retail_users.shop_name', $search)
                ->or_like('retail_users.gst_number', $search)
                ->group_end();
        }

        if ($status !== null && $status !== '') {
            $this->db->where('retail_users.is_active', (int)$status);
        }

        $this->db->group_by('retail_users.id');

        $total_records = $this->db->count_all_results('', false);
        $total_pages   = ceil($total_records / $limit);

        switch ($sort) {
            case 'oldest':
                $this->db->order_by('retail_users.created_at', 'ASC');
                break;
            case 'most_orders':
                $this->db->order_by('total_orders', 'DESC');
                break;
            case 'highest_spent':
                $this->db->order_by('total_spent', 'DESC');
                break;
            case 'name_asc':
                $this->db->order_by('retail_users.name', 'ASC');
                break;
            default:
                $this->db->order_by('retail_users.created_at', 'DESC');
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
    | View Customer Details
    |--------------------------------------------------------------------------
    */
    public function view($id = 0)
    {
        $retailer_id = $this->session->userdata('retail_id');
        $id = (int)$id;
        $customer = $this->db->get_where('retail_users', ['id' => $id])->row();

        if (!$customer) {
            $this->session->set_flashdata('error', 'Customer not found.');
            redirect('retail/admin/customers');
        }

        // Fetch Saved Addresses
        $addresses = $this->db
            ->order_by('is_default', 'DESC')
            ->order_by('id', 'DESC')
            ->get_where('retail_user_addresses', ['user_id' => $id])
            ->result();

        // Fetch Orders History
        $this->db->select('retail_orders.*, 
            retail_user_addresses.city, 
            retail_user_addresses.state, 
            retail_user_addresses.full_name as delivery_name,
            retail_user_addresses.mobile as delivery_phone');
        $this->db->from('retail_orders');
        $this->db->join('retail_user_addresses', 'retail_user_addresses.id = retail_orders.address_id', 'left');
        $this->db->where('retail_orders.user_id', $id);
        $this->db->order_by('retail_orders.created_at', 'DESC');
        $orders = $this->db->get()->result();

        // Fetch items preview for each order
        foreach ($orders as $order) {
            $order->items = $this->db->select('retail_order_items.*, retail_products.name as product_name, retail_products.image')
                ->from('retail_order_items')
                ->join('retail_products', 'retail_products.id = retail_order_items.product_id', 'left')
                ->where('retail_order_items.order_id', $order->id)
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

        $this->load->view('retail/header', $data);
        $this->load->view('retail/customer_detail', $data);
        $this->load->view('retail/footer', $data);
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
                    <td colspan="9" style="text-align:center; padding:70px 20px; color:#666;">
                        <i class="fas fa-users" style="font-size:48px; margin-bottom:16px; display:block; opacity:0.3; color: var(--primary-red);"></i>
                        <p class="fw-bold text-white mb-1" style="font-size:15px;">No customers found</p>
                        <p style="font-size:13px; color:#8fa0c2; margin:0;">Try adjusting your search query or filters.</p>
                    </td>
                </tr>
            ';
        }

        $html = '';
        foreach ($customers as $i => $cust) {
            $serial = $offset + $i + 1;
            $view_url = site_url('retail/admin/customers/view/' . $cust->id);

            $name_esc      = htmlspecialchars($cust->name ?: 'N/A', ENT_QUOTES, 'UTF-8');
            $email_esc     = htmlspecialchars($cust->email ?: 'N/A', ENT_QUOTES, 'UTF-8');
            $mobile_esc    = htmlspecialchars($cust->mobile ?: 'N/A', ENT_QUOTES, 'UTF-8');
            $shop_name_esc = htmlspecialchars($cust->shop_name ?: '', ENT_QUOTES, 'UTF-8');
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
                $shop_info_html = '<div class="text-white small fw-semibold mt-0.5"><i class="fas fa-store text-muted me-1"></i>' . $shop_name_esc . '</div>';
            }

            $orders_count = (int)$cust->total_orders;
            $spent_amount = '₹ ' . number_format((float)$cust->total_spent, 2);
            $joined_date  = !empty($cust->created_at) ? date('d M Y', strtotime($cust->created_at)) : 'N/A';

            $html .= '
                <tr class="border-bottom transition-all" style="border-color: rgba(255, 255, 255, 0.05) !important;">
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
                        <div class="text-white fw-medium"><i class="fas fa-phone text-muted me-1" style="font-size:11px;"></i>' . $mobile_esc . '</div>
                        <div class="text-muted-custom small mt-0.5"><i class="fas fa-envelope text-muted me-1" style="font-size:11px;"></i>' . $email_esc . '</div>
                    </td>
                    <td class="py-3 px-3">
                        <div class="text-white" style="font-size:13px; max-width:200px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;" title="' . $address_esc . '">
                            ' . ($address_esc ?: '<span class="text-muted-custom" style="font-style:italic;">No address</span>') . '
                        </div>
                    </td>
                    <td class="py-3 px-3">
                        <span class="badge" style="background:rgba(255,255,255,0.06); color:#fff; font-size:12px; padding:6px 10px; border-radius:6px; font-weight:600;">
                            <i class="fas fa-shopping-bag me-1 text-muted"></i>' . $orders_count . ' order' . ($orders_count != 1 ? 's' : '') . '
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
            $html .= '<a href="' . site_url('retail/admin/customers?' . $query_params($current_page - 1)) . '" class="pagination-btn" title="Previous"><i class="fas fa-chevron-left"></i></a>';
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
            $html .= '<a href="' . site_url('retail/admin/customers?' . $query_params($i)) . '" class="pagination-btn ' . $active . '">' . $i . '</a>';
        }

        if ($end_page < $total_pages) {
            if ($end_page < $total_pages - 1) {
                $html .= '<span class="pagination-dots">...</span>';
            }
            $html .= '<a href="' . site_url('retail/admin/customers?' . $query_params($total_pages)) . '" class="pagination-btn">' . $total_pages . '</a>';
        }

        if ($current_page < $total_pages) {
            $html .= '<a href="' . site_url('retail/admin/customers?' . $query_params($current_page + 1)) . '" class="pagination-btn" title="Next"><i class="fas fa-chevron-right"></i></a>';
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
