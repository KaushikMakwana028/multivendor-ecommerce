<?php defined('BASEPATH') or exit('No direct script access allowed');

class Cart extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library(array('session'));
        $this->load->helper(array('url', 'form'));
        $this->load->database();
    }

    private function get_logged_in_user_id()
    {
        return $this->session->userdata('retail_logged_in') ? (int) $this->session->userdata('retail_id') : 0;
    }

    private function get_cart_items_and_totals()
    {
        $user_id = $this->get_logged_in_user_id();
        $items = array();
        
        if ($user_id > 0) {
            // Logged-in mode: fetch from database
            $cart_rows = $this->db->get_where('retail_cart_items', array('user_id' => $user_id))->result();
            foreach ($cart_rows as $row) {
                $product = $this->db->get_where('retail_products', array('id' => $row->product_id, 'is_active' => 1))->row();
                if ($product) {
                    $items[] = (object) array(
                        'product_id'     => $product->id,
                        'name'           => $product->name,
                        'image'          => $product->image,
                        'price'          => $product->price,
                        'mrp'            => $product->mrp,
                        'gst_percent'    => $product->gst_percent,
                        'weight'         => isset($product->weight) ? $product->weight : 0.50,
                        'quantity'       => $row->quantity,
                        'stock_quantity' => $product->stock
                    );
                } else {
                    // Clean up invalid/deleted products
                    $this->db->where('id', $row->id)->delete('retail_cart_items');
                }
            }
        } else {
            // Guest mode: fetch from session
            $session_cart = $this->session->userdata('cart');
            if (empty($session_cart) || !is_array($session_cart)) {
                $session_cart = array();
            }

            foreach ($session_cart as $index => $item) {
                $pid = (int) $item['product_id'];
                $qty = (int) $item['quantity'];

                $product = $this->db->get_where('retail_products', array('id' => $pid, 'is_active' => 1))->row();
                if ($product) {
                    $items[] = (object) array(
                        'product_id'     => $product->id,
                        'name'           => $product->name,
                        'image'          => $product->image,
                        'price'          => $product->price,
                        'mrp'            => $product->mrp,
                        'gst_percent'    => $product->gst_percent,
                        'weight'         => isset($product->weight) ? $product->weight : 0.50,
                        'quantity'       => $qty,
                        'stock_quantity' => $product->stock
                    );
                } else {
                    // Clean up invalid/deleted products from session
                    unset($session_cart[$index]);
                    $this->session->set_userdata('cart', array_values($session_cart));
                }
            }
        }

        // Calculations
        $total_items_count = 0;
        $total_weight      = 0.00;
        $total_mrp         = 0.00;
        $subtotal          = 0.00;
        $total_gst         = 0.00;

        foreach ($items as $item) {
            $item->line_subtotal  = $item->price * $item->quantity;
            $item->line_gst       = $item->price * $item->quantity * $item->gst_percent / 100;
            $item->line_mrp_total = $item->mrp * $item->quantity;
            $item->line_weight    = $item->weight * $item->quantity;

            $total_items_count += $item->quantity;
            $total_weight      += $item->line_weight;
            $total_mrp         += $item->line_mrp_total;
            $subtotal          += $item->line_subtotal;
            $total_gst         += $item->line_gst;
        }

        $discount = ($total_mrp > $subtotal) ? ($total_mrp - $subtotal) : 0.00;
        
        // Delivery Charge: Fetch dynamic rate from Shiprocket using selected/default address
        $delivery_charge = 0.00;
        $has_address = false;
        $delivery_charge_calculated = false;
        $selected_addr = null;

        if ($user_id > 0 && !empty($items)) {
            $session_addr_id = (int) $this->session->userdata('cart_address_id');
            if ($session_addr_id > 0) {
                $selected_addr = $this->db->get_where('retail_user_addresses', array('id' => $session_addr_id, 'user_id' => $user_id))->row();
            }
            if (!$selected_addr) {
                $selected_addr = $this->db->where(array('user_id' => $user_id, 'is_default' => 1))->get('retail_user_addresses')->row();
            }
            if (!$selected_addr) {
                $selected_addr = $this->db->where('user_id', $user_id)->order_by('id', 'DESC')->limit(1)->get('retail_user_addresses')->row();
            }

            if ($selected_addr && !empty($selected_addr->pincode)) {
                $has_address = true;
                try {
                    $this->load->library('shiprocket');
                    $pickup_pincode = $this->config->item('shiprocket_pickup_pincode') ?: '360001';
                    $result = $this->shiprocket->check_serviceability($pickup_pincode, $selected_addr->pincode, $total_weight ?: 0.5, 0);

                    if (isset($result['data']['available_courier_companies']) && is_array($result['data']['available_courier_companies'])) {
                        $cheapest_rate = null;
                        foreach ($result['data']['available_courier_companies'] as $courier) {
                            if (isset($courier['rate'])) {
                                $rate = round((float)$courier['rate']);
                                if ($cheapest_rate === null || $rate < $cheapest_rate) {
                                    $cheapest_rate = $rate;
                                }
                            }
                        }
                        if ($cheapest_rate !== null) {
                            $delivery_charge = (float) $cheapest_rate;
                            $delivery_charge_calculated = true;
                        }
                    }
                } catch (Exception $e) {
                    log_message('error', 'Cart Shiprocket serviceability failed: ' . $e->getMessage());
                }
            }
        }

        $grand_total = $subtotal + $total_gst + $delivery_charge;

        $totals = (object) array(
            'total_items_count'          => $total_items_count,
            'total_weight'               => $total_weight,
            'total_mrp'                  => $total_mrp,
            'subtotal'                   => $subtotal,
            'total_gst'                  => $total_gst,
            'discount'                   => $discount,
            'delivery_charge'            => $delivery_charge,
            'has_address'                => $has_address,
            'delivery_charge_calculated' => $delivery_charge_calculated,
            'selected_address_id'        => $selected_addr ? (int) $selected_addr->id : 0,
            'delivery_city'              => $selected_addr ? (string) ($selected_addr->city ?? '') : '',
            'delivery_pincode'           => $selected_addr ? (string) ($selected_addr->pincode ?? '') : '',
            'grand_total'                => $grand_total
        );

        return array('items' => $items, 'totals' => $totals);
    }

    private function send_json_response($status, $message, $extra = [])
    {
        $response = array_merge([
            'success'   => $status,
            'message'   => $message,
            'csrf_name' => $this->security->get_csrf_token_name(),
            'csrf_hash' => $this->security->get_csrf_hash()
        ], $extra);
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }

    public function index()
    {
        $cart_data = $this->get_cart_items_and_totals();
        $data['items'] = $cart_data['items'];
        $data['totals'] = $cart_data['totals'];

        $user_id = $this->get_logged_in_user_id();
        $data['addresses'] = array();
        if ($user_id > 0) {
            $data['addresses'] = $this->db
                ->order_by('is_default', 'DESC')
                ->order_by('id', 'DESC')
                ->get_where('retail_user_addresses', array('user_id' => $user_id))
                ->result();
        }

        $data['cart_count'] = $cart_data['totals']->total_items_count;

        $this->load->view('header', $data);
        $this->load->view('cart_view', $data);
        $this->load->view('footer', $data);
    }

    public function set_delivery_address()
    {
        $user_id = $this->get_logged_in_user_id();
        if ($user_id <= 0) {
            $this->send_json_response(FALSE, 'Please login to select a delivery address.');
            return;
        }

        $address_id = (int) $this->input->post('address_id');
        $addr = $this->db->get_where('retail_user_addresses', array('id' => $address_id, 'user_id' => $user_id))->row();
        if (!$addr) {
            $this->send_json_response(FALSE, 'Selected address not found.');
            return;
        }

        $this->session->set_userdata('cart_address_id', $address_id);
        $cart_data = $this->get_cart_items_and_totals();

        $this->send_json_response(TRUE, 'Delivery estimate updated.', array(
            'totals'     => $cart_data['totals'],
            'cart_count' => $cart_data['totals']->total_items_count
        ));
    }

    public function add()
    {
        $product_id = (int) $this->input->post('product_id');
        $quantity   = (int) $this->input->post('quantity') ?: 1;

        if ($product_id <= 0 || $quantity <= 0) {
            $this->send_json_response(FALSE, 'Invalid product or quantity.');
            return;
        }

        // Fetch product and check stock
        $product = $this->db->get_where('retail_products', array('id' => $product_id, 'is_active' => 1))->row();
        if (!$product) {
            $this->send_json_response(FALSE, 'Product not found or inactive.');
            return;
        }

        $user_id = $this->get_logged_in_user_id();
        $current_qty = 0;

        if ($user_id > 0) {
            $existing = $this->db->get_where('retail_cart_items', array('user_id' => $user_id, 'product_id' => $product_id))->row();
            if ($existing) {
                $current_qty = $existing->quantity;
            }
        } else {
            $session_cart = $this->session->userdata('cart');
            if (!empty($session_cart) && is_array($session_cart)) {
                foreach ($session_cart as $item) {
                    if ($item['product_id'] == $product_id) {
                        $current_qty = $item['quantity'];
                        break;
                    }
                }
            }
        }

        $new_qty = $current_qty + $quantity;

        // Stock validation
        if ($new_qty > $product->stock) {
            $this->send_json_response(FALSE, 'Requested quantity exceeds available stock. Only ' . $product->stock . ' left.');
            return;
        }

        // Save
        if ($user_id > 0) {
            if ($current_qty > 0) {
                $this->db->where('user_id', $user_id)->where('product_id', $product_id)
                    ->update('retail_cart_items', array('quantity' => $new_qty, 'updated_at' => date('Y-m-d H:i:s')));
            } else {
                $this->db->insert('retail_cart_items', array(
                    'user_id'    => $user_id,
                    'product_id' => $product_id,
                    'quantity'   => $new_qty,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ));
            }
        } else {
            $session_cart = $this->session->userdata('cart');
            if (empty($session_cart) || !is_array($session_cart)) {
                $session_cart = array();
            }

            $found = false;
            foreach ($session_cart as &$item) {
                if ($item['product_id'] == $product_id) {
                    $item['quantity'] = $new_qty;
                    $found = true;
                    break;
                }
            }

            if (!$found) {
                $session_cart[] = array(
                    'product_id' => $product_id,
                    'quantity'   => $new_qty
                );
            }

            $this->session->set_userdata('cart', $session_cart);
        }

        // Get new cart count
        $cart_data = $this->get_cart_items_and_totals();
        $this->send_json_response(TRUE, 'Product added to cart.', array('cart_count' => $cart_data['totals']->total_items_count));
    }

    public function update()
    {
        $product_id   = (int) $this->input->post('product_id');
        $new_quantity = (int) $this->input->post('quantity');

        if ($product_id <= 0 || $new_quantity <= 0) {
            $this->send_json_response(FALSE, 'Quantity must be at least 1.');
            return;
        }

        // Fetch product and check stock
        $product = $this->db->get_where('retail_products', array('id' => $product_id, 'is_active' => 1))->row();
        if (!$product) {
            $this->send_json_response(FALSE, 'Product not found.');
            return;
        }

        if ($new_quantity > $product->stock) {
            $this->send_json_response(FALSE, 'Only ' . $product->stock . ' units available in stock.');
            return;
        }

        $user_id = $this->get_logged_in_user_id();

        if ($user_id > 0) {
            $this->db->where('user_id', $user_id)->where('product_id', $product_id)
                ->update('retail_cart_items', array('quantity' => $new_quantity, 'updated_at' => date('Y-m-d H:i:s')));
        } else {
            $session_cart = $this->session->userdata('cart');
            if (!empty($session_cart) && is_array($session_cart)) {
                foreach ($session_cart as &$item) {
                    if ($item['product_id'] == $product_id) {
                        $item['quantity'] = $new_quantity;
                        break;
                    }
                }
                $this->session->set_userdata('cart', $session_cart);
            }
        }

        // Return updated totals for client-side re-render
        $cart_data = $this->get_cart_items_and_totals();
        $this->send_json_response(TRUE, 'Cart updated.', array(
            'totals'     => $cart_data['totals'],
            'cart_count' => $cart_data['totals']->total_items_count
        ));
    }

    public function remove($product_id)
    {
        $product_id = (int) $product_id;
        if ($product_id <= 0) {
            $this->send_json_response(FALSE, 'Invalid product.');
            return;
        }

        $user_id = $this->get_logged_in_user_id();

        if ($user_id > 0) {
            $this->db->where('user_id', $user_id)->where('product_id', $product_id)->delete('retail_cart_items');
        } else {
            $session_cart = $this->session->userdata('cart');
            if (!empty($session_cart) && is_array($session_cart)) {
                foreach ($session_cart as $index => $item) {
                    if ($item['product_id'] == $product_id) {
                        unset($session_cart[$index]);
                        break;
                    }
                }
                $this->session->set_userdata('cart', array_values($session_cart));
            }
        }

        $cart_data = $this->get_cart_items_and_totals();
        $this->send_json_response(TRUE, 'Item removed from cart.', array(
            'totals'     => $cart_data['totals'],
            'cart_count' => $cart_data['totals']->total_items_count
        ));
    }

    public function clear()
    {
        $user_id = $this->get_logged_in_user_id();

        if ($user_id > 0) {
            $this->db->where('user_id', $user_id)->delete('retail_cart_items');
        } else {
            $this->session->unset_userdata('cart');
        }

        $this->send_json_response(TRUE, 'Cart cleared.');
    }

    public function get_drawer_data()
    {
        $cart_data = $this->get_cart_items_and_totals();
        foreach ($cart_data['items'] as &$item) {
            $item->image_url = !empty($item->image) ? base_url('uploads/products/' . $item->image) : base_url('uploads/product_placeholder.png');
        }
        $this->send_json_response(TRUE, 'Cart data loaded.', array(
            'items'  => $cart_data['items'],
            'totals' => $cart_data['totals']
        ));
    }
}
