<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Order extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->file(APPPATH . 'controllers/retail/Login.php');
        Login::check_login();

        $this->load->model('General_model');
        $this->load->library(['session', 'form_validation', 'upload', 'pagination']);
        $this->load->helper(['url', 'form']);
    }

    public function index()
    {
        $data['page_title'] = 'Orders Management';

        $this->load->view('retail/header', $data);
        $this->load->view('retail/order_view', $data);
        $this->load->view('retail/footer', $data);
    }

    // AJAX: Get orders with pagination and filters
    public function get_orders()
    {
        $retailer_id    = $this->session->userdata('retail_id');
        $search         = trim($this->input->get_post('search', true) ?? '');
        $status         = trim($this->input->get_post('status', true) ?? '');
        $payment_status = trim($this->input->get_post('payment_status', true) ?? '');
        $page           = (int)($this->input->get_post('page', true) ?: 1);
        $limit          = 10;
        $offset         = ($page - 1) * $limit;

        // Build query
        $this->db->select('retail_orders.*, 
                    retail_users.name as customer_name, 
                    retail_users.email as customer_email, 
                    retail_users.mobile as customer_phone,
                    retail_user_addresses.address_line1,
                    retail_user_addresses.city,
                    retail_user_addresses.pincode');
        $this->db->from('retail_orders');
        $this->db->join('retail_users', 'retail_users.id = retail_orders.user_id', 'left');
        $this->db->join('retail_user_addresses', 'retail_user_addresses.id = retail_orders.address_id', 'left');
        $this->db->where('retail_orders.retailer_id', $retailer_id);

        // Apply filters
        if (!empty($status)) {
            $this->db->where('retail_orders.status', $status);
        }
        if (!empty($payment_status)) {
            $this->db->where('retail_orders.payment_status', $payment_status);
        }
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('retail_orders.order_number', $search);
            $this->db->or_like('retail_users.name', $search);
            $this->db->or_like('retail_users.mobile', $search);
            $this->db->or_like('retail_users.email', $search);
            $this->db->group_end();
        }

        // Get total
        $total_records = $this->db->count_all_results('', false);
        $total_pages   = ceil($total_records / $limit);

        // Get paginated results
        $orders = $this->db
            ->order_by('retail_orders.created_at', 'DESC')
            ->limit($limit, $offset)
            ->get()
            ->result_array();

        // Generate HTML
        $html       = $this->generate_orders_html($orders, $offset);
        $pagination = $this->generate_pagination($page, $total_pages);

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

    // Generate orders table HTML
    private function generate_orders_html($orders, $offset = 0)
    {
        if (empty($orders)) {
            return '
                <tr>
                    <td colspan="9" style="text-align:center; padding:50px; color:#666;">
                        <i class="fas fa-shopping-cart" style="font-size:42px; margin-bottom:14px; display:block;"></i>
                        <p>No orders found.</p>
                    </td>
                </tr>
            ';
        }

        $html = '';
        foreach ($orders as $i => $order) {
            $serial = $offset + $i + 1;

            // AWB code
            $awb_html = '';
            if (!empty($order['awb_code'])) {
                $awb_html = '
                    <div style="font-size:10px; color:#4caf50; margin-top:2px;">
                        <i class="fas fa-truck"></i> AWB: ' . htmlspecialchars($order['awb_code'], ENT_QUOTES, 'UTF-8') . '<br>
                        <span style="color:#999;">' . htmlspecialchars($order['courier_name'] ?? '', ENT_QUOTES, 'UTF-8') . '</span>
                    </div>
                ';
            }

            // Razorpay ID
            $razorpay_html = '';
            if (!empty($order['razorpay_order_id'])) {
                $razorpay_html = '
                    <div style="font-size:10px; color:#666; margin-top:2px;">
                        ' . htmlspecialchars(substr($order['razorpay_order_id'], 0, 20), ENT_QUOTES, 'UTF-8') . '...
                    </div>
                ';
            }

            // Expected Delivery Date
            $etd_html = '';
            if (!empty($order['expected_delivery_date'])) {
                $etd_html = '
                    <div style="font-size:10px; color:#a1a1aa; margin-top:2px;">
                        <i class="fas fa-calendar-alt text-muted"></i> ETD: <strong>' . htmlspecialchars($order['expected_delivery_date'], ENT_QUOTES, 'UTF-8') . '</strong>
                    </div>
                ';
            }

            // Payment badge
            $payment_badges = [
                'pending' => ['class' => 'badge-inactive', 'text' => 'Pending'],
                'paid'    => ['class' => 'badge-active', 'text' => 'Paid'],
                'failed'  => ['class' => 'badge-cancelled', 'text' => 'Failed']
            ];
            $payment_badge = $payment_badges[$order['payment_status']] ?? $payment_badges['pending'];

            // Status badge
            $status_badges = [
                'pending'    => 'badge-pending',
                'confirmed'  => 'badge-confirmed',
                'processing' => 'badge-processing',
                'shipped'    => 'badge-shipped',
                'delivered'  => 'badge-delivered',
                'cancelled'  => 'badge-cancelled'
            ];
            $status_class = $status_badges[$order['status']] ?? 'badge-pending';

            // Delivery charge
            $delivery_html = '';
            if (!empty($order['delivery_charge']) && $order['delivery_charge'] > 0) {
                $delivery_html = '
                    <div style="font-size:10px; color:#666;">
                        Delivery: ₹' . number_format($order['delivery_charge'], 2) . '
                    </div>
                ';
            }

            // Discount
            $discount_html = '';
            if (!empty($order['discount']) && $order['discount'] > 0) {
                $discount_html = '
                    <div style="font-size:10px; color:#ff9800;">
                        Discount: -₹' . number_format($order['discount'], 2) . '
                    </div>
                ';
            }

            // Invoice button
            $invoice_btn = '';
            if ($order['status'] === 'delivered') {
                $invoice_btn = '
                    <a href="' . site_url('retail/admin/order/print_invoice/' . (int)$order['id']) . '" 
                       class="action-btn" 
                       target="_blank"
                       title="Download Invoice">
                        <i class="fas fa-file-invoice"></i>
                    </a>
                ';
            }

            $html .= '
                <tr>
                    <td style="color:#666;">' . $serial . '</td>
                    
                    <td>
                        <div style="font-weight:600; color:var(--primary-red);">
                            ' . htmlspecialchars($order['order_number'], ENT_QUOTES, 'UTF-8') . '
                        </div>
                        ' . $razorpay_html . '
                        ' . $etd_html . '
                        ' . $awb_html . '
                    </td>

                    <td>
                        <div style="font-weight:600;">
                            ' . htmlspecialchars($order['customer_name'] ?? 'N/A', ENT_QUOTES, 'UTF-8') . '
                        </div>
                        <div style="font-size:11px; color:#999;">
                            ' . htmlspecialchars($order['customer_phone'] ?? '', ENT_QUOTES, 'UTF-8') . '
                        </div>
                        <div style="font-size:11px; color:#666;">
                            ' . htmlspecialchars($order['customer_email'] ?? '', ENT_QUOTES, 'UTF-8') . '
                        </div>
                    </td>

                    <td>
                        <span style="background:rgba(255,255,255,0.05); padding:4px 10px; border-radius:6px; font-weight:600;">
                            ' . (int)$order['total_items'] . ' item' . ((int)$order['total_items'] > 1 ? 's' : '') . '
                        </span>
                    </td>

                    <td>
                        <div style="font-weight:700; color:#4caf50; font-size:15px;">
                            ₹' . number_format($order['total_amount'], 2) . '
                        </div>
                        <div style="font-size:10px; color:#666; margin-top:3px;">
                            Subtotal: ₹' . number_format($order['subtotal'], 2) . '
                        </div>
                        ' . $delivery_html . '
                        ' . $discount_html . '
                    </td>

                    <td>
                        <div style="font-size:11px; color:#999; text-transform:uppercase; margin-bottom:4px;">
                            ' . ($order['payment_method'] === 'cod' ? 'Cash on Delivery' : 'Online') . '
                        </div>
                        <span class="' . $payment_badge['class'] . '">
                            ' . $payment_badge['text'] . '
                        </span>
                    </td>

                    <td>
                        <span class="order-status-badge ' . $status_class . '">
                            ' . ucfirst($order['status']) . '
                        </span>
                    </td>

                    <td>
                        <div style="font-size:12px; color:#ccc;">
                            ' . date('d M Y', strtotime($order['created_at'])) . '
                        </div>
                        <div style="font-size:11px; color:#666;">
                            ' . date('h:i A', strtotime($order['created_at'])) . '
                        </div>
                    </td>

                    <td>
                        <div style="display:flex; gap:5px;">
                            <a href="' . site_url('retail/admin/order/view/' . (int)$order['id']) . '" 
                               class="action-btn view" 
                               title="View Details">
                                <i class="fas fa-eye"></i>
                            </a>
                            
                           <div class="dropdown" style="display:inline-block;">
    <button class="action-btn" 
            title="Update Status" 
            data-bs-toggle="dropdown">
        <i class="fas fa-edit"></i>
    </button>
    <ul class="dropdown-menu dropdown-menu-dark">
        <li><a class="dropdown-item" href="#" onclick="updateStatus(' . (int)$order['id'] . ', \'confirmed\')">Mark Confirmed</a></li>
        <li><a class="dropdown-item" href="#" onclick="updateStatus(' . (int)$order['id'] . ', \'processing\')">Mark Processing</a></li>

        ' . (empty($order['delivery_type']) && empty($order['awb_code']) ? '
        <li><a class="dropdown-item text-info" href="#" onclick="openCourierModal(' . (int)$order['id'] . ')">Assign Courier (Shiprocket)</a></li>
        <li><a class="dropdown-item text-warning" href="#" onclick="markLocalDelivery(' . (int)$order['id'] . ')">Mark as Local Delivery</a></li>
        ' : '') . '

        ' . ($order['delivery_type'] === 'local' ? '
        <li><a class="dropdown-item" href="#" onclick="updateStatus(' . (int)$order['id'] . ', \'out_for_delivery\')">Mark Out for Delivery</a></li>
        ' : '') . '

        <li><a class="dropdown-item" href="#" onclick="updateStatus(' . (int)$order['id'] . ', \'delivered\')">Mark Delivered</a></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item text-danger" href="#" onclick="updateStatus(' . (int)$order['id'] . ', \'cancelled\')">Cancel Order</a></li>
    </ul>
</div>

                           ' . $invoice_btn . '
                            <a href="#" 
                               class="action-btn text-danger" 
                               title="Delete Order"
                               onclick="deleteOrder(' . (int)$order['id'] . '); return false;">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
            ';
        }

        return $html;
    }

    public function mark_local_delivery($order_id)
    {
        $retailer_id = $this->session->userdata('retail_id');
        $order = $this->db->get_where('retail_orders', ['id' => $order_id, 'retailer_id' => $retailer_id])->row_array();

        if (!$order) {
            echo json_encode(['status' => false, 'message' => 'Order not found']);
            return;
        }

        $this->db->where('id', $order_id)->where('retailer_id', $retailer_id)->update('retail_orders', [
            'delivery_type' => 'local',
            'status'        => 'confirmed',
            'updated_at'    => date('Y-m-d H:i:s'),
        ]);

        $this->db->insert('retail_order_status_history', [
            'order_id'   => $order_id,
            'status'     => 'confirmed',
            'remarks'    => 'Marked for local delivery (manual)',
            'changed_by' => 'retailer',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        echo json_encode(['status' => true]);
    }

    // Generate pagination HTML
    private function generate_pagination($current_page, $total_pages)
    {
        if ($total_pages <= 1) {
            return '';
        }

        $html  = '<div class="custom-pagination">';
        $html .= '<div class="pagination-container">';

        if ($current_page > 1) {
            $html .= '
                <button class="pagination-btn" data-page="' . ($current_page - 1) . '" title="Previous">
                    <i class="fas fa-chevron-left"></i>
                </button>
            ';
        } else {
            $html .= '
                <button class="pagination-btn disabled" disabled>
                    <i class="fas fa-chevron-left"></i>
                </button>
            ';
        }

        $start_page = max(1, $current_page - 1);
        $end_page   = min($total_pages, $start_page + 2);

        if ($end_page - $start_page < 2) {
            $start_page = max(1, $end_page - 2);
        }

        for ($i = $start_page; $i <= $end_page; $i++) {
            $active = $i == $current_page ? 'active' : '';
            $html .= '
                <button class="pagination-btn ' . $active . '" data-page="' . $i . '">
                    ' . $i . '
                </button>
            ';
        }

        if ($end_page < $total_pages) {
            if ($end_page < $total_pages - 1) {
                $html .= '<span class="pagination-dots">...</span>';
            }
            $html .= '
                <button class="pagination-btn" data-page="' . $total_pages . '">
                    ' . $total_pages . '
                </button>
            ';
        }

        if ($current_page < $total_pages) {
            $html .= '
                <button class="pagination-btn" data-page="' . ($current_page + 1) . '" title="Next">
                    <i class="fas fa-chevron-right"></i>
                </button>
            ';
        } else {
            $html .= '
                <button class="pagination-btn disabled" disabled>
                    <i class="fas fa-chevron-right"></i>
                </button>
            ';
        }

        $html .= '</div>';
        $html .= '</div>';

        return $html;
    }

    public function view($order_id)
    {
        $retailer_id = $this->session->userdata('retail_id');

        // Get order details with customer and address
        $this->db->select('retail_orders.*, 
                      retail_users.name as customer_name, 
                      retail_users.email as customer_email, 
                      retail_users.mobile as customer_phone,
                      retail_user_addresses.full_name,
                      retail_user_addresses.mobile as delivery_mobile,
                      retail_user_addresses.address_line1,
                      retail_user_addresses.address_line2,
                      retail_user_addresses.landmark,
                      retail_user_addresses.city,
                      retail_user_addresses.state,
                      retail_user_addresses.pincode,
                      retail_user_addresses.country');
        $this->db->from('retail_orders');
        $this->db->join('retail_users', 'retail_users.id = retail_orders.user_id', 'left');
        $this->db->join('retail_user_addresses', 'retail_user_addresses.id = retail_orders.address_id', 'left');
        $this->db->where('retail_orders.id', $order_id);
        $this->db->where('retail_orders.retailer_id', $retailer_id);
        $order = $this->db->get()->row_array();

        if (!$order) {
            $this->session->set_flashdata('error', 'Order not found.');
            redirect('retail/admin/orders');
        }

        // Get order items
        $this->db->select('retail_order_items.*, retail_products.name as product_name, retail_products.image');
        $this->db->from('retail_order_items');
        $this->db->join('retail_products', 'retail_products.id = retail_order_items.product_id', 'left');
        $this->db->where('retail_order_items.order_id', $order_id);
        $order['items'] = $this->db->get()->result_array();

        // Get status history
        $this->db->where('order_id', $order_id);
        $this->db->order_by('created_at', 'DESC');
        $order['status_history'] = $this->db->get('retail_order_status_history')->result_array();

        $data['order']      = $order;
        $data['page_title'] = 'Order Details - ' . $order['order_number'];

        $this->load->view('retail/header', $data);
        $this->load->view('retail/order_details', $data);
        $this->load->view('retail/footer', $data);
    }

    public function update_status($order_id, $new_status)
    {
        $retailer_id = $this->session->userdata('retail_id');
        $valid_statuses = ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'];

        if (!in_array($new_status, $valid_statuses)) {
            $this->session->set_flashdata('error', 'Invalid status.');
            redirect('retail/admin/orders');
        }

        $order = $this->db->get_where('retail_orders', ['id' => $order_id, 'retailer_id' => $retailer_id])->row();
        if (!$order) {
            $this->session->set_flashdata('error', 'Order not found.');
            redirect('retail/admin/orders');
        }

        $this->db->trans_start();

        // If status changed to cancelled and it wasn't cancelled before, restore stock
        if ($order->status !== 'cancelled' && $new_status === 'cancelled') {
            $items = $this->db->get_where('retail_order_items', array('order_id' => $order_id))->result();
            foreach ($items as $item) {
                $product = $this->db->get_where('retail_products', array('id' => $item->product_id))->row();
                if ($product) {
                    $new_stock = $product->stock + $item->quantity;
                    $this->db->where('id', $item->product_id)->update('retail_products', array('stock' => $new_stock));
                }
            }
        }

        $update_data = [
            'status' => $new_status,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $remarks = 'Status updated by retailer';
        if ($new_status === 'shipped') {
            $tracking_id = $this->input->post('tracking_id') ?: ('SR' . mt_rand(100000000000, 999999999999));
            $courier_name = $this->input->post('courier_name') ?: 'Delhivery';
            $update_data['awb_code'] = $tracking_id;
            $update_data['courier_name'] = $courier_name;
            $update_data['expected_delivery_date'] = date('d M Y', strtotime('+4 days'));
            $remarks = 'Courier assigned: ' . $courier_name . ' (AWB: ' . $tracking_id . ')';
        }

        $this->db->where('id', $order_id)->where('retailer_id', $retailer_id)->update('retail_orders', $update_data);

        // Insert status history
        $this->db->insert('retail_order_status_history', [
            'order_id' => $order_id,
            'status' => $new_status,
            'remarks' => $remarks,
            'changed_by' => 'retailer',
            'created_at' => date('Y-m-d H:i:s')
        ]);

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('error', 'Database transaction failed.');
        } else {
            $this->session->set_flashdata('success', 'Order status updated successfully.');
        }
        redirect('retail/admin/order/view/' . $order_id);
    }

    public function delete_order($order_id)
    {
        $retailer_id = $this->session->userdata('retail_id');
        $order = $this->db->get_where('retail_orders', ['id' => $order_id, 'retailer_id' => $retailer_id])->row();

        if (!$order) {
            echo json_encode(['status' => false, 'message' => 'Order not found']);
            return;
        }

        $this->db->trans_begin();

        $this->db->where('order_id', $order_id)->delete('retail_order_items');
        $this->db->where('order_id', $order_id)->delete('retail_order_status_history');
        $this->db->where('id', $order_id)->where('retailer_id', $retailer_id)->delete('retail_orders');

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode(['status' => false, 'message' => 'Failed to delete order']);
            return;
        }

        $this->db->trans_commit();
        echo json_encode([
            'status'    => true,
            'message'   => 'Order deleted successfully',
            'csrf_hash' => $this->security->get_csrf_hash()
        ]);
    }

    // Shiprocket integration methods for retail admin
    public function assign_courier($order_id)
    {
        $retailer_id = $this->session->userdata('retail_id');
        $courier_id = $this->input->post('courier_id');
        $etd = $this->input->post('etd');
        
        $order = $this->db->get_where('retail_orders', ['id' => $order_id, 'retailer_id' => $retailer_id])->row();

        if (!$order) {
            echo json_encode(['status' => false, 'message' => 'Order not found']);
            return;
        }

        $this->load->library('shiprocket');
        $response = $this->shiprocket->assign_awb($order->shiprocket_shipment_id, $courier_id);

        if (!empty($response['response']['data']['awb_code'])) {
            $awb_code = $response['response']['data']['awb_code'];
            $courier_name = $response['response']['data']['courier_name'] ?? null;

            // Update retail_orders table
            $this->db->where('id', $order_id)->update('retail_orders', [
                'awb_code'                => $awb_code,
                'courier_name'            => $courier_name,
                'expected_delivery_date'  => $etd,
                'status'                  => 'shipped',
                'updated_at'              => date('Y-m-d H:i:s'),
            ]);

            // Sync update to B2C orders table
            $this->db->where('id', $order_id)->update('orders', [
                'awb_code'                => $awb_code,
                'courier_name'            => $courier_name,
                'expected_delivery_date'  => $etd,
                'status'                  => 'shipped',
                'updated_at'              => date('Y-m-d H:i:s'),
            ]);

            // Log status history in retail_order_status_history
            $this->db->insert('retail_order_status_history', [
                'order_id'   => $order_id,
                'status'     => 'shipped',
                'remarks'    => 'Courier assigned: ' . ($response['response']['data']['courier_name'] ?? ''),
                'changed_by' => 'retailer',
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            // Log status history in B2C order_status_history
            $this->db->insert('order_status_history', [
                'order_id'   => $order_id,
                'status'     => 'shipped',
                'comment'    => 'Courier assigned: ' . ($response['response']['data']['courier_name'] ?? ''),
                'updated_by' => 'retailer',
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            echo json_encode([
                'status'   => true,
                'awb_code' => $awb_code,
            ]);
        } else {
            echo json_encode([
                'status'  => false,
                'message' => $response['message'] ?? 'Failed to assign courier',
            ]);
        }
    }

    public function get_couriers($order_id)
    {
        $retailer_id = $this->session->userdata('retail_id');
        $order = $this->db->select('retail_orders.*, retail_user_addresses.pincode')
            ->from('retail_orders')
            ->join('retail_user_addresses', 'retail_user_addresses.id = retail_orders.address_id', 'left')
            ->where('retail_orders.id', $order_id)
            ->where('retail_orders.retailer_id', $retailer_id)
            ->get()->row();

        if (!$order || empty($order->shiprocket_shipment_id)) {
            echo json_encode(['status' => false, 'message' => 'Shipment not created yet']);
            return;
        }

        $this->load->library('shiprocket');
        $result = $this->shiprocket->get_available_couriers($order->shiprocket_shipment_id);

        echo json_encode($result);
    }

    public function schedule_pickup($order_id)
    {
        $retailer_id = $this->session->userdata('retail_id');
        $order = $this->db->get_where('retail_orders', ['id' => $order_id, 'retailer_id' => $retailer_id])->row();

        if (!$order) {
            echo json_encode(['status' => false, 'message' => 'Order not found']);
            return;
        }

        $this->load->library('shiprocket');
        $response = $this->shiprocket->schedule_pickup($order->shiprocket_shipment_id);

        if (!empty($response['pickup_status']) || stripos($response['message'] ?? '', 'already') !== false) {
            $this->db->where('id', $order_id)->update('retail_orders', ['pickup_scheduled' => 1]);
            $this->db->where('id', $order_id)->update('orders', ['pickup_scheduled' => 1]);
            echo json_encode(['status' => true, 'message' => $response['message'] ?? 'Pickup scheduled successfully']);
        } else {
            echo json_encode(['status' => false, 'message' => $response['message'] ?? 'Failed to schedule pickup']);
        }
    }

    public function download_label($order_id)
    {
        $retailer_id = $this->session->userdata('retail_id');
        $order = $this->db->get_where('retail_orders', ['id' => $order_id, 'retailer_id' => $retailer_id])->row();
        if (!$order) {
            echo json_encode(['status' => false, 'message' => 'Order not found']);
            return;
        }

        if ($order->delivery_type === 'local') {
            echo json_encode(['status' => true, 'url' => site_url('retail/admin/order/print_local_label/' . $order_id)]);
            return;
        }

        if (!empty($order->shiprocket_shipment_id)) {
            try {
                $this->load->library('shiprocket');
                $response = $this->shiprocket->generate_label($order->shiprocket_shipment_id);
                if (!empty($response['label_url'])) {
                    $this->db->where('id', $order_id)->update('retail_orders', ['label_url' => $response['label_url']]);
                    $this->db->where('id', $order_id)->update('orders', ['label_url' => $response['label_url']]);
                }
            } catch (Exception $e) {
                log_message('error', 'Shiprocket label generation failed for retail: ' . $e->getMessage());
            }
        }

        echo json_encode(['status' => true, 'url' => site_url('retail/admin/order/print_label/' . $order_id)]);
    }

    public function download_invoice($order_id)
    {
        $retailer_id = $this->session->userdata('retail_id');
        $order = $this->db->get_where('retail_orders', ['id' => $order_id, 'retailer_id' => $retailer_id])->row();
        if (!$order) {
            echo json_encode(['status' => false, 'message' => 'Order not found']);
            return;
        }

        if (!empty($order->shiprocket_order_id)) {
            try {
                $this->load->library('shiprocket');
                $response = $this->shiprocket->generate_invoice($order->shiprocket_order_id);
                if (!empty($response['invoice_url'])) {
                    $this->db->where('id', $order_id)->update('retail_orders', ['invoice_url' => $response['invoice_url']]);
                    $this->db->where('id', $order_id)->update('orders', ['invoice_url' => $response['invoice_url']]);
                }
            } catch (Exception $e) {
                log_message('error', 'Shiprocket invoice generation failed for retail: ' . $e->getMessage());
            }
        }

        echo json_encode(['status' => true, 'url' => site_url('retail/admin/order/print_invoice/' . $order_id)]);
    }

    public function print_label($order_id)
    {
        $retailer_id = $this->session->userdata('retail_id');

        $this->db->select('retail_orders.*, 
                      retail_users.name as customer_name, 
                      retail_users.email as customer_email, 
                      retail_users.mobile as customer_phone,
                      retail_user_addresses.full_name,
                      retail_user_addresses.mobile as delivery_mobile,
                      retail_user_addresses.address_line1,
                      retail_user_addresses.address_line2,
                      retail_user_addresses.landmark,
                      retail_user_addresses.city,
                      retail_user_addresses.state,
                      retail_user_addresses.pincode,
                      retail_user_addresses.country');
        $this->db->from('retail_orders');
        $this->db->join('retail_users', 'retail_users.id = retail_orders.user_id', 'left');
        $this->db->join('retail_user_addresses', 'retail_user_addresses.id = retail_orders.address_id', 'left');
        $this->db->where('retail_orders.id', $order_id);
        $this->db->where('retail_orders.retailer_id', $retailer_id);
        $order = $this->db->get()->row_array();

        if (!$order) {
            show_404();
        }

        $this->db->select('retail_order_items.*, retail_products.name as product_name');
        $this->db->from('retail_order_items');
        $this->db->join('retail_products', 'retail_products.id = retail_order_items.product_id', 'left');
        $this->db->where('retail_order_items.order_id', $order_id);
        $order['items'] = $this->db->get()->result_array();

        $data['order']      = $order;
        $data['page_title'] = 'Shipping Label - ' . $order['order_number'];

        $this->load->view('retail/shipping_label_view', $data);
    }

    public function print_local_label($order_id)
    {
        $retailer_id = $this->session->userdata('retail_id');

        $this->db->select('retail_orders.*, 
                      retail_users.name as customer_name, 
                      retail_users.email as customer_email, 
                      retail_users.mobile as customer_phone,
                      retail_user_addresses.full_name,
                      retail_user_addresses.mobile as delivery_mobile,
                      retail_user_addresses.address_line1,
                      retail_user_addresses.address_line2,
                      retail_user_addresses.landmark,
                      retail_user_addresses.city,
                      retail_user_addresses.state,
                      retail_user_addresses.pincode,
                      retail_user_addresses.country');
        $this->db->from('retail_orders');
        $this->db->join('retail_users', 'retail_users.id = retail_orders.user_id', 'left');
        $this->db->join('retail_user_addresses', 'retail_user_addresses.id = retail_orders.address_id', 'left');
        $this->db->where('retail_orders.id', $order_id);
        $this->db->where('retail_orders.retailer_id', $retailer_id);
        $order = $this->db->get()->row_array();

        if (!$order) {
            show_404();
        }

        $this->db->select('retail_order_items.*, retail_products.name as product_name');
        $this->db->from('retail_order_items');
        $this->db->join('retail_products', 'retail_products.id = retail_order_items.product_id', 'left');
        $this->db->where('retail_order_items.order_id', $order_id);
        $order['items'] = $this->db->get()->result_array();

        $data['order']      = $order;
        $data['page_title'] = 'Shipping Label - ' . $order['order_number'];

        $this->load->view('retail/local_label_view', $data);
    }

    public function print_invoice($order_id)
    {
        $retailer_id = $this->session->userdata('retail_id');

        $this->db->select('retail_orders.*, 
                  retail_users.name as customer_name, 
                  retail_users.email as customer_email, 
                  retail_users.mobile as customer_phone,
                  retail_users.gst_number as customer_gst_number,
                  retail_user_addresses.full_name,
                  retail_user_addresses.mobile as delivery_mobile,
                  retail_user_addresses.address_line1,
                  retail_user_addresses.address_line2,
                  retail_user_addresses.landmark,
                  retail_user_addresses.city,
                  retail_user_addresses.state,
                  retail_user_addresses.pincode,
                  retail_user_addresses.country');
        $this->db->from('retail_orders');
        $this->db->join('retail_users', 'retail_users.id = retail_orders.user_id', 'left');
        $this->db->join('retail_user_addresses', 'retail_user_addresses.id = retail_orders.address_id', 'left');
        $this->db->where('retail_orders.id', $order_id);
        $this->db->where('retail_orders.retailer_id', $retailer_id);
        $order = $this->db->get()->row_array();

        if (!$order) {
            show_404();
        }

        $this->db->select('retail_order_items.*, retail_products.name as product_name, retail_products.hsn_code');
        $this->db->from('retail_order_items');
        $this->db->join('retail_products', 'retail_products.id = retail_order_items.product_id', 'left');
        $this->db->where('retail_order_items.order_id', $order_id);
        $order['items'] = $this->db->get()->result_array();

        $data['order']      = $order;
        $data['page_title'] = 'Tax Invoice - ' . $order['order_number'];

        $this->load->view('retail/invoice_view', $data);
    }

    public function refresh_tracking($order_id)
    {
        $retailer_id = $this->session->userdata('retail_id');
        $order = $this->db->get_where('retail_orders', ['id' => $order_id, 'retailer_id' => $retailer_id])->row();

        if (!$order || empty($order->shiprocket_shipment_id)) {
            echo json_encode(['status' => false, 'message' => 'Shipment not created yet']);
            return;
        }

        $this->load->library('shiprocket');
        $result = $this->shiprocket->track_order($order_id);

        if (!empty($result['data']['tracking_data']['shipment_track'][0]['current_status'])) {
            $status = $result['data']['tracking_data']['shipment_track'][0]['current_status'];
            
            $this->db->where('id', $order_id)->update('retail_orders', [
                'tracking_status' => $status,
                'updated_at'      => date('Y-m-d H:i:s'),
            ]);
            
            $this->db->where('id', $order_id)->update('orders', [
                'tracking_status' => $status,
                'updated_at'      => date('Y-m-d H:i:s'),
            ]);
        }

        echo json_encode(['status' => true, 'data' => $result]);
    }
}
