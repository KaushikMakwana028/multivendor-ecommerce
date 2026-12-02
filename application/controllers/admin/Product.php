<?php defined('BASEPATH') or exit('No direct script access allowed');

class Product extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->file(APPPATH . 'controllers/admin/Login.php');
        Login::check_login();
        $this->load->model('General_model');
        $this->load->library(['session', 'form_validation', 'upload']);
        $this->load->helper(['url', 'form']);
    }

    public function index()
    {
        $user_id = $this->session->userdata('admin_id');
        $data['categories'] = $this->db->get('categories')->result_array();
        $data['page_title'] = 'Products';

        $this->load->view('admin/includes/header', $data);
        $this->load->view('admin/product_view', $data);
        $this->load->view('admin/includes/footer', $data);
    }

    public function ajax_list()
    {
        $user_id = $this->session->userdata('admin_id');

        $page = (int)($this->input->get('page') ?? 1);
        $search = $this->input->get('search') ?? '';
        $category_id = $this->input->get('category_id') ?? '';
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $this->db->select('p.*, c.name as category_name');
        $this->db->from('products p');
        $this->db->join('categories c', 'c.id = p.category_id', 'left');

        if ($search) {
            $this->db->group_start();
            $this->db->like('p.name', $search);
            $this->db->or_like('p.sku', $search);
            $this->db->group_end();
        }

        if ($category_id) {
            $this->db->where('p.category_id', $category_id);
        }

        $total = $this->db->count_all_results('', false);

        $this->db->order_by('p.id', 'DESC');
        $this->db->limit($limit, $offset);
        $products = $this->db->get()->result_array();

        $total_pages = ceil($total / $limit);

        echo json_encode([
            'success' => true,
            'products' => $products,
            'pagination' => [
                'current_page' => $page,
                'total_pages' => $total_pages,
                'total_records' => $total
            ]
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Add Product Form
    |--------------------------------------------------------------------------
    */
    public function add()
    {
        $user_id = $this->session->userdata('admin_id');

        $data['categories'] = $this->General_model->getAll(
            'categories',
            array(
                'is_active' => 1
            )
        );
        // echo "h";
        // die;
        $data['page_title'] = 'Add Product';

        $this->load->view('admin/includes/header', $data);
        $this->load->view('admin/product_add', $data);
        $this->load->view('admin/includes/footer', $data);
    }

    /*
    |--------------------------------------------------------------------------
    | Store Product
    |--------------------------------------------------------------------------
    */
    public function store()
    {
        $is_ajax = $this->input->is_ajax_request() || (bool) $this->input->post('is_ajax');

        $this->form_validation->set_rules('category_id', 'Category', 'required');
        $this->form_validation->set_rules('name', 'Product Name', 'required|min_length[2]|max_length[200]');
        $this->form_validation->set_rules('mrp', 'MRP', 'required|numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules('price', 'Price', 'required|numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules('stock', 'Stock', 'required|integer|greater_than_equal_to[0]');
        $this->form_validation->set_rules(
            'gst_percent',
            'GST',
            'required|integer|greater_than_equal_to[0]|less_than_equal_to[40]'
        );
        $this->form_validation->set_rules('hsn_code', 'HSN Code', 'trim|max_length[50]');
        $this->form_validation->set_rules('sku', 'SKU', 'trim|max_length[100]');
        $this->form_validation->set_rules('color', 'Color', 'trim|max_length[50]');
        $this->form_validation->set_rules('weight', 'Weight', 'required|numeric|greater_than[0]');
        $this->form_validation->set_rules('height', 'Height', 'required|numeric|greater_than[0]');
        $this->form_validation->set_rules('width', 'Width', 'required|numeric|greater_than[0]');

        if ($this->form_validation->run() == FALSE) {
            $raw_errors = validation_errors('<li>', '</li>');
            $formatted_error = '<div style="text-align:left;font-size:13.5px;"><div style="margin-bottom:8px;font-weight:600;color:#ff6b6b;"><i class="fas fa-exclamation-circle me-1"></i> Please fix the following:</div><ul style="margin:0;padding-left:18px;line-height:1.6;">' . $raw_errors . '</ul></div>';

            if ($is_ajax) {
                echo json_encode([
                    'success'   => false,
                    'message'   => $formatted_error,
                    'csrf_hash' => $this->security->get_csrf_hash()
                ]);
                return;
            }

            $user_id = $this->session->userdata('admin_id');

            $data['categories'] = $this->General_model->getAll(
                'categories',
                array('is_active' => 1)
            );

            $data['error'] = validation_errors();

            $this->load->view('admin/includes/header', $data);
            $this->load->view('admin/product_add', $data);
            $this->load->view('admin/includes/footer', $data);
            return;
        }

        $user_id = $this->session->userdata('admin_id');

        $uploaded_images = $this->_upload_multiple_images('image');

        if (empty($uploaded_images)) {
            $err_msg = 'Please upload at least one valid product image (JPG, PNG, GIF, WEBP up to 2MB).';
            if ($is_ajax) {
                echo json_encode([
                    'success'   => false,
                    'message'   => $err_msg,
                    'csrf_hash' => $this->security->get_csrf_hash()
                ]);
                return;
            }
            $this->session->set_flashdata('error', $err_msg);
            redirect('admin/product/add');
            return;
        }

        $primary_image = $uploaded_images[0];

        $insert = array(
            'user_id'     => $user_id,
            'category_id' => $this->input->post('category_id'),
            'name'        => $this->input->post('name', TRUE),
            'image'       => $primary_image,
            'description' => $this->input->post('description', TRUE),
            'mrp'         => $this->input->post('mrp'),
            'price'       => $this->input->post('price'),
            'gst_percent' => $this->input->post('gst_percent'),
            'hsn_code'    => $this->input->post('hsn_code', TRUE),
            'sku'         => $this->input->post('sku', TRUE),
            'color'       => $this->input->post('color', TRUE),
            'stock'       => $this->input->post('stock'),
            'weight'      => (float) $this->input->post('weight') / 1000,
            'height'      => $this->input->post('height'),
            'width'       => $this->input->post('width'),
            'is_active'   => $this->input->post('is_active') ? 1 : 0,
            'created_at'  => date('Y-m-d H:i:s'),
            'updated_at'  => date('Y-m-d H:i:s')
        );

        $this->General_model->insert('products', $insert);
        $product_id = $this->db->insert_id();

        if (count($uploaded_images) > 1) {
            for ($i = 1; $i < count($uploaded_images); $i++) {
                $this->General_model->insert('product_images', array(
                    'product_id' => $product_id,
                    'image'      => $uploaded_images[$i],
                    'created_at' => date('Y-m-d H:i:s')
                ));
            }
        }

        // 🔥 NEW: notify customers on WhatsApp only if 'yes' is selected
        if (strtolower(trim((string)$this->input->post('is_sent_whatsapp'))) === 'yes') {
            $this->_notify_customers_whatsapp($insert['name'], $insert['price'], base_url('uploads/products/' . $primary_image));
        }

        $this->session->set_flashdata('success', 'Product Added Successfully.');

        if ($is_ajax) {
            echo json_encode([
                'success'   => true,
                'message'   => 'Product Added Successfully.',
                'redirect'  => site_url('admin/product'),
                'csrf_hash' => $this->security->get_csrf_hash()
            ]);
            return;
        }

        redirect('admin/product');
    }

    public function edit($id = 0)
    {
        $user_id = $this->session->userdata('admin_id');

        $product = $this->General_model->getOne(
            'products',
            array('id' => $id)
        );

        if (!$product) {
            show_404();
        }

        $data['product'] = $product;

        $data['page_title'] = 'Edit Product';

        // active categories + the product's current category (even if inactive)
        $data['categories'] = $this->db
            ->group_start()
            ->where('is_active', 1)
            ->or_where('id', $product->category_id)
            ->group_end()
            ->order_by('id', 'DESC')
            ->get('categories')
            ->result();

        // gallery images (excluding primary, which lives on products.image)
        $data['product_images'] = $this->General_model->getAll(
            'product_images',
            array('product_id' => $id)
        );

        $this->load->view('admin/includes/header', $data);
        $this->load->view('admin/product_edit', $data);
        $this->load->view('admin/includes/footer', $data);
    }
    private function _notify_customers_whatsapp($product_name, $price, $image_url)
    {
        $this->load->library('whatsapp_lib');

        // Normal flow: Fetch all active registered customers
        $this->db->select('id, name, mobile');
        $this->db->from('users');
        $this->db->where('role', 0);
        $this->db->where('is_active', 1);
        $this->db->where('mobile IS NOT NULL');
        $this->db->where('mobile !=', '');
        $customers = $this->db->get()->result();

        foreach ($customers as $customer) {
            $phone = $this->_format_wa_number($customer->mobile);

            if (!$phone) {
                log_message('error', 'WA skipped - invalid number for user_id: ' . $customer->id);
                continue;
            }

            $result = $this->whatsapp_lib->send_new_product_template(
                $phone,
                $customer->name,
                $product_name,
                $price,
                $image_url
            );

            // Log response while running
            log_message('debug', 'WA Response for ' . $phone . ': ' . json_encode($result));

            if ($result['status_code'] != 200) {
                log_message('error', 'WA send failed for ' . $phone . ' (user_id: ' . $customer->id . '): ' . json_encode($result['response']));
            }

            usleep(200000);
        }
    }

    /**
     * Normalize a stored mobile number into WhatsApp's expected format
     */
    private function _format_wa_number($mobile)
    {
        $digits = preg_replace('/\D/', '', $mobile);
        $digits = ltrim($digits, '0');

        if (strlen($digits) === 12 && substr($digits, 0, 2) === '91') {
            return $digits;
        }

        if (strlen($digits) === 10) {
            return '91' . $digits;
        }

        return false;
    }

    public function update($id = 0)
    {
        $is_ajax = $this->input->is_ajax_request() || (bool) $this->input->post('is_ajax');
        $user_id = $this->session->userdata('admin_id');
        $product = $this->General_model->getOne(
            'products',
            array('id' => $id)
        );

        if (!$product) {
            if ($is_ajax) {
                echo json_encode([
                    'success'   => false,
                    'message'   => 'Product not found.',
                    'csrf_hash' => $this->security->get_csrf_hash()
                ]);
                return;
            }
            show_404();
        }

        $this->form_validation->set_rules('category_id', 'Category', 'required');
        $this->form_validation->set_rules('name', 'Product Name', 'required|min_length[2]|max_length[200]');
        $this->form_validation->set_rules('mrp', 'MRP', 'required|numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules('price', 'Price', 'required|numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules(
            'gst_percent',
            'GST',
            'required|integer|greater_than_equal_to[0]|less_than_equal_to[40]'
        );
        $this->form_validation->set_rules('hsn_code', 'HSN Code', 'trim|max_length[50]');
        $this->form_validation->set_rules('sku', 'SKU', 'trim|max_length[100]');
        $this->form_validation->set_rules('color', 'Color', 'trim|max_length[50]');
        $this->form_validation->set_rules('stock', 'Stock', 'required|integer|greater_than_equal_to[0]');
        $this->form_validation->set_rules('weight', 'Weight', 'required|numeric|greater_than[0]');
        $this->form_validation->set_rules('height', 'Height', 'required|numeric|greater_than[0]');
        $this->form_validation->set_rules('width', 'Width', 'required|numeric|greater_than[0]');

        if ($this->form_validation->run() == FALSE) {
            $raw_errors = validation_errors('<li>', '</li>');
            $formatted_error = '<div style="text-align:left;font-size:13.5px;"><div style="margin-bottom:8px;font-weight:600;color:#ff6b6b;"><i class="fas fa-exclamation-circle me-1"></i> Please fix the following:</div><ul style="margin:0;padding-left:18px;line-height:1.6;">' . $raw_errors . '</ul></div>';

            if ($is_ajax) {
                echo json_encode([
                    'success'   => false,
                    'message'   => $formatted_error,
                    'csrf_hash' => $this->security->get_csrf_hash()
                ]);
                return;
            }

            $data['product'] = $product;
            $data['page_title'] = 'Edit Product';
            $data['categories'] = $this->db
                ->group_start()
                ->where('is_active', 1)
                ->or_where('id', $product->category_id)
                ->group_end()
                ->order_by('id', 'DESC')
                ->get('categories')
                ->result();
            $data['product_images'] = $this->General_model->getAll(
                'product_images',
                array('product_id' => $id)
            );
            $data['error'] = validation_errors();

            $this->load->view('admin/includes/header', $data);
            $this->load->view('admin/product_edit', $data);
            $this->load->view('admin/includes/footer');
            return;
        }

        $image = $product->image;

        // 1. Remove primary image if requested (demote it to gallery instead of deleting from disk)
        if ($this->input->post('remove_primary') && !empty($product->image)) {
            $exists = $this->General_model->exists('product_images', [
                'product_id' => $id,
                'image'      => $product->image
            ]);
            if (!$exists) {
                $this->General_model->insert('product_images', array(
                    'product_id' => $id,
                    'image'      => $product->image,
                    'created_at' => date('Y-m-d H:i:s')
                ));
            }
            $image = '';
        }

        // 2. Delete selected gallery images
        $delete_ids = $this->input->post('delete_images');
        if (!is_array($delete_ids)) {
            $delete_ids = [];
        }

        // 2.5 Check if user set a gallery image as primary
        $set_primary_id = $this->input->post('set_primary_image_id');
        if (!empty($set_primary_id)) {
            $gallery_img = $this->General_model->getOne(
                'product_images',
                array('id' => $set_primary_id, 'product_id' => $id)
            );

            if ($gallery_img) {
                $old_primary = $image;
                $new_primary = $gallery_img->image;

                $image = $new_primary;

                if (!empty($old_primary)) {
                    $this->General_model->update(
                        'product_images',
                        array('id' => $set_primary_id, 'product_id' => $id),
                        array('image' => $old_primary)
                    );
                    $delete_ids = array_diff($delete_ids, array($set_primary_id));
                } else {
                    $this->General_model->delete(
                        'product_images',
                        array('id' => $set_primary_id, 'product_id' => $id)
                    );
                }
            }
        }

        if (!empty($delete_ids) && is_array($delete_ids)) {
            foreach ($delete_ids as $img_id) {
                $img_row = $this->General_model->getOne(
                    'product_images',
                    array('id' => $img_id, 'product_id' => $id)
                );

                if ($img_row) {
                    @unlink('./uploads/products/' . $img_row->image);
                    $this->General_model->delete(
                        'product_images',
                        array('id' => $img_id, 'product_id' => $id)
                    );
                }
            }
        }

        // 3. Upload any new images
        $uploaded_images = $this->_upload_multiple_images('image');

        if (!empty($uploaded_images)) {
            if (empty($image)) {
                $image = $uploaded_images[0];
                array_shift($uploaded_images);
            }

            foreach ($uploaded_images as $new_img) {
                $this->General_model->insert('product_images', array(
                    'product_id' => $id,
                    'image'      => $new_img,
                    'created_at' => date('Y-m-d H:i:s')
                ));
            }
        }

        // 4. Fallback if primary image was cleared but gallery images exist
        if (empty($image)) {
            $fallback_gallery = $this->General_model->getOne(
                'product_images',
                array('product_id' => $id)
            );
            if ($fallback_gallery) {
                $image = $fallback_gallery->image;
                $this->General_model->delete('product_images', array('id' => $fallback_gallery->id));
            }
        }

        // Check if product ends up with no image at all
        if (empty($image)) {
            $err_msg = 'A product must have at least one image. Please upload a new image.';
            if ($is_ajax) {
                echo json_encode([
                    'success'   => false,
                    'message'   => $err_msg,
                    'csrf_hash' => $this->security->get_csrf_hash()
                ]);
                return;
            }
            $this->session->set_flashdata('error', $err_msg);
            redirect('admin/product/edit/' . $id);
            return;
        }

        $update = array(
            'category_id' => $this->input->post('category_id'),
            'name'        => $this->input->post('name', TRUE),
            'image'       => $image,
            'description' => $this->input->post('description', TRUE),
            'mrp'         => $this->input->post('mrp'),
            'price'       => $this->input->post('price'),
            'gst_percent' => $this->input->post('gst_percent'),
            'hsn_code'    => $this->input->post('hsn_code', TRUE),
            'sku'         => $this->input->post('sku', TRUE),
            'color'       => $this->input->post('color', TRUE),
            'stock'       => $this->input->post('stock'),
            'weight'      => (float) $this->input->post('weight') / 1000,
            'height'      => $this->input->post('height'),
            'width'       => $this->input->post('width'),
            'is_active'   => $this->input->post('is_active') ? 1 : 0,
            'updated_at'  => date('Y-m-d H:i:s')
        );

        $this->General_model->update(
            'products',
            array('id' => $id),
            $update
        );

        $this->session->set_flashdata('success', 'Product Updated Successfully.');

        if ($is_ajax) {
            echo json_encode([
                'success'   => true,
                'message'   => 'Product Updated Successfully.',
                'redirect'  => site_url('admin/product'),
                'csrf_hash' => $this->security->get_csrf_hash()
            ]);
            return;
        }

        redirect('admin/product');
    }

    /**
     * Helper: uploads multiple files from a given $_FILES[] field name
     * and returns an array of saved filenames.
     */
    private function _upload_multiple_images($field_name)
    {
        $uploaded_images = array();

        if (empty($_FILES[$field_name]['name'][0])) {
            return $uploaded_images;
        }

        @mkdir('./uploads/products/', 0777, TRUE);

        $files = $_FILES[$field_name];
        $file_count = count($files['name']);

        for ($i = 0; $i < $file_count; $i++) {

            if (empty($files['name'][$i])) {
                continue;
            }

            $_FILES['single_image']['name']     = $files['name'][$i];
            $_FILES['single_image']['type']     = $files['type'][$i];
            $_FILES['single_image']['tmp_name'] = $files['tmp_name'][$i];
            $_FILES['single_image']['error']    = $files['error'][$i];
            $_FILES['single_image']['size']     = $files['size'][$i];

            $config['upload_path']   = './uploads/products/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
            $config['max_size']      = 2048;
            $config['file_name']     = 'prod_' . time() . '_' . $i . '_' . rand(1000, 9999);

            $this->upload->initialize($config, TRUE);

            if ($this->upload->do_upload('single_image')) {
                $uploaded_images[] = $this->upload->data('file_name');
            }
        }

        return $uploaded_images;
    }
    /*
    |--------------------------------------------------------------------------
    | Edit Product
    |--------------------------------------------------------------------------
    */
    // public function edit($id = 0)
    // {
    //     $user_id = $this->session->userdata('admin_id');

    //     $product = $this->General_model->getOne(
    //         'products',
    //         array(
    //             'id' => $id,
    //             'user_id' => $user_id
    //         )
    //     );

    //     if (!$product) {
    //         show_404();
    //     }

    //     $data['product'] = $product;

    //     $data['categories'] = $this->General_model->getAll(
    //         'categories',
    //         array(
    //             'is_active' => 1
    //         )
    //     );

    //     $data['page_title'] = 'Edit Product';

    //     $this->load->view('admin/includes/header', $data);
    //     $this->load->view('admin/product_edit', $data);
    //     $this->load->view('admin/includes/footer', $data);
    // }

    /*
    |--------------------------------------------------------------------------
    | Update Product
    |--------------------------------------------------------------------------
    */
    // public function update($id = 0)
    // {
    //     $user_id = $this->session->userdata('admin_id');

    //     $product = $this->General_model->getOne(
    //         'products',
    //         array(
    //             'id' => $id,
    //             'user_id' => $user_id
    //         )
    //     );

    //     if (!$product) {
    //         show_404();
    //     }

    //     $image = $product->image;

    //     if (!empty($_FILES['image']['name'])) {
    //         @mkdir('./uploads/products/', 0777, TRUE);

    //         $config['upload_path']   = './uploads/products/';
    //         $config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
    //         $config['max_size']      = 2048;
    //         $config['file_name']     = 'prod_' . time();

    //         $this->upload->initialize($config);

    //         if ($this->upload->do_upload('image')) {
    //             if (!empty($product->image)) {
    //                 @unlink(
    //                     './uploads/products/' .
    //                         $product->image
    //                 );
    //             }

    //             $image = $this->upload->data('file_name');
    //         }
    //     }

    //     $update = array(

    //         'category_id' => $this->input->post('category_id'),

    //         'name'        => $this->input->post('name', TRUE),

    //         'image'       => $image,

    //         'description' => $this->input->post('description', TRUE),

    //         'mrp'         => $this->input->post('mrp'),

    //         'price'       => $this->input->post('price'),

    //         'stock'       => $this->input->post('stock'),

    //         'is_active'   => $this->input->post('is_active') ? 1 : 0,

    //         'updated_at'  => date('Y-m-d H:i:s')
    //     );

    //     $this->General_model->update(
    //         'products',
    //         array(
    //             'id' => $id,
    //             'user_id' => $user_id
    //         ),
    //         $update
    //     );

    //     $this->session->set_flashdata(
    //         'success',
    //         'Product Updated Successfully.'
    //     );

    //     redirect('product');
    // }

    /*
    |--------------------------------------------------------------------------
    | Delete Product
    |--------------------------------------------------------------------------
    */
    public function delete($id = 0)
    {
        $user_id = $this->session->userdata('admin_id');

        $product = $this->General_model->getOne(
            'products',
            array(
                'id' => $id
            )
        );

        if (!$product) {
            show_404();
        }

        if (!empty($product->image)) {
            @unlink(
                './uploads/products/' .
                    $product->image
            );
        }

        $this->General_model->delete(
            'products',
            array(
                'id' => $id
            )
        );

        $this->session->set_flashdata(
            'success',
            'Product Deleted Successfully.'
        );

        redirect('admin/product');
    }
}
