<?php defined('BASEPATH') or exit('No direct script access allowed');

class Partners extends CI_Controller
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
    | Partners List View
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

        $this->db->from('partners');

        if ($search !== '') {
            $this->db->group_start()
                ->like('partner_name', $search)
                ->or_like('email', $search)
                ->or_like('mobile_number', $search)
                ->or_like('business_name', $search)
                ->group_end();
        }

        if ($status !== null && $status !== '') {
            $this->db->where('status', $status);
        }

        $total_records = $this->db->count_all_results('', false);
        $total_pages   = ceil($total_records / $limit);

        switch ($sort) {
            case 'oldest':
                $this->db->order_by('created_at', 'ASC');
                break;
            default:
                $this->db->order_by('created_at', 'DESC');
        }

        $this->db->limit($limit, $offset);
        $data['partners']  = $this->db->get()->result();
        
        $data['pagination']    = $this->generate_pagination($page, $total_pages, $search, $status, $sort);
        $data['total_records'] = $total_records;
        $data['page_title']    = 'Partners';

        $this->load->view('admin/includes/header', $data);
        $this->load->view('admin/partner_list', $data);
        $this->load->view('admin/includes/footer', $data);
    }

    /*
    |--------------------------------------------------------------------------
    | View Partner Details
    |--------------------------------------------------------------------------
    */
    public function view($id = 0)
    {
        $id = (int)$id;
        $partner = $this->db->get_where('partners', ['id' => $id])->row();

        if (!$partner) {
            $this->session->set_flashdata('error', 'Partner not found.');
            redirect('admin/partners');
        }

        // Fetch related docs, investments, and agreements
        $documents = $this->db->get_where('partner_documents', ['partner_id' => $id])->result();
        $investment = $this->db->order_by('created_at', 'DESC')->get_where('partner_investments', ['partner_id' => $id])->row();
        $agreement = $this->db->order_by('created_at', 'DESC')->get_where('partner_agreements', ['partner_id' => $id])->row();

        // Fetch payment and profit histories
        $payments = $this->db->order_by('created_at', 'DESC')->get_where('partner_payments', ['partner_id' => $id])->result();
        $profits  = $this->db->order_by('created_at', 'DESC')->get_where('partner_profit_history', ['partner_id' => $id])->result();

        // Financial Aggregations
        $total_successful_payments = $this->db->select_sum('amount')
            ->where(['partner_id' => $id, 'status' => 'success'])
            ->get('partner_payments')
            ->row()
            ->amount ?? 0;

        $total_successful_investments = $this->db->select_sum('amount')
            ->where(['partner_id' => $id, 'status' => 'success', 'payment_type' => 'investment'])
            ->get('partner_payments')
            ->row()
            ->amount ?? 0;

        $data['partner']                      = $partner;
        $data['documents']                    = $documents;
        $data['investment']                   = $investment;
        $data['agreement']                    = $agreement;
        $data['payments']                     = $payments;
        $data['profits']                      = $profits;
        $data['total_successful_payments']    = floatval($total_successful_payments);
        $data['total_successful_investments'] = floatval($total_successful_investments);
        $data['page_title']                   = 'Partner Details';

        $this->load->view('admin/includes/header', $data);
        $this->load->view('admin/partner_detail', $data);
        $this->load->view('admin/includes/footer', $data);
    }

    /*
    |--------------------------------------------------------------------------
    | Update Status & Remarks & Activation
    |--------------------------------------------------------------------------
    */
    public function update_status($id = 0)
    {
        $id = (int)$id;
        $partner = $this->db->get_where('partners', ['id' => $id])->row();

        if (!$partner) {
            $this->session->set_flashdata('error', 'Partner not found.');
            redirect('admin/partners');
        }

        $status = $this->input->post('status', true);
        $remarks = $this->input->post('admin_remarks', true);
        $account_active = $this->input->post('account_active', true) ? 1 : 0;

        if (!in_array($status, ['pending', 'approved', 'rejected'])) {
            $this->session->set_flashdata('error', 'Invalid application status value.');
            redirect('admin/partners/view/' . $id);
        }

        $this->db->where('id', $id)->update('partners', [
            'status'         => $status,
            'admin_remarks'  => $remarks,
            'account_active' => $account_active,
            'updated_at'     => date('Y-m-d H:i:s')
        ]);

        $this->session->set_flashdata('success', 'Partner application status updated successfully.');
        redirect('admin/partners/view/' . $id);
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Partner
    |--------------------------------------------------------------------------
    */
    public function delete($id = 0)
    {
        $id = (int)$id;
        $partner = $this->db->get_where('partners', ['id' => $id])->row();

        if (!$partner) {
            $this->session->set_flashdata('error', 'Partner not found.');
            redirect('admin/partners');
        }

        $upload_dir = './uploads/partners/';

        // 1. Delete documents
        $documents = $this->db->get_where('partner_documents', ['partner_id' => $id])->result();
        foreach ($documents as $doc) {
            if (!empty($doc->document_url) && !filter_var($doc->document_url, FILTER_VALIDATE_URL)) {
                $doc_path = $upload_dir . $doc->document_url;
                if (file_exists($doc_path)) {
                    @unlink($doc_path);
                }
            }
        }
        $this->db->where('partner_id', $id)->delete('partner_documents');

        // 2. Delete agreements
        $agreements = $this->db->get_where('partner_agreements', ['partner_id' => $id])->result();
        foreach ($agreements as $agr) {
            if (!empty($agr->agreement_file_url) && !filter_var($agr->agreement_file_url, FILTER_VALIDATE_URL)) {
                $agr_path = $upload_dir . $agr->agreement_file_url;
                if (file_exists($agr_path)) {
                    @unlink($agr_path);
                }
            }
        }
        $this->db->where('partner_id', $id)->delete('partner_agreements');

        // 3. Delete partner investments
        $this->db->where('partner_id', $id)->delete('partner_investments');

        // 4. Delete partner payments
        $this->db->where('partner_id', $id)->delete('partner_payments');

        // 5. Delete partner profit history
        $this->db->where('partner_id', $id)->delete('partner_profit_history');

        // 6. Delete partner
        $this->db->where('id', $id)->delete('partners');

        $this->session->set_flashdata('success', 'Partner application and associated data deleted successfully.');
        redirect('admin/partners');
    }

    /*
    |--------------------------------------------------------------------------
    | Update Proposed Investment status
    |--------------------------------------------------------------------------
    */
    public function update_investment($id = 0)
    {
        $id = (int)$id;
        $partner = $this->db->get_where('partners', ['id' => $id])->row();

        if (!$partner) {
            $this->session->set_flashdata('error', 'Partner not found.');
            redirect('admin/partners');
        }

        $proposed_investment = $this->input->post('proposed_investment', true);
        $investment_date     = $this->input->post('investment_date', true);
        $payment_mode        = $this->input->post('payment_mode', true);
        $source_of_funds     = $this->input->post('source_of_funds', true);
        $investment_status   = $this->input->post('investment_status', true);

        if (!in_array($investment_status, ['pending', 'received', 'partial', 'failed'])) {
            $this->session->set_flashdata('error', 'Invalid investment status.');
            redirect('admin/partners/view/' . $id);
        }

        $existing = $this->db->get_where('partner_investments', ['partner_id' => $id])->row();

        $db_data = [
            'proposed_investment' => $proposed_investment,
            'investment_date'     => !empty($investment_date) ? $investment_date : null,
            'payment_mode'        => $payment_mode,
            'source_of_funds'     => $source_of_funds,
            'investment_status'   => $investment_status,
        ];

        if ($existing) {
            $this->db->where('id', $existing->id)->update('partner_investments', $db_data);
        } else {
            $db_data['partner_id']     = $id;
            $db_data['terms_accepted'] = 1;
            $db_data['created_at']     = date('Y-m-d H:i:s');
            $this->db->insert('partner_investments', $db_data);
        }

        $this->session->set_flashdata('success', 'Partner investment status updated successfully.');
        redirect('admin/partners/view/' . $id);
    }

    /*
    |--------------------------------------------------------------------------
    | Update Agreement details & PDF
    |--------------------------------------------------------------------------
    */
    public function update_agreement($id = 0)
    {
        $id = (int)$id;
        $partner = $this->db->get_where('partners', ['id' => $id])->row();

        if (!$partner) {
            $this->session->set_flashdata('error', 'Partner not found.');
            redirect('admin/partners');
        }

        $agreement_status     = $this->input->post('agreement_status', true);
        $equity_percent       = $this->input->post('equity_percent', true);
        $profit_share_percent = $this->input->post('profit_share_percent', true);
        $signed_date          = $this->input->post('signed_date', true);

        if (!in_array($agreement_status, ['draft', 'sent', 'signed', 'rejected'])) {
            $this->session->set_flashdata('error', 'Invalid agreement status value.');
            redirect('admin/partners/view/' . $id);
        }

        $existing = $this->db->get_where('partner_agreements', ['partner_id' => $id])->row();

        $errors = [];
        $file_name = null;
        if (!empty($_FILES['agreement_file']['name'])) {
            $upload_dir = './uploads/partners/';
            if (!is_dir($upload_dir)) {
                @mkdir($upload_dir, 0777, true);
            }
            $config = [
                'upload_path'   => $upload_dir,
                'allowed_types' => 'pdf|jpg|jpeg|png|webp',
                'max_size'      => 10240,
                'encrypt_name'  => TRUE
            ];
            $this->load->library('upload');
            $this->upload->initialize($config);

            if ($this->upload->do_upload('agreement_file')) {
                $file_name = $this->upload->data('file_name');
                if ($existing && !empty($existing->agreement_file_url)) {
                    @unlink($upload_dir . $existing->agreement_file_url);
                }
            } else {
                $this->session->set_flashdata('error', 'File Upload Error: ' . $this->upload->display_errors('', ''));
                redirect('admin/partners/view/' . $id);
            }
        }

        $db_data = [
            'agreement_status'     => $agreement_status,
            'equity_percent'       => !empty($equity_percent) ? floatval($equity_percent) : null,
            'profit_share_percent' => !empty($profit_share_percent) ? floatval($profit_share_percent) : null,
            'signed_date'          => !empty($signed_date) ? $signed_date : null,
        ];

        if ($file_name !== null) {
            $db_data['agreement_file_url'] = $file_name;
        }

        if ($existing) {
            $this->db->where('id', $existing->id)->update('partner_agreements', $db_data);
        } else {
            $db_data['partner_id'] = $id;
            $db_data['created_at'] = date('Y-m-d H:i:s');
            $this->db->insert('partner_agreements', $db_data);
        }

        // Auto insert into partner_documents if dynamic type = agreement
        if ($file_name !== null) {
            $this->db->insert('partner_documents', [
                'partner_id'    => $id,
                'document_type' => 'agreement',
                'document_url'  => $file_name,
                'uploaded_at'   => date('Y-m-d H:i:s')
            ]);
        }

        $this->session->set_flashdata('success', 'Partner agreement status updated successfully.');
        redirect('admin/partners/view/' . $id);
    }

    /*
    |--------------------------------------------------------------------------
    | AJAX: Get Partners list with filters and pagination
    |--------------------------------------------------------------------------
    */
    public function get_partners()
    {
        $search = trim($this->input->post('search', true) ?? '');
        $status = $this->input->post('status', true);
        $sort   = trim($this->input->post('sort', true) ?? 'newest');
        $page   = (int)($this->input->post('page', true) ?: 1);
        $limit  = 10;
        $offset = ($page - 1) * $limit;

        $this->db->from('partners');

        if ($search !== '') {
            $this->db->group_start()
                ->like('partner_name', $search)
                ->or_like('email', $search)
                ->or_like('mobile_number', $search)
                ->or_like('business_name', $search)
                ->group_end();
        }

        if ($status !== null && $status !== '') {
            $this->db->where('status', $status);
        }

        $total_records = $this->db->count_all_results('', false);
        $total_pages   = ceil($total_records / $limit);

        switch ($sort) {
            case 'oldest':
                $this->db->order_by('created_at', 'ASC');
                break;
            default:
                $this->db->order_by('created_at', 'DESC');
        }

        $this->db->limit($limit, $offset);
        $partners = $this->db->get()->result();

        $html       = $this->generate_partners_html($partners, $offset);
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

    private function generate_partners_html($partners, $offset = 0)
    {
        if (empty($partners)) {
            return '
                <tr>
                    <td colspan="8" style="text-align:center; padding:70px 20px; color:#666;">
                        <i class="fas fa-users-cog" style="font-size:48px; margin-bottom:16px; display:block; opacity:0.3; color: var(--primary-red);"></i>
                        <p class="fw-bold text-white mb-1" style="font-size:15px;">No partner applications found</p>
                        <p style="font-size:13px; color:#999; margin:0;">Try adjusting your search query or filters.</p>
                    </td>
                </tr>
            ';
        }

        $html = '';
        foreach ($partners as $i => $pt) {
            $active_badge = $pt->account_active 
                ? '<span class="badge rounded-pill bg-success text-white px-2 py-0.5" style="font-size: 10px; font-weight: 500;"><i class="fas fa-check me-1"></i>Active</span>'
                : '<span class="badge rounded-pill bg-secondary text-white px-2 py-0.5" style="font-size: 10px; font-weight: 500;">Inactive</span>';

            if ($pt->status === 'approved') {
                $status_badge = '<span class="badge rounded-pill bg-success text-white px-2.5 py-1" style="font-size:11px; font-weight: 600; letter-spacing: 0.3px;"><i class="fas fa-check-circle me-1"></i>Approved</span>';
            } elseif ($pt->status === 'rejected') {
                $status_badge = '<span class="badge rounded-pill bg-danger text-white px-2.5 py-1" style="font-size:11px; font-weight: 600; letter-spacing: 0.3px;"><i class="fas fa-times-circle me-1"></i>Rejected</span>';
            } else {
                $status_badge = '<span class="badge rounded-pill bg-warning text-dark px-2.5 py-1" style="font-size:11px; font-weight: 600; letter-spacing: 0.3px;"><i class="fas fa-clock me-1"></i>Pending</span>';
            }

            $created_at = date('Y-m-d H:i', strtotime($pt->created_at));
            $view_url = site_url('admin/partners/view/' . $pt->id);
            $delete_url = site_url('admin/partners/delete/' . $pt->id);
            
            $partner_name_esc  = htmlspecialchars($pt->partner_name, ENT_QUOTES, 'UTF-8');
            $email_esc         = htmlspecialchars($pt->email, ENT_QUOTES, 'UTF-8');
            $mobile_esc        = htmlspecialchars($pt->mobile_number, ENT_QUOTES, 'UTF-8');
            $business_esc      = htmlspecialchars($pt->business_name ?? '', ENT_QUOTES, 'UTF-8');
            $type_esc          = htmlspecialchars($pt->partnership_type ?? '', ENT_QUOTES, 'UTF-8');
            $city_esc          = htmlspecialchars($pt->city ?? '', ENT_QUOTES, 'UTF-8');
            $state_esc         = htmlspecialchars($pt->state ?? '', ENT_QUOTES, 'UTF-8');
            $remarks_esc       = htmlspecialchars($pt->admin_remarks ?? '', ENT_QUOTES, 'UTF-8');
            $investment_esc    = number_format($pt->investment_amount, 2);

            $payment_btn = '';
            if ($pt->status === 'approved') {
                $payment_btn = '
                            <button class="action-btn payment-btn" 
                                data-bs-toggle="modal" 
                                data-bs-target="#paymentModal"
                                data-id="' . $pt->id . '"
                                data-name="' . $partner_name_esc . '"
                                data-business="' . $business_esc . '"
                                data-mobile="' . $mobile_esc . '"
                                data-status="' . $pt->status . '"
                                title="Add Payment" 
                                style="border-color: #2e7d32; color: #2e7d32; background: rgba(46, 125, 50, 0.05);">
                                <i class="fas fa-money-bill-wave"></i>
                            </button>
                ';
            }

            $html .= '
                <tr class="border-bottom transition-all" style="border-color: rgba(255, 255, 255, 0.05) !important;">
                    <td class="py-3 px-4 text-muted-custom fw-medium">' . ($offset + $i + 1) . '</td>
                    <td class="py-3 px-3">
                        <div class="fw-bold text-white">' . $partner_name_esc . '</div>
                        <div class="text-muted-custom small">' . $email_esc . '</div>
                    </td>
                    <td class="py-3 px-3">
                        <div class="text-white fw-medium">' . $mobile_esc . '</div>
                        <div class="mt-1">' . $active_badge . '</div>
                    </td>
                    <td class="py-3 px-3">
                        <div class="text-white fw-bold">' . $business_esc . '</div>
                        <div class="text-muted-custom small">' . ucwords(str_replace('_', ' ', $type_esc)) . '</div>
                    </td>
                    <td class="py-3 px-3">
                        <div class="text-white fw-semibold">₹' . $investment_esc . '</div>
                        <div class="text-muted-custom small">' . ucwords(str_replace('_', ' ', $pt->investment_mode)) . '</div>
                    </td>
                    <td class="py-3 px-3">' . $status_badge . '</td>
                    <td class="py-3 px-3 text-light-gray" style="font-size: 13px;">' . $created_at . '</td>
                    <td class="py-3 px-4 text-end">
                        <div class="d-inline-flex gap-2">
                            ' . $payment_btn . '
                            <button class="action-btn status-btn" 
                                data-bs-toggle="modal" 
                                data-bs-target="#statusModal"
                                data-id="' . $pt->id . '"
                                data-name="' . $partner_name_esc . '"
                                data-status="' . $pt->status . '"
                                data-active="' . $pt->account_active . '"
                                data-remarks="' . $remarks_esc . '"
                                title="Quick status change" 
                                style="border-color: #ff9800; color: #ff9800; background: rgba(255, 152, 0, 0.05);">
                                <i class="fas fa-tasks"></i>
                            </button>
                            <a href="' . $view_url . '" class="action-btn view" title="View full details" style="border-color: #2196f3; color: #2196f3; background: rgba(33, 150, 243, 0.05);">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="' . $delete_url . '" class="action-btn delete" title="Delete Partner" onclick="return confirm(\'Are you sure you want to delete this partner application and all associated records?\')" style="border-color: var(--primary-red); color: var(--primary-red); background: rgba(224, 16, 32, 0.05);">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </div>
                    </td>
                </tr>
            ';
        }

        return $html;
    }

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
            $html .= '<a href="' . site_url('admin/partners?' . $query_params($current_page - 1)) . '" class="pagination-btn" title="Previous"><i class="fas fa-chevron-left"></i></a>';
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
            $html .= '<a href="' . site_url('admin/partners?' . $query_params($i)) . '" class="pagination-btn ' . $active . '">' . $i . '</a>';
        }

        if ($end_page < $total_pages) {
            if ($end_page < $total_pages - 1) {
                $html .= '<span class="pagination-dots">...</span>';
            }
            $html .= '<a href="' . site_url('admin/partners?' . $query_params($total_pages)) . '" class="pagination-btn">' . $total_pages . '</a>';
        }

        if ($current_page < $total_pages) {
            $html .= '<a href="' . site_url('admin/partners?' . $query_params($current_page + 1)) . '" class="pagination-btn" title="Next"><i class="fas fa-chevron-right"></i></a>';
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

    /*
    |--------------------------------------------------------------------------
    | Add Partner Payment
    |--------------------------------------------------------------------------
    */
    public function add_payment($id = 0)
    {
        $id = (int)$id;
        
        // Start Transaction
        $this->db->trans_begin();

        $partner = $this->db->get_where('partners', ['id' => $id])->row();

        if (!$partner) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('error', 'Partner not found.');
            redirect('admin/partners');
        }

        if ($partner->status !== 'approved') {
            $this->db->trans_rollback();
            $this->session->set_flashdata('error', 'Payments can only be added for approved partners.');
            redirect('admin/partners/view/' . $id);
        }

        $amount          = $this->input->post('amount', true);
        $payment_date    = $this->input->post('payment_date', true);
        $payment_mode    = $this->input->post('payment_mode', true);
        $payment_type    = $this->input->post('payment_type', true);
        $transaction_ref = $this->input->post('transaction_ref', true);
        $status          = $this->input->post('status', true);

        // Validation
        $errors = [];
        if (empty($amount) || !is_numeric($amount) || floatval($amount) <= 0) {
            $errors[] = 'Amount must be a numeric value greater than 0.';
        }
        if (empty($payment_date) || !strtotime($payment_date)) {
            $errors[] = 'A valid payment date is required.';
        }
        if (!in_array($payment_mode, ['cash', 'upi', 'bank_transfer', 'cheque', 'other'])) {
            $errors[] = 'Invalid payment mode selected.';
        }
        if (!in_array($payment_type, ['investment', 'refund', 'other'])) {
            $errors[] = 'Invalid payment type selected.';
        }
        if (!in_array($status, ['success', 'pending', 'failed'])) {
            $errors[] = 'Invalid payment status selected.';
        }

        // Transaction Reference Logic
        if ($payment_mode === 'cash') {
            $transaction_ref = null;
        } else {
            // Required for upi, bank_transfer. Optional for cheque/other (but required if non-cash online)
            $transaction_ref = trim($transaction_ref ?? '');
            if (in_array($payment_mode, ['upi', 'bank_transfer']) && empty($transaction_ref)) {
                $errors[] = 'Transaction reference is required for ' . strtoupper($payment_mode) . ' payments.';
            }
            if (empty($transaction_ref)) {
                $transaction_ref = null;
            }
        }

        // Duplicate payment protection
        if ($transaction_ref !== null && in_array($payment_mode, ['upi', 'bank_transfer'])) {
            $duplicate = $this->db->get_where('partner_payments', [
                'transaction_ref' => $transaction_ref,
                'status'          => 'success'
            ])->num_rows() > 0;
            if ($duplicate) {
                $this->db->trans_rollback();
                $this->session->set_flashdata('error', 'Conflict: Payment with this transaction reference already exists.');
                redirect('admin/partners/view/' . $id);
            }
        }

        if (count($errors) > 0) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('error', implode(' ', $errors));
            redirect('admin/partners/view/' . $id);
        }

        $db_data = [
            'partner_id'      => $id,
            'amount'          => floatval($amount),
            'payment_date'    => $payment_date,
            'payment_mode'    => $payment_mode,
            'transaction_ref' => $transaction_ref,
            'payment_type'    => $payment_type,
            'status'          => $status,
            'created_at'      => date('Y-m-d H:i:s')
        ];

        $this->db->insert('partner_payments', $db_data);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('error', 'Failed to add payment record.');
        } else {
            $this->db->trans_commit();
            $this->session->set_flashdata('success', 'Payment record added successfully.');
        }

        redirect('admin/partners/view/' . $id);
    }

    /*
    |--------------------------------------------------------------------------
    | Add Partner Profit
    |--------------------------------------------------------------------------
    */
    public function add_profit($id = 0)
    {
        $id = (int)$id;

        // Start Transaction
        $this->db->trans_begin();

        $partner = $this->db->get_where('partners', ['id' => $id])->row();

        if (!$partner) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('error', 'Partner not found.');
            redirect('admin/partners');
        }

        if ($partner->status !== 'approved') {
            $this->db->trans_rollback();
            $this->session->set_flashdata('error', 'Profit records can only be added for approved partners.');
            redirect('admin/partners/view/' . $id);
        }

        $period_month      = $this->input->post('period_month', true);
        $period_year       = $this->input->post('period_year', true);
        $profit_amount     = $this->input->post('profit_amount', true);
        $commission_amount = $this->input->post('commission_amount', true);
        $payout_status     = $this->input->post('payout_status', true);
        $payout_date       = $this->input->post('payout_date', true);

        // Validation
        $errors = [];
        if (empty($period_month)) {
            $errors[] = 'Period Month is required.';
        }
        if (empty($period_year) || !is_numeric($period_year)) {
            $errors[] = 'A numeric Period Year is required.';
        }
        if ($profit_amount === '' || !is_numeric($profit_amount) || floatval($profit_amount) < 0) {
            $errors[] = 'Profit amount cannot be negative.';
        }
        if ($commission_amount === '' || !is_numeric($commission_amount) || floatval($commission_amount) < 0) {
            $errors[] = 'Commission amount cannot be negative.';
        }
        if (!in_array($payout_status, ['pending', 'paid', 'hold'])) {
            $errors[] = 'Invalid payout status selected.';
        }

        // Payout Date Logic
        if ($payout_status === 'paid') {
            if (empty($payout_date) || !strtotime($payout_date)) {
                $errors[] = 'Payout Date is required when Payout Status is Paid.';
            }
        } else {
            $payout_date = null;
        }

        if (count($errors) > 0) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('error', implode(' ', $errors));
            redirect('admin/partners/view/' . $id);
        }

        $db_data = [
            'partner_id'        => $id,
            'period_month'      => $period_month,
            'period_year'       => intval($period_year),
            'profit_amount'     => floatval($profit_amount),
            'commission_amount' => floatval($commission_amount),
            'payout_status'     => $payout_status,
            'payout_date'       => $payout_date,
            'created_at'        => date('Y-m-d H:i:s')
        ];

        $this->db->insert('partner_profit_history', $db_data);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('error', 'Failed to add profit record.');
        } else {
            $this->db->trans_commit();
            $this->session->set_flashdata('success', 'Profit record added successfully.');
        }

        redirect('admin/partners/view/' . $id);
    }
}
