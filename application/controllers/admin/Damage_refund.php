<?php defined('BASEPATH') or exit('No direct script access allowed');

class Damage_refund extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->file(APPPATH . 'controllers/admin/Login.php');
        Login::check_login();

        $this->load->model('General_model');
        $this->load->library([
            'session',
            'form_validation',
            'pagination'
        ]);

        $this->load->helper([
            'url',
            'form'
        ]);
    }

    public function index()
    {
        $data['page_title'] = 'Damage / Refund Requests';

        $this->load->view('admin/includes/header', $data);
        $this->load->view('admin/damage_refund_view', $data);
        $this->load->view('admin/includes/footer', $data);
    }

    // AJAX: Get requests with pagination and filters
    public function get_requests()
    {
        $search        = trim($this->input->get_post('search', true) ?? '');
        $request_type  = trim($this->input->get_post('request_type', true) ?? '');
        $damage_reason = trim($this->input->get_post('damage_reason', true) ?? '');
        $status        = trim($this->input->get_post('status', true) ?? '');
        $start_date    = trim($this->input->get_post('start_date', true) ?? '');
        $end_date      = trim($this->input->get_post('end_date', true) ?? '');
        $page          = (int)($this->input->get_post('page', true) ?: 1);
        $limit         = 10;
        $offset        = ($page - 1) * $limit;

        // Build query
        $this->db->select('drr.*, 
                    users.name as customer_name, 
                    users.mobile as customer_phone,
                    users.email as customer_email,
                    orders.order_number,
                    orders.created_at as order_created_at,
                    order_items.product_name,
                    order_items.price as product_price');
        $this->db->from('damage_refund_requests drr');
        $this->db->join('users', 'users.id = drr.user_id', 'left');
        $this->db->join('orders', 'orders.id = drr.order_id', 'left');
        $this->db->join('order_items', 'order_items.id = drr.order_product_id', 'left');

        // Apply filters
        if (!empty($request_type)) {
            $this->db->where('drr.request_type', $request_type);
        }
        if (!empty($damage_reason)) {
            $this->db->where('drr.damage_reason', $damage_reason);
        }
        if (!empty($status)) {
            $this->db->where('drr.status', $status);
        }
        if (!empty($start_date)) {
            $this->db->where('DATE(drr.created_at) >=', $start_date);
        }
        if (!empty($end_date)) {
            $this->db->where('DATE(drr.created_at) <=', $end_date);
        }
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('drr.request_number', $search);
            $this->db->or_like('users.name', $search);
            $this->db->or_like('users.mobile', $search);
            $this->db->or_like('orders.order_number', $search);
            $this->db->or_like('order_items.product_name', $search);
            $this->db->group_end();
        }

        // Get total
        $total_records = $this->db->count_all_results('', false);
        $total_pages   = (int) ceil($total_records / $limit);

        // Get paginated results
        $requests = $this->db
            ->order_by('drr.created_at', 'DESC')
            ->limit($limit, $offset)
            ->get()
            ->result_array();

        // Generate HTML
        $html       = $this->generate_requests_html($requests, $offset);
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

    private function generate_requests_html($requests, $offset = 0)
    {
        if (empty($requests)) {
            return '
                <tr>
                    <td colspan="12" style="text-align:center; padding:50px; color:#666;">
                        <i class="fas fa-exclamation-triangle" style="font-size:42px; margin-bottom:14px; display:block;"></i>
                        <p>No damage / refund requests found.</p>
                    </td>
                </tr>
            ';
        }

        $html = '';
        foreach ($requests as $i => $req) {
            // Status badge
            $status_classes = [
                'pending'           => 'badge-pending',
                'under_review'      => 'badge-processing',
                'approved'          => 'badge-confirmed',
                'refund_processing' => 'badge-shipped',
                'refunded'          => 'badge-delivered',
                'rejected'          => 'badge-cancelled'
            ];
            $status_class = $status_classes[$req['status']] ?? 'badge-pending';
            
            // Format status label
            $status_labels = [
                'pending'           => 'Pending',
                'under_review'      => 'Under Review',
                'approved'          => 'Approved',
                'refund_processing' => 'Refund Processing',
                'refunded'          => 'Refunded',
                'rejected'          => 'Rejected'
            ];
            $status_label = $status_labels[$req['status']] ?? ucfirst($req['status']);

            // Request Type badge
            $type_color = $req['request_type'] === 'refund' ? '#e57373' : '#42a5f5';
            $type_bg = $req['request_type'] === 'refund' ? 'rgba(244, 67, 54, 0.15)' : 'rgba(33, 150, 243, 0.15)';
            $type_border = $req['request_type'] === 'refund' ? 'rgba(244, 67, 54, 0.3)' : 'rgba(33, 150, 243, 0.3)';

            $type_badge = '<span style="padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 600; text-transform: uppercase; background:' . $type_bg . '; color:' . $type_color . '; border: 1px solid ' . $type_border . ';">' . ucfirst($req['request_type']) . '</span>';

            $view_url = site_url('admin/damage_refund/view/' . $req['id']);

            $html .= '
                <tr>
                    <td>' . ($offset + $i + 1) . '</td>
                    <td style="font-weight: 600; color: #fff;">' . htmlspecialchars($req['request_number'], ENT_QUOTES, 'UTF-8') . '</td>
                    <td>
                        <div style="font-weight: 500;">' . htmlspecialchars($req['customer_name'] ?? 'Unknown', ENT_QUOTES, 'UTF-8') . '</div>
                        <div style="font-size: 11px; color: #999;">' . htmlspecialchars($req['customer_phone'] ?? '', ENT_QUOTES, 'UTF-8') . '</div>
                    </td>
                    <td>
                        <div style="font-weight: 500;">#' . htmlspecialchars($req['order_number'] ?? $req['order_id'], ENT_QUOTES, 'UTF-8') . '</div>
                        <div style="font-size: 11px; color: #666;">' . (!empty($req['order_created_at']) ? date('d-m-Y', strtotime($req['order_created_at'])) : '') . '</div>
                    </td>
                    <td style="max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                        ' . htmlspecialchars($req['product_name'] ?? 'N/A', ENT_QUOTES, 'UTF-8') . '
                    </td>
                    <td style="font-weight: 500;">₹' . number_format((float)($req['product_price'] ?? 0), 2) . '</td>
                    <td>' . $type_badge . '</td>
                    <td style="font-size: 12px; color: #ccc;">' . htmlspecialchars($req['damage_reason'], ENT_QUOTES, 'UTF-8') . '</td>
                    <td style="font-size: 12px; color: #ccc;">' . date('d-m-Y H:i', strtotime($req['created_at'])) . '</td>
                    <td style="font-weight: 600; color: #81c784;">₹' . number_format((float)$req['refund_amount'], 2) . '</td>
                    <td>
                        <span class="order-status-badge ' . $status_class . '">' . $status_label . '</span>
                    </td>
                    <td>
                        <div style="display:flex; gap:6px;">
                            <a href="' . $view_url . '" class="action-btn view" title="View Request Details">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="' . site_url('admin/damage_refund/delete/' . $req['id']) . '" class="action-btn delete" title="Delete Request" onclick="return confirm(\'Are you sure you want to delete this damage / refund request and all uploaded evidence?\')">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </div>
                    </td>
                </tr>
            ';
        }

        return $html;
    }

    private function generate_pagination($current_page, $total_pages)
    {
        if ($total_pages <= 1) {
            return '';
        }

        $html  = '<div class="custom-pagination">';
        $html .= '<div class="pagination-container">';

        // Previous button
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

        // Calculate 3 page buttons
        $start_page = max(1, $current_page - 1);
        $end_page   = min($total_pages, $start_page + 2);

        if ($end_page - $start_page < 2) {
            $start_page = max(1, $end_page - 2);
        }

        // Page buttons
        for ($i = $start_page; $i <= $end_page; $i++) {
            $active = $i == $current_page ? 'active' : '';
            $html .= '
                <button class="pagination-btn ' . $active . '" data-page="' . $i . '">
                    ' . $i . '
                </button>
            ';
        }

        // Last page with dots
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

        // Next button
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

        $html .= '</div>'; // pagination-container
        $html .= '</div>'; // custom-pagination

        return $html;
    }

    public function view($id = 0)
    {
        $id = (int)$id;
        if ($id <= 0) {
            $this->session->set_flashdata('error', 'Invalid Request ID.');
            redirect('admin/damage_refund');
        }

        // Fetch Request detail with customer and order data
        $this->db->select('drr.*, 
                    users.name as customer_name, 
                    users.mobile as customer_phone, 
                    users.email as customer_email,
                    orders.order_number, 
                    orders.created_at as order_created_at,
                    order_items.product_id,
                    order_items.product_name, 
                    order_items.product_image, 
                    order_items.price as product_price,
                    order_items.quantity as order_quantity');
        $this->db->from('damage_refund_requests drr');
        $this->db->join('users', 'users.id = drr.user_id', 'left');
        $this->db->join('orders', 'orders.id = drr.order_id', 'left');
        $this->db->join('order_items', 'order_items.id = drr.order_product_id', 'left');
        $this->db->where('drr.id', $id);
        $request = $this->db->get()->row_array();

        if (!$request) {
            $this->session->set_flashdata('error', 'Damage / Refund Request not found.');
            redirect('admin/damage_refund');
        }

        // Fetch associated files
        $files = $this->db->get_where('damage_refund_request_files', ['request_id' => $id])->result_array();
        $request['files'] = $files;

        // Fetch name of approver/rejecter/processer if set
        if (!empty($request['approved_by'])) {
            $approver = $this->db->select('name')->get_where('users', ['id' => $request['approved_by']])->row();
            $request['approved_by_name'] = $approver ? $approver->name : 'Admin';
        }
        if (!empty($request['rejected_by'])) {
            $rejecter = $this->db->select('name')->get_where('users', ['id' => $request['rejected_by']])->row();
            $request['rejected_by_name'] = $rejecter ? $rejecter->name : 'Admin';
        }
        if (!empty($request['refund_processed_by'])) {
            $processer = $this->db->select('name')->get_where('users', ['id' => $request['refund_processed_by']])->row();
            $request['refund_processed_by_name'] = $processer ? $processer->name : 'Admin';
        }

        $data['request'] = $request;
        $data['page_title'] = 'Request details - ' . $request['request_number'];

        $this->load->view('admin/includes/header', $data);
        $this->load->view('admin/damage_refund_detail', $data);
        $this->load->view('admin/includes/footer', $data);
    }

    public function update_status($id = 0)
    {
        $id = (int)$id;
        if ($id <= 0) {
            $this->session->set_flashdata('error', 'Invalid Request ID.');
            redirect('admin/damage_refund');
        }

        $request = $this->db->get_where('damage_refund_requests', ['id' => $id])->row();
        if (!$request) {
            $this->session->set_flashdata('error', 'Request not found.');
            redirect('admin/damage_refund');
        }

        $action = trim($this->input->post('action', true) ?? '');
        $admin_id = $this->session->userdata('admin_id');
        $current_time = date('Y-m-d H:i:s');
        $admin_remark = trim($this->input->post('admin_remark', true) ?? '');

        // State Machine validation
        if ($action === 'mark_under_review') {
            if ($request->status !== 'pending') {
                $this->session->set_flashdata('error', 'Request status can only be set to Under Review from Pending.');
                redirect('admin/damage_refund/view/' . $id);
            }

            $this->db->where('id', $id)->update('damage_refund_requests', [
                'status'     => 'under_review',
                'updated_at' => $current_time
            ]);
            $this->session->set_flashdata('success', 'Request is now Under Review.');

        } elseif ($action === 'approve') {
            if ($request->status !== 'under_review') {
                $this->session->set_flashdata('error', 'Request can only be Approved from Under Review.');
                redirect('admin/damage_refund/view/' . $id);
            }

            $this->db->where('id', $id)->update('damage_refund_requests', [
                'status'       => 'approved',
                'admin_remark' => !empty($admin_remark) ? $admin_remark : $request->admin_remark,
                'approved_by'  => $admin_id,
                'approved_at'  => $current_time,
                'updated_at'   => $current_time
            ]);
            $this->session->set_flashdata('success', 'Request approved successfully.');

        } elseif ($action === 'reject') {
            if ($request->status !== 'pending' && $request->status !== 'under_review') {
                $this->session->set_flashdata('error', 'Request can only be Rejected from Pending or Under Review.');
                redirect('admin/damage_refund/view/' . $id);
            }

            if (empty($admin_remark)) {
                $this->session->set_flashdata('error', 'Rejection remark is required.');
                redirect('admin/damage_refund/view/' . $id);
            }

            $this->db->where('id', $id)->update('damage_refund_requests', [
                'status'       => 'rejected',
                'admin_remark' => $admin_remark,
                'rejected_by'  => $admin_id,
                'rejected_at'  => $current_time,
                'updated_at'   => $current_time
            ]);
            $this->session->set_flashdata('success', 'Request rejected successfully.');

        } elseif ($action === 'start_refund_processing') {
            if ($request->request_type !== 'refund') {
                $this->session->set_flashdata('error', 'Refund Processing is only allowed for Refund requests.');
                redirect('admin/damage_refund/view/' . $id);
            }
            if ($request->status !== 'approved') {
                $this->session->set_flashdata('error', 'Refund Processing can only start after approval.');
                redirect('admin/damage_refund/view/' . $id);
            }

            $refund_method = trim($this->input->post('refund_method', true) ?? '');
            $refund_amount = (float)$this->input->post('refund_amount', true);

            if (empty($refund_method)) {
                $this->session->set_flashdata('error', 'Refund method is required.');
                redirect('admin/damage_refund/view/' . $id);
            }

            if ($refund_amount <= 0) {
                $this->session->set_flashdata('error', 'Valid refund amount is required.');
                redirect('admin/damage_refund/view/' . $id);
            }

            // Verify duplicate processing (redundant check)
            if ($request->status === 'refund_processing') {
                $this->session->set_flashdata('error', 'Refund processing has already been started.');
                redirect('admin/damage_refund/view/' . $id);
            }

            $this->db->where('id', $id)->update('damage_refund_requests', [
                'status'              => 'refund_processing',
                'refund_method'       => $refund_method,
                'refund_amount'       => $refund_amount,
                'refund_processed_by' => $admin_id,
                'refund_processed_at' => $current_time,
                'updated_at'          => $current_time
            ]);
            $this->session->set_flashdata('success', 'Refund processing started.');

        } elseif ($action === 'complete_refund') {
            if ($request->request_type !== 'refund') {
                $this->session->set_flashdata('error', 'Only Refund requests can be marked as Refunded.');
                redirect('admin/damage_refund/view/' . $id);
            }
            if ($request->status !== 'refund_processing') {
                $this->session->set_flashdata('error', 'Refund can only be completed when status is Refund Processing.');
                redirect('admin/damage_refund/view/' . $id);
            }

            $ref_id = trim($this->input->post('refund_transaction_id', true) ?? '');
            if (empty($ref_id)) {
                $this->session->set_flashdata('error', 'Transaction / Reference ID is required to complete the refund.');
                redirect('admin/damage_refund/view/' . $id);
            }

            $completion_remark = trim($this->input->post('completion_remark', true) ?? '');
            $final_remark = $request->admin_remark;
            if (!empty($completion_remark)) {
                $final_remark = (!empty($final_remark) ? $final_remark . "\n" : "") . "Refund completion note: " . $completion_remark;
            }

            $this->db->where('id', $id)->update('damage_refund_requests', [
                'status'                => 'refunded',
                'refund_transaction_id' => $ref_id,
                'admin_remark'          => $final_remark,
                'updated_at'            => $current_time
            ]);
            $this->session->set_flashdata('success', 'Refund completed and status updated to Refunded.');

        } else {
            $this->session->set_flashdata('error', 'Invalid action.');
        }

        redirect('admin/damage_refund/view/' . $id);
    }

    public function delete($id = 0)
    {
        $id = (int)$id;
        if ($id <= 0) {
            $this->session->set_flashdata('error', 'Invalid Request ID.');
            redirect('admin/damage_refund');
        }

        $request = $this->db->get_where('damage_refund_requests', ['id' => $id])->row();
        if (!$request) {
            $this->session->set_flashdata('error', 'Damage / Refund request not found.');
            redirect('admin/damage_refund');
        }

        // Delete uploaded files
        $files = $this->db->get_where('damage_refund_request_files', ['request_id' => $id])->result_array();
        foreach ($files as $f) {
            if (!empty($f['file_path'])) {
                $filepath = './' . $f['file_path'];
                if (file_exists($filepath)) {
                    @unlink($filepath);
                }
            }
        }

        // Delete files records
        $this->db->where('request_id', $id)->delete('damage_refund_request_files');

        // Delete request record
        $this->db->where('id', $id)->delete('damage_refund_requests');

        $this->session->set_flashdata('success', 'Damage / Refund request and evidence files deleted successfully.');
        redirect('admin/damage_refund');
    }
}
