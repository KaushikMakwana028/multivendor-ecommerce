<?php defined('BASEPATH') or exit('No direct script access allowed');

class Manufacturers extends CI_Controller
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
    | Manufacturers List View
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

        $this->db->from('manufacturers');

        if ($search !== '') {
            $this->db->group_start()
                ->like('company_name', $search)
                ->or_like('owner_name', $search)
                ->or_like('email', $search)
                ->or_like('mobile_number', $search)
                ->or_like('brand_name', $search)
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
        $data['manufacturers']  = $this->db->get()->result();
        
        $data['pagination']    = $this->generate_pagination($page, $total_pages, $search, $status, $sort);
        $data['total_records'] = $total_records;
        $data['page_title']    = 'Manufacturers';

        $this->load->view('admin/includes/header', $data);
        $this->load->view('admin/manufacturer_list', $data);
        $this->load->view('admin/includes/footer', $data);
    }

    /*
    |--------------------------------------------------------------------------
    | View Manufacturer Details
    |--------------------------------------------------------------------------
    */
    public function view($id = 0)
    {
        $id = (int)$id;
        $manufacturer = $this->db->get_where('manufacturers', ['id' => $id])->row();

        if (!$manufacturer) {
            $this->session->set_flashdata('error', 'Manufacturer not found.');
            redirect('admin/manufacturers');
        }

        // Fetch related docs and photos
        $documents = $this->db->get_where('manufacturer_documents', ['manufacturer_id' => $id])->result();
        $photos = $this->db->get_where('manufacturer_photos', ['manufacturer_id' => $id])->result();

        $data['manufacturer'] = $manufacturer;
        $data['documents']    = $documents;
        $data['photos']       = $photos;
        $data['page_title']   = 'Manufacturer Details';

        $this->load->view('admin/includes/header', $data);
        $this->load->view('admin/manufacturer_detail', $data);
        $this->load->view('admin/includes/footer', $data);
    }

    /*
    |--------------------------------------------------------------------------
    | Update Status & Remarks
    |--------------------------------------------------------------------------
    */
    public function update_status($id = 0)
    {
        $id = (int)$id;
        $manufacturer = $this->db->get_where('manufacturers', ['id' => $id])->row();

        if (!$manufacturer) {
            $this->session->set_flashdata('error', 'Manufacturer not found.');
            redirect('admin/manufacturers');
        }

        $status  = $this->input->post('status', true);
        $remarks = $this->input->post('admin_remarks', true);

        if (!in_array($status, ['pending', 'approved', 'rejected'])) {
            $this->session->set_flashdata('error', 'Invalid status value.');
            redirect('admin/manufacturers/view/' . $id);
        }

        $this->db->where('id', $id)->update('manufacturers', [
            'status'        => $status,
            'admin_remarks' => $remarks,
            'updated_at'    => date('Y-m-d H:i:s')
        ]);

        $this->session->set_flashdata('success', 'Manufacturer application status updated successfully.');
        redirect('admin/manufacturers');
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Manufacturer
    |--------------------------------------------------------------------------
    */
    public function delete($id = 0)
    {
        $id = (int)$id;
        $manufacturer = $this->db->get_where('manufacturers', ['id' => $id])->row();

        if (!$manufacturer) {
            $this->session->set_flashdata('error', 'Manufacturer not found.');
            redirect('admin/manufacturers');
        }

        $upload_dir = './uploads/manufacturers/';

        // 1. Delete product_catalogue_pdf if exists
        if (!empty($manufacturer->product_catalogue_pdf)) {
            $cat_path = $upload_dir . $manufacturer->product_catalogue_pdf;
            if (file_exists($cat_path)) {
                @unlink($cat_path);
            }
        }

        // 2. Delete manufacturer_documents
        $documents = $this->db->get_where('manufacturer_documents', ['manufacturer_id' => $id])->result();
        foreach ($documents as $doc) {
            if (!empty($doc->document_url) && !filter_var($doc->document_url, FILTER_VALIDATE_URL)) {
                $doc_path = $upload_dir . $doc->document_url;
                if (file_exists($doc_path)) {
                    @unlink($doc_path);
                }
            }
        }
        $this->db->where('manufacturer_id', $id)->delete('manufacturer_documents');

        // 3. Delete manufacturer_photos
        $photos = $this->db->get_where('manufacturer_photos', ['manufacturer_id' => $id])->result();
        foreach ($photos as $ph) {
            if (!empty($ph->photo_url) && !filter_var($ph->photo_url, FILTER_VALIDATE_URL)) {
                $photo_path = $upload_dir . $ph->photo_url;
                if (file_exists($photo_path)) {
                    @unlink($photo_path);
                }
            }
        }
        $this->db->where('manufacturer_id', $id)->delete('manufacturer_photos');

        // 4. Delete manufacturer
        $this->db->where('id', $id)->delete('manufacturers');

        $this->session->set_flashdata('success', 'Manufacturer application deleted successfully.');
        redirect('admin/manufacturers');
    }

    /*
    |--------------------------------------------------------------------------
    | AJAX: Get Manufacturers list with filters and pagination
    |--------------------------------------------------------------------------
    */
    public function get_manufacturers()
    {
        $search = trim($this->input->post('search', true) ?? '');
        $status = $this->input->post('status', true);
        $sort   = trim($this->input->post('sort', true) ?? 'newest');
        $page   = (int)($this->input->post('page', true) ?: 1);
        $limit  = 10;
        $offset = ($page - 1) * $limit;

        $this->db->from('manufacturers');

        if ($search !== '') {
            $this->db->group_start()
                ->like('company_name', $search)
                ->or_like('owner_name', $search)
                ->or_like('email', $search)
                ->or_like('mobile_number', $search)
                ->or_like('brand_name', $search)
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
        $manufacturers = $this->db->get()->result();

        $html       = $this->generate_manufacturers_html($manufacturers, $offset);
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

    private function generate_manufacturers_html($manufacturers, $offset = 0)
    {
        if (empty($manufacturers)) {
            return '
                <tr>
                    <td colspan="8" style="text-align:center; padding:70px 20px; color:#666;">
                        <i class="fas fa-building" style="font-size:48px; margin-bottom:16px; display:block; opacity:0.3; color: var(--primary-red);"></i>
                        <p class="fw-bold text-white mb-1" style="font-size:15px;">No manufacturer applications found</p>
                        <p style="font-size:13px; color:#999; margin:0;">Try adjusting your search query or filters.</p>
                    </td>
                </tr>
            ';
        }

        $html = '';
        foreach ($manufacturers as $i => $mfg) {
            $mobile_badge = $mfg->otp_verified 
                ? '<span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2 py-0.5" style="font-size: 10px; font-weight: 500;">Verified</span>'
                : '<span class="badge rounded-pill bg-warning-subtle text-warning border border-warning-subtle px-2 py-0.5" style="font-size: 10px; font-weight: 500;">Unverified</span>';

            if ($mfg->status === 'approved') {
                $status_badge = '<span class="badge rounded-pill bg-success text-white px-2.5 py-1" style="font-size:11px; font-weight: 600; letter-spacing: 0.3px;"><i class="fas fa-check-circle me-1"></i>Approved</span>';
            } elseif ($mfg->status === 'rejected') {
                $status_badge = '<span class="badge rounded-pill bg-danger text-white px-2.5 py-1" style="font-size:11px; font-weight: 600; letter-spacing: 0.3px;"><i class="fas fa-times-circle me-1"></i>Rejected</span>';
            } else {
                $status_badge = '<span class="badge rounded-pill bg-warning text-dark px-2.5 py-1" style="font-size:11px; font-weight: 600; letter-spacing: 0.3px;"><i class="fas fa-clock me-1"></i>Pending</span>';
            }

            $created_at = date('Y-m-d H:i', strtotime($mfg->created_at));
            $view_url = site_url('admin/manufacturers/view/' . $mfg->id);
            $delete_url = site_url('admin/manufacturers/delete/' . $mfg->id);
            
            $company_name_esc  = htmlspecialchars($mfg->company_name, ENT_QUOTES, 'UTF-8');
            $owner_name_esc    = htmlspecialchars($mfg->owner_name, ENT_QUOTES, 'UTF-8');
            $email_esc         = htmlspecialchars($mfg->email, ENT_QUOTES, 'UTF-8');
            $mobile_esc        = htmlspecialchars($mfg->mobile_number, ENT_QUOTES, 'UTF-8');
            $brand_esc         = htmlspecialchars($mfg->brand_name ?? '', ENT_QUOTES, 'UTF-8');
            $type_esc          = htmlspecialchars($mfg->company_type ?? '', ENT_QUOTES, 'UTF-8');
            $city_esc          = htmlspecialchars($mfg->city ?? '', ENT_QUOTES, 'UTF-8');
            $state_esc         = htmlspecialchars($mfg->state ?? '', ENT_QUOTES, 'UTF-8');
            $remarks_esc       = htmlspecialchars($mfg->admin_remarks ?? '', ENT_QUOTES, 'UTF-8');

            $html .= '
                <tr class="border-bottom transition-all" style="border-color: rgba(255, 255, 255, 0.05) !important;">
                    <td class="py-3 px-4 text-muted-custom fw-medium">' . ($offset + $i + 1) . '</td>
                    <td class="py-3 px-3">
                        <div class="fw-bold text-white">' . $company_name_esc . '</div>
                        <div class="text-muted-custom small">' . $email_esc . '</div>
                    </td>
                    <td class="py-3 px-3">
                        <div class="text-white fw-medium">' . $mobile_esc . '</div>
                        <div class="mt-1">' . $mobile_badge . '</div>
                    </td>
                    <td class="py-3 px-3">
                        <div class="text-white fw-bold">' . $owner_name_esc . '</div>
                        <div class="text-muted-custom small">' . $brand_esc . ' (' . $type_esc . ')</div>
                    </td>
                    <td class="py-3 px-3">
                        <div class="text-white">' . $city_esc . '</div>
                        <div class="text-muted-custom small">' . $state_esc . '</div>
                    </td>
                    <td class="py-3 px-3">' . $status_badge . '</td>
                    <td class="py-3 px-3 text-light-gray" style="font-size: 13px;">' . $created_at . '</td>
                    <td class="py-3 px-4 text-end">
                        <div class="d-inline-flex gap-2">
                            <button class="action-btn status-btn" 
                                data-bs-toggle="modal" 
                                data-bs-target="#statusModal"
                                data-id="' . $mfg->id . '"
                                data-name="' . $company_name_esc . '"
                                data-status="' . $mfg->status . '"
                                data-remarks="' . $remarks_esc . '"
                                title="Quick status change" 
                                style="border-color: #ff9800; color: #ff9800; background: rgba(255, 152, 0, 0.05);">
                                <i class="fas fa-tasks"></i>
                            </button>
                            <a href="' . $view_url . '" class="action-btn view" title="View full details" style="border-color: #2196f3; color: #2196f3; background: rgba(33, 150, 243, 0.05);">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="' . $delete_url . '" class="action-btn delete" title="Delete Manufacturer" onclick="return confirm(\'Are you sure you want to delete this manufacturer application?\')" style="border-color: var(--primary-red); color: var(--primary-red); background: rgba(224, 16, 32, 0.05);">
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
            $html .= '<a href="' . site_url('admin/manufacturers?' . $query_params($current_page - 1)) . '" class="pagination-btn" title="Previous"><i class="fas fa-chevron-left"></i></a>';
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
            $html .= '<a href="' . site_url('admin/manufacturers?' . $query_params($i)) . '" class="pagination-btn ' . $active . '">' . $i . '</a>';
        }

        if ($end_page < $total_pages) {
            if ($end_page < $total_pages - 1) {
                $html .= '<span class="pagination-dots">...</span>';
            }
            $html .= '<a href="' . site_url('admin/manufacturers?' . $query_params($total_pages)) . '" class="pagination-btn">' . $total_pages . '</a>';
        }

        if ($current_page < $total_pages) {
            $html .= '<a href="' . site_url('admin/manufacturers?' . $query_params($current_page + 1)) . '" class="pagination-btn" title="Next"><i class="fas fa-chevron-right"></i></a>';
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
