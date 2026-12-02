<?php defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('General_model');
        $this->load->library(array('session'));
        $this->load->helper(array('url', 'form'));
    }

    private function get_cart_count()
    {
        $count = 0;
        if ($this->session->userdata('retail_logged_in')) {
            $count = $this->General_model->getCount('retail_cart_items', array(
                'user_id' => $this->session->userdata('retail_id')
            ));
        } else {
            $session_cart = $this->session->userdata('cart');
            if (!empty($session_cart) && is_array($session_cart)) {
                foreach ($session_cart as $item) {
                    $count += $item['quantity'];
                }
            }
        }
        return $count;
    }

    public function index()
    {
        $data['banners'] = $this->General_model->getAll('retail_home_banners', array('is_active' => 1));
        
        // Fetch up to 8 active categories for homepage display
        $this->db->where('is_active', 1);
        $this->db->limit(8);
        $data['categories'] = $this->db->get('retail_categories')->result();
        
        // Fetch products and join with category name
        $this->db->select('rp.*, rc.name as category_name');
        $this->db->from('retail_products rp');
        $this->db->join('retail_categories rc', 'rp.category_id = rc.id', 'left');
        $this->db->where('rp.is_active', 1);
        $this->db->order_by('rp.id', 'DESC');
        $this->db->limit(12); // Limit home main products list
        $data['products'] = $this->db->get()->result();

        // Fetch retail added offers
        $data['offers'] = array();
        if ($this->db->table_exists('retail_offers')) {
            $this->db->where('is_active', 1);
            $data['offers'] = $this->db->get('retail_offers')->result();
        }

        // Fetch category-wise products dynamically
        $category_products = array();
        if (!empty($data['categories'])) {
            foreach ($data['categories'] as $cat) {
                $this->db->select('rp.*, rc.name as category_name');
                $this->db->from('retail_products rp');
                $this->db->join('retail_categories rc', 'rp.category_id = rc.id', 'left');
                $this->db->where('rp.category_id', $cat->id);
                $this->db->where('rp.is_active', 1);
                $this->db->limit(4); // Limit to 4 products per category section
                $this->db->order_by('rp.id', 'DESC');
                $prods = $this->db->get()->result();
                if (!empty($prods)) {
                    $category_products[] = array(
                        'category' => $cat,
                        'products' => $prods
                    );
                }
            }
        }
        $data['category_products'] = $category_products;

        $data['cart_count'] = $this->get_cart_count();

        $this->load->view('header', $data);
        $this->load->view('home_view', $data);
        $this->load->view('footer', $data);
    }

    public function categories()
    {
        // Query all active categories with product counts
        $this->db->select('rc.*, COUNT(rp.id) as product_count');
        $this->db->from('retail_categories rc');
        $this->db->join('retail_products rp', 'rc.id = rp.category_id AND rp.is_active = 1', 'left');
        $this->db->where('rc.is_active', 1);
        $this->db->group_by('rc.id');
        $this->db->order_by('rc.name', 'ASC');
        $data['categories'] = $this->db->get()->result();

        $data['cart_count'] = $this->get_cart_count();

        $this->load->view('header', $data);
        $this->load->view('categories_view', $data);
        $this->load->view('footer', $data);
    }

    public function category_products($id)
    {
        // Fetch category
        $category = $this->General_model->getOne('retail_categories', array('id' => $id, 'is_active' => 1));
        if (!$category) {
            show_404();
        }

        $data['category'] = $category;

        // Fetch products belonging to this category
        $this->db->select('rp.*, rc.name as category_name');
        $this->db->from('retail_products rp');
        $this->db->join('retail_categories rc', 'rp.category_id = rc.id', 'left');
        $this->db->where('rp.category_id', $id);
        $this->db->where('rp.is_active', 1);
        $this->db->order_by('rp.id', 'DESC');
        $data['products'] = $this->db->get()->result();

        $data['cart_count'] = $this->get_cart_count();

        $this->load->view('header', $data);
        $this->load->view('category_products_view', $data);
        $this->load->view('footer', $data);
    }

    public function products()
    {
        // Fetch all active categories for filtering
        $this->db->where('is_active', 1);
        $this->db->order_by('name', 'ASC');
        $data['categories'] = $this->db->get('retail_categories')->result();

        // Fetch all active products and join with category name
        $this->db->select('rp.*, rc.name as category_name');
        $this->db->from('retail_products rp');
        $this->db->join('retail_categories rc', 'rp.category_id = rc.id', 'left');
        $this->db->where('rp.is_active', 1);
        $this->db->order_by('rp.id', 'DESC');
        $data['products'] = $this->db->get()->result();

        $data['cart_count'] = $this->get_cart_count();

        $this->load->view('header', $data);
        $this->load->view('products_view', $data);
        $this->load->view('footer', $data);
    }

    public function product_details($id)
    {
        // Fetch single active product and join with category name
        $this->db->select('rp.*, rc.name as category_name');
        $this->db->from('retail_products rp');
        $this->db->join('retail_categories rc', 'rp.category_id = rc.id', 'left');
        $this->db->where('rp.id', $id);
        $this->db->where('rp.is_active', 1);
        $product = $this->db->get()->row();

        if (!$product) {
            show_404();
        }

        $data['product'] = $product;

        // Fetch gallery images if table exists
        $data['gallery_images'] = array();
        if ($this->db->table_exists('retail_product_images')) {
            $data['gallery_images'] = $this->db
                ->where('product_id', $id)
                ->order_by('id', 'ASC')
                ->get('retail_product_images')
                ->result();
        }

        // Fetch related products in the same category
        $this->db->select('rp.*, rc.name as category_name');
        $this->db->from('retail_products rp');
        $this->db->join('retail_categories rc', 'rp.category_id = rc.id', 'left');
        $this->db->where('rp.category_id', $product->category_id);
        $this->db->where('rp.id !=', $id);
        $this->db->where('rp.is_active', 1);
        $this->db->order_by('rp.id', 'DESC');
        $this->db->limit(4);
        $data['related_products'] = $this->db->get()->result();

        $data['is_product_detail'] = true;
        $data['cart_count'] = $this->get_cart_count();

        $this->load->view('header', $data);
        $this->load->view('product_detail_view', $data);
        $this->load->view('footer', $data);
    }
}
