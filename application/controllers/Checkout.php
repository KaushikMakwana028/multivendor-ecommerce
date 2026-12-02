<?php defined('BASEPATH') or exit('No direct script access allowed');

class Checkout extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('General_model');
        $this->load->library(array('session', 'form_validation'));
        $this->load->helper(array('url', 'form'));
        $this->load->database();
    }

    private function get_logged_in_user_id()
    {
        return $this->session->userdata('retail_logged_in') ? (int) $this->session->userdata('retail_id') : 0;
    }

    private function get_checkout_totals($address_id = null, $payment_method = 'online')
    {
        $user_id = $this->get_logged_in_user_id();
        $cart_rows = $this->General_model->getAll('retail_cart_items', array('user_id' => $user_id));

        $items = array();
        $total_items_count = 0;
        $total_weight      = 0.00;
        $total_mrp         = 0.00;
        $subtotal          = 0.00;
        $total_gst         = 0.00;

        foreach ($cart_rows as $row) {
            $product = $this->General_model->getOne('retail_products', array('id' => $row->product_id, 'is_active' => 1));
            if ($product) {
                $line_subtotal  = $product->price * $row->quantity;
                $line_gst       = $product->price * $row->quantity * $product->gst_percent / 100;
                $line_mrp_total = $product->mrp * $row->quantity;
                $line_weight    = (isset($product->weight) ? (float)$product->weight : 0.50) * $row->quantity;

                $total_items_count += $row->quantity;
                $total_weight      += $line_weight;
                $total_mrp         += $line_mrp_total;
                $subtotal          += $line_subtotal;
                $total_gst         += $line_gst;

                $items[] = (object) array(
                    'product_id'     => $product->id,
                    'name'           => $product->name,
                    'image'          => $product->image,
                    'price'          => $product->price,
                    'mrp'            => $product->mrp,
                    'gst_percent'    => $product->gst_percent,
                    'weight'         => isset($product->weight) ? $product->weight : 0.50,
                    'quantity'       => $row->quantity,
                    'stock_quantity' => $product->stock,
                    'line_subtotal'  => $line_subtotal,
                    'line_gst'       => $line_gst,
                    'line_mrp_total' => $line_mrp_total
                );
            }
        }

        $discount = ($total_mrp > $subtotal) ? ($total_mrp - $subtotal) : 0.00;

        // Shiprocket-based delivery charge calculation
        $delivery_charge = 0.00;
        $has_address = false;
        $delivery_charge_calculated = false;

        if ($address_id === null && $user_id > 0) {
            // Retrieve default address of user
            $default_addr = $this->db->where(array('user_id' => $user_id, 'is_default' => 1))->get('retail_user_addresses')->row();
            if (!$default_addr) {
                $default_addr = $this->db->where('user_id', $user_id)->order_by('id', 'DESC')->limit(1)->get('retail_user_addresses')->row();
            }
            if ($default_addr) {
                $address_id = $default_addr->id;
            }
        }

        if ($address_id) {
            $addr = $this->db->get_where('retail_user_addresses', array('id' => $address_id))->row();
            if ($addr && !empty($addr->pincode)) {
                $has_address = true;
                try {
                    $this->load->library('shiprocket');
                    $pickup_pincode = $this->config->item('shiprocket_pickup_pincode') ?: '360001';
                    $cod_param = ($payment_method === 'cod') ? 1 : 0;
                    $result = $this->shiprocket->check_serviceability($pickup_pincode, $addr->pincode, $total_weight ?: 0.5, $cod_param);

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
                    log_message('error', 'Shiprocket checkout serviceability error: ' . $e->getMessage());
                }
            }
        }

        $grand_total = $subtotal + $total_gst + $delivery_charge;

        return array(
            'items' => $items,
            'totals' => (object) array(
                'total_items_count'          => $total_items_count,
                'total_weight'               => $total_weight,
                'total_mrp'                  => $total_mrp,
                'subtotal'                   => $subtotal,
                'total_gst'                  => $total_gst,
                'discount'                   => $discount,
                'delivery_charge'            => $delivery_charge,
                'has_address'                => $has_address,
                'delivery_charge_calculated' => $delivery_charge_calculated,
                'grand_total'                => $grand_total
            )
        );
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

    public function get_totals_ajax()
    {
        $user_id = $this->get_logged_in_user_id();
        if ($user_id <= 0) {
            $this->send_json_response(FALSE, 'Session expired. Please log in.');
            return;
        }

        $address_id = $this->input->post('address_id') ? (int) $this->input->post('address_id') : null;
        $payment_method = $this->input->post('payment_method') === 'cod' ? 'cod' : 'online';

        $cart_data = $this->get_checkout_totals($address_id, $payment_method);
        $totals = $cart_data['totals'];

        if (empty($totals->has_address) || empty($totals->delivery_charge_calculated)) {
            $delivery_charge_html = '<span class="text-warning fw-semibold">As per address</span>';
        } elseif ($totals->delivery_charge == 0) {
            $delivery_charge_html = '<span class="text-success fw-semibold">FREE</span>';
        } else {
            $delivery_charge_html = '₹' . number_format($totals->delivery_charge, 2);
        }
        $grand_total_html = '₹' . number_format($totals->grand_total, 2);

        $this->send_json_response(TRUE, 'Totals calculated', [
            'delivery_charge'      => $totals->delivery_charge,
            'delivery_charge_html' => $delivery_charge_html,
            'grand_total'          => $totals->grand_total,
            'grand_total_html'     => $grand_total_html
        ]);
    }

    public function index()
    {
        $user_id = $this->get_logged_in_user_id();

        // Strict validation: authenticated session
        if ($user_id <= 0) {
            redirect('cart');
        }

        // Clear any abandoned online payment intent when loading checkout fresh
        $this->session->unset_userdata('pending_online_checkout');

        // Strict validation: non-empty cart
        $cart_count = $this->General_model->getCount('retail_cart_items', array('user_id' => $user_id));
        if ($cart_count <= 0) {
            redirect('cart');
        }

        // Fetch user's saved addresses
        $data['addresses'] = $this->db
            ->order_by('is_default', 'DESC')
            ->order_by('id', 'DESC')
            ->get_where('retail_user_addresses', array('user_id' => $user_id))
            ->result();

        $default_address_id = null;
        if (!empty($data['addresses'])) {
            foreach ($data['addresses'] as $addr) {
                if ($addr->is_default == 1 || count($data['addresses']) == 1) {
                    $default_address_id = $addr->id;
                    break;
                }
            }
        }

        // Fetch totals and items using default parameters
        $cart_data = $this->get_checkout_totals($default_address_id, 'online');
        $data['items'] = $cart_data['items'];
        $data['totals'] = $cart_data['totals'];

        // Load config for Razorpay key to inject on view headers
        $this->config->load('razorpay');
        $data['razorpay_key_id'] = config_item('razorpay_key_id');

        $data['cart_count'] = $cart_data['totals']->total_items_count;

        $this->load->view('header', $data);
        $this->load->view('checkout_view', $data);
        $this->load->view('footer', $data);
    }

    public function place_order()
    {
        $user_id = $this->get_logged_in_user_id();
        if ($user_id <= 0) {
            $this->send_json_response(FALSE, 'Session expired. Please log in again.');
            return;
        }

        // Set form rules
        $this->form_validation->set_rules('address_id', 'Shipping Address', 'required|numeric');
        $this->form_validation->set_rules('payment_method', 'Payment Method', 'required|in_list[cod,online]');
        $this->form_validation->set_rules('notes', 'Order Notes', 'trim|max_length[500]');

        if ($this->form_validation->run() === FALSE) {
            $this->send_json_response(FALSE, validation_errors());
            return;
        }

        $address_id     = (int) $this->input->post('address_id');
        $payment_method = $this->input->post('payment_method');
        $notes          = $this->input->post('notes', TRUE);

        // Verify address ownership
        $address = $this->General_model->getOne('retail_user_addresses', array('id' => $address_id, 'user_id' => $user_id));
        if (!$address) {
            $this->send_json_response(FALSE, 'Please select a valid shipping address.');
            return;
        }

        // Recalculate totals server-side
        $cart_data = $this->get_checkout_totals($address_id, $payment_method);
        if (empty($cart_data['items'])) {
            $this->send_json_response(FALSE, 'Your cart is empty.');
            return;
        }
        $totals = $cart_data['totals'];

        // Live stock validations
        foreach ($cart_data['items'] as $item) {
            if ($item->quantity > $item->stock_quantity) {
                $this->send_json_response(FALSE, 'Product "' . $item->name . '" only has ' . $item->stock_quantity . ' units in stock.');
                return;
            }
        }

        // Branch by payment type
        if ($payment_method === 'cod') {
            // Generate unique order ID
            $order_number = 'GMB-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 4));

            // Get the retailer (seller) ID from the first product in the cart
            $retailer_id = $user_id;
            if (!empty($cart_data['items'])) {
                $first_item = $cart_data['items'][0];
                $product = $this->General_model->getOne('retail_products', array('id' => $first_item->product_id));
                if ($product && isset($product->user_id)) {
                    $retailer_id = (int) $product->user_id;
                }
            }

            // Start transaction
            $this->db->trans_start();

            // Create main order record
            $order_data = array(
                'retailer_id'     => $retailer_id,
                'user_id'         => $user_id,
                'address_id'      => $address_id,
                'order_number'    => $order_number,
                'subtotal'        => $totals->subtotal,
                'gst_amount'      => $totals->total_gst,
                'delivery_charge' => $totals->delivery_charge,
                'discount'        => $totals->discount,
                'total_amount'    => $totals->grand_total,
                'total_items'     => $totals->total_items_count,
                'payment_method'  => 'cod',
                'payment_status'  => 'pending',
                'status'          => 'processing',
                'notes'           => $notes ?: null,
                'created_at'      => date('Y-m-d H:i:s'),
                'updated_at'      => date('Y-m-d H:i:s')
            );

            $order_id = $this->General_model->insert('retail_orders', $order_data);

            // Add order items and deduct stock
            foreach ($cart_data['items'] as $item) {
                $this->General_model->insert('retail_order_items', array(
                    'order_id'      => $order_id,
                    'product_id'    => $item->product_id,
                    'product_name'  => $item->name,
                    'product_image' => $item->image,
                    'price'         => $item->price,
                    'gst_percent'   => $item->gst_percent,
                    'gst_amount'    => ($item->price * $item->gst_percent / 100),
                    'quantity'      => $item->quantity,
                    'subtotal'      => $item->line_subtotal,
                    'created_at'    => date('Y-m-d H:i:s')
                ));

                // Deduct stock
                $new_stock = max(0, $item->stock_quantity - $item->quantity);
                $this->General_model->update('retail_products', array('id' => $item->product_id), array('stock' => $new_stock));
            }

            // Log processing status in status history
            $this->General_model->insert('retail_order_status_history', array(
                'order_id'   => $order_id,
                'status'     => 'processing',
                'remarks'    => 'COD Order confirmed automatically.',
                'changed_by' => 'system',
                'created_at' => date('Y-m-d H:i:s')
            ));

            // Clear the cart
            $this->General_model->delete('retail_cart_items', array('user_id' => $user_id));

            // Complete transaction
            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                $this->send_json_response(FALSE, 'Order database submission failed. Please try again.');
            } else {
                // Sync order to Shiprocket library
                $this->sync_to_shiprocket($order_id);

                $this->send_json_response(TRUE, 'Order placed successfully via COD.', array(
                    'payment_method' => 'cod',
                    'redirect'       => site_url('profile?tab=orders')
                ));
            }
        } else {
            // Online Payment via Razorpay: create Razorpay order ONLY (do NOT create DB order until payment succeeds)
            $this->config->load('razorpay');
            $key_id     = config_item('razorpay_key_id');
            $key_secret = config_item('razorpay_key_secret');

            $amount_in_paise = (int) round($totals->grand_total * 100);
            if ($amount_in_paise < 100) {
                $this->send_json_response(FALSE, 'Order amount must be at least ₹1.00 for online payment.');
                return;
            }

            $payload = array(
                'amount'   => $amount_in_paise,
                'currency' => 'INR',
                'receipt'  => 'rcpt_' . $user_id . '_' . time(),
                'notes'    => array(
                    'user_id'    => (string) $user_id,
                    'address_id' => (string) $address_id
                )
            );

            // Create Razorpay Order via cURL
            $ch = curl_init('https://api.razorpay.com/v1/orders');
            curl_setopt($ch, CURLOPT_USERPWD, $key_id . ':' . $key_secret);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));

            $result = curl_exec($ch);
            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            $response_data = json_decode($result, true);

            if ($http_code !== 200 || empty($response_data['id'])) {
                $this->send_json_response(FALSE, 'Payment gateway initialization failed. Please try again later.');
                return;
            }

            // Store pending online checkout intent in session until payment is verified
            $this->session->set_userdata('pending_online_checkout', array(
                'user_id'           => $user_id,
                'address_id'        => $address_id,
                'notes'             => $notes ?: null,
                'razorpay_order_id' => $response_data['id'],
                'created_at'        => time()
            ));

            // Get customer data for prefill
            $user = $this->General_model->getOne('retail_users', array('id' => $user_id));

            $this->send_json_response(TRUE, 'Razorpay order created.', array(
                'payment_method'    => 'online',
                'razorpay_order_id' => $response_data['id'],
                'key_id'            => $key_id,
                'amount'            => $amount_in_paise,
                'currency'          => 'INR',
                'company_name'      => 'Ghanshyam Murti Bhandar',
                'description'       => 'Order Payment',
                'prefill'           => array(
                    'name'    => $user->name,
                    'email'   => $user->email,
                    'contact' => $user->mobile
                )
            ));
        }
    }

    public function verify_payment()
    {
        $user_id = $this->get_logged_in_user_id();
        if ($user_id <= 0) {
            $this->send_json_response(FALSE, 'Session expired. Please log in.');
            return;
        }

        $razorpay_payment_id = $this->input->post('razorpay_payment_id');
        $razorpay_order_id   = $this->input->post('razorpay_order_id');
        $razorpay_signature  = $this->input->post('razorpay_signature');

        if (empty($razorpay_payment_id) || empty($razorpay_order_id) || empty($razorpay_signature)) {
            $this->send_json_response(FALSE, 'Invalid signature credentials.');
            return;
        }

        $this->config->load('razorpay');
        $key_secret = config_item('razorpay_key_secret');

        // Signature verification (HMAC SHA256)
        $expected_signature = hash_hmac('sha256', $razorpay_order_id . '|' . $razorpay_payment_id, $key_secret);

        if (!hash_equals($expected_signature, $razorpay_signature)) {
            $this->send_json_response(FALSE, 'Signature mismatch. Payment verification failed.');
            return;
        }

        // Check if an order already exists for this Razorpay order ID (e.g. retry_payment flow)
        $existing_order = $this->General_model->getOne('retail_orders', array('razorpay_order_id' => $razorpay_order_id, 'user_id' => $user_id));

        if ($existing_order) {
            $this->db->trans_start();

            $this->General_model->update('retail_orders', array('id' => $existing_order->id), array(
                'status'              => 'processing',
                'payment_status'      => 'paid',
                'razorpay_payment_id' => $razorpay_payment_id,
                'razorpay_signature'  => $razorpay_signature,
                'updated_at'          => date('Y-m-d H:i:s')
            ));

            $this->General_model->insert('retail_order_status_history', array(
                'order_id'   => $existing_order->id,
                'status'     => 'processing',
                'remarks'    => 'Online Payment verified successfully.',
                'changed_by' => 'system',
                'created_at' => date('Y-m-d H:i:s')
            ));

            $this->General_model->delete('retail_cart_items', array('user_id' => $user_id));
            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                $this->send_json_response(FALSE, 'Failed to complete order submission.');
            } else {
                $this->sync_to_shiprocket($existing_order->id);
                $this->send_json_response(TRUE, 'Payment verification successful!', array(
                    'redirect' => site_url('profile?tab=orders')
                ));
            }
            return;
        }

        // New online checkout flow: create the order ONLY now after payment is verified
        $pending = $this->session->userdata('pending_online_checkout');
        if (empty($pending) || ($pending['razorpay_order_id'] ?? '') !== $razorpay_order_id || (int)($pending['user_id'] ?? 0) !== $user_id) {
            $this->send_json_response(FALSE, 'Checkout session expired or mismatched. Please contact support if amount was debited.');
            return;
        }

        $address_id = (int) $pending['address_id'];
        $notes      = $pending['notes'] ?? null;

        $address = $this->General_model->getOne('retail_user_addresses', array('id' => $address_id, 'user_id' => $user_id));
        if (!$address) {
            $this->send_json_response(FALSE, 'Shipping address could not be found.');
            return;
        }

        $cart_data = $this->get_checkout_totals($address_id, 'online');
        if (empty($cart_data['items'])) {
            $this->send_json_response(FALSE, 'Your cart is empty.');
            return;
        }
        $totals = $cart_data['totals'];

        $order_number = 'GMB-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 4));

        $retailer_id = $user_id;
        $first_item = $cart_data['items'][0];
        $product = $this->General_model->getOne('retail_products', array('id' => $first_item->product_id));
        if ($product && isset($product->user_id)) {
            $retailer_id = (int) $product->user_id;
        }

        $this->db->trans_start();

        $order_data = array(
            'retailer_id'         => $retailer_id,
            'user_id'             => $user_id,
            'address_id'          => $address_id,
            'order_number'        => $order_number,
            'subtotal'            => $totals->subtotal,
            'gst_amount'          => $totals->total_gst,
            'delivery_charge'     => $totals->delivery_charge,
            'discount'            => $totals->discount,
            'total_amount'        => $totals->grand_total,
            'total_items'         => $totals->total_items_count,
            'payment_method'      => 'online',
            'payment_status'      => 'paid',
            'status'              => 'processing',
            'razorpay_order_id'   => $razorpay_order_id,
            'razorpay_payment_id' => $razorpay_payment_id,
            'razorpay_signature'  => $razorpay_signature,
            'notes'               => $notes,
            'created_at'          => date('Y-m-d H:i:s'),
            'updated_at'          => date('Y-m-d H:i:s')
        );

        $order_id = $this->General_model->insert('retail_orders', $order_data);

        foreach ($cart_data['items'] as $item) {
            $this->General_model->insert('retail_order_items', array(
                'order_id'      => $order_id,
                'product_id'    => $item->product_id,
                'product_name'  => $item->name,
                'product_image' => $item->image,
                'price'         => $item->price,
                'gst_percent'   => $item->gst_percent,
                'gst_amount'    => ($item->price * $item->gst_percent / 100),
                'quantity'      => $item->quantity,
                'subtotal'      => $item->line_subtotal,
                'created_at'    => date('Y-m-d H:i:s')
            ));

            $new_stock = max(0, $item->stock_quantity - $item->quantity);
            $this->General_model->update('retail_products', array('id' => $item->product_id), array('stock' => $new_stock));
        }

        $this->General_model->insert('retail_order_status_history', array(
            'order_id'   => $order_id,
            'status'     => 'processing',
            'remarks'    => 'Online Payment verified and order placed successfully.',
            'changed_by' => 'system',
            'created_at' => date('Y-m-d H:i:s')
        ));

        $this->General_model->delete('retail_cart_items', array('user_id' => $user_id));
        $this->session->unset_userdata('pending_online_checkout');

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->send_json_response(FALSE, 'Failed to complete order submission.');
        } else {
            $this->sync_to_shiprocket($order_id);

            $this->send_json_response(TRUE, 'Payment verification successful!', array(
                'redirect' => site_url('profile?tab=orders')
            ));
        }
    }

    public function success($order_id)
    {
        $user_id = $this->get_logged_in_user_id();
        if ($user_id <= 0) {
            redirect('login');
        }

        $order = $this->General_model->getOne('retail_orders', array('id' => $order_id, 'user_id' => $user_id));
        if (!$order) {
            show_404();
        }

        $data['order'] = $order;
        $data['cart_count'] = 0; // cart is already cleared

        $this->load->view('header', $data);
        $this->load->view('checkout_success_view', $data);
        $this->load->view('footer', $data);
    }

    public function retry_payment($order_id)
    {
        $user_id = $this->get_logged_in_user_id();
        $order_id = (int) $order_id;

        if ($user_id <= 0) {
            $this->send_json_response(FALSE, 'Session expired. Please log in.');
            return;
        }

        // Fetch order
        $order = $this->General_model->getOne('retail_orders', array('id' => $order_id, 'user_id' => $user_id, 'status' => 'pending', 'payment_method' => 'online'));
        if (!$order) {
            $this->send_json_response(FALSE, 'Pending online order not found.');
            return;
        }

        $this->config->load('razorpay');
        $key_id     = config_item('razorpay_key_id');
        $key_secret = config_item('razorpay_key_secret');

        // Total in paise
        $amount_in_paise = (int) round($order->total_amount * 100);

        // Generate Razorpay Order
        $payload = array(
            'amount'   => $amount_in_paise,
            'currency' => 'INR',
            'receipt'  => 'order_rcpt_retry_' . $order_id . '_' . time(),
            'notes'    => array(
                'order_id' => (string) $order_id,
                'user_id'  => (string) $user_id
            )
        );

        $ch = curl_init('https://api.razorpay.com/v1/orders');
        curl_setopt($ch, CURLOPT_USERPWD, $key_id . ':' . $key_secret);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));

        $result = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $response_data = json_decode($result, true);

        if ($http_code !== 200 || empty($response_data['id'])) {
            $this->send_json_response(FALSE, 'Failed to re-initialize Razorpay payment. Please try again.');
            return;
        }

        // Update Razorpay Order ID on existing order record
        $this->General_model->update('retail_orders', array('id' => $order_id), array(
            'razorpay_order_id' => $response_data['id'],
            'updated_at'        => date('Y-m-d H:i:s')
        ));

        // Get customer data for prefill
        $user = $this->General_model->getOne('retail_users', array('id' => $user_id));

        $this->send_json_response(TRUE, 'Razorpay retry order created.', array(
            'razorpay_order_id' => $response_data['id'],
            'key_id'            => $key_id,
            'amount'            => $amount_in_paise,
            'currency'          => 'INR',
            'company_name'      => 'Ghanshyam Murti Bhandar',
            'description'       => 'Retry Order ' . $order->order_number,
            'prefill'           => array(
                'name'    => $user->name,
                'email'   => $user->email,
                'contact' => $user->mobile
            )
        ));
    }

    private function sync_to_shiprocket($retail_order_id)
    {
        $retail_order = $this->General_model->getOne('retail_orders', array('id' => $retail_order_id));
        if (!$retail_order) {
            log_message('error', 'sync_to_shiprocket: Retail order not found: ' . $retail_order_id);
            return;
        }

        $retail_items = $this->General_model->getAll('retail_order_items', array('order_id' => $retail_order_id));

        $retailer = $this->General_model->getOne('retail_users', array('id' => $retail_order->user_id));
        if (!$retailer) {
            log_message('error', 'sync_to_shiprocket: Retail user not found: ' . $retail_order->user_id);
            return;
        }

        $retail_address = $this->General_model->getOne('retail_user_addresses', array('id' => $retail_order->address_id));
        if (!$retail_address) {
            log_message('error', 'sync_to_shiprocket: Retail address not found: ' . $retail_order->address_id);
            return;
        }

        // Disable foreign key checks temporarily during sync to prevent schema validation crashes
        $this->db->query('SET FOREIGN_KEY_CHECKS = 0');

        // 1. Sync retail user temporarily into B2C users table
        // Clear any conflicting B2C users with the same email but a different ID to prevent duplicate entry constraint violation
        $this->db->where('email', $retailer->email)->where('id !=', $retailer->id)->delete('users');

        $exists_user = $this->db->get_where('users', array('id' => $retailer->id))->row();
        $user_data = array(
            'id' => $retailer->id,
            'name' => $retailer->name,
            'email' => $retailer->email,
            'mobile' => $retailer->mobile,
            'role' => 0
        );
        if (!$exists_user) {
            $user_data['created_at'] = date('Y-m-d H:i:s');
            $this->db->insert('users', $user_data);
        } else {
            $this->db->where('id', $retailer->id)->update('users', $user_data);
        }

        // 2. Sync retail address temporarily into B2C user_addresses table
        $exists_addr = $this->db->get_where('user_addresses', array('id' => $retail_address->id))->row();
        $addr_data = array(
            'id' => $retail_address->id,
            'user_id' => $retail_order->user_id,
            'full_name' => $retail_address->full_name,
            'address_line1' => $retail_address->address_line1,
            'address_line2' => $retail_address->address_line2 ?? '',
            'city' => $retail_address->city,
            'state' => $retail_address->state,
            'pincode' => $retail_address->pincode,
            'country' => 'India',
            'mobile' => $retail_address->mobile
        );
        if (!$exists_addr) {
            $addr_data['created_at'] = date('Y-m-d H:i:s');
            $this->db->insert('user_addresses', $addr_data);
        } else {
            $this->db->where('id', $retail_address->id)->update('user_addresses', $addr_data);
        }

        // 3. Sync products temporarily into B2C products table
        foreach ($retail_items as $item) {
            $retail_product = $this->General_model->getOne('retail_products', array('id' => $item->product_id));
            if ($retail_product) {
                $exists_prod = $this->db->get_where('products', array('id' => $item->product_id))->row();
                $prod_data = array(
                    'id' => $item->product_id,
                    'name' => $retail_product->name,
                    'price' => $retail_product->price,
                    'mrp' => $retail_product->mrp,
                    'weight' => $retail_product->weight ?? 0.50
                );
                if (!$exists_prod) {
                    $prod_data['user_id'] = $retail_order->user_id; // Satisfy foreign key constraint on users table
                    $prod_data['created_at'] = date('Y-m-d H:i:s');
                    $this->db->insert('products', $prod_data);
                } else {
                    $this->db->where('id', $item->product_id)->update('products', $prod_data);
                }
            }
        }

        // 4. Sync main order temporarily into B2C orders table
        $exists_order = $this->db->get_where('orders', array('id' => $retail_order_id))->row();
        $ord_data = array(
            'id' => $retail_order_id,
            'user_id' => $retail_order->user_id,
            'address_id' => $retail_order->address_id,
            'order_number' => $retail_order->order_number,
            'subtotal' => $retail_order->subtotal,
            'gst_amount' => $retail_order->gst_amount,
            'delivery_charge' => $retail_order->delivery_charge,
            'discount' => $retail_order->discount,
            'total_amount' => $retail_order->total_amount,
            'total_items' => $retail_order->total_items,
            'payment_method' => $retail_order->payment_method,
            'payment_status' => $retail_order->payment_status,
            'status' => $retail_order->status,
            'created_at' => $retail_order->created_at,
            'updated_at' => date('Y-m-d H:i:s')
        );
        if (!$exists_order) {
            $this->db->insert('orders', $ord_data);
        } else {
            $this->db->where('id', $retail_order_id)->update('orders', $ord_data);
        }

        // 5. Sync items temporarily into B2C order_items table
        $this->db->delete('order_items', array('order_id' => $retail_order_id));
        foreach ($retail_items as $item) {
            $this->db->insert('order_items', array(
                'order_id' => $retail_order_id,
                'product_id' => $item->product_id,
                'product_name' => $item->product_name,
                'product_image' => $item->product_image,
                'price' => $item->price,
                'gst_percent' => $item->gst_percent,
                'gst_amount' => $item->gst_amount,
                'quantity' => $item->quantity,
                'subtotal' => $item->subtotal,
                'created_at' => date('Y-m-d H:i:s')
            ));
        }

        // 6. Invoke Shiprocket Library to push order to Shiprocket
        try {
            $this->load->library('shiprocket');
            $ship_res = $this->shiprocket->create_order($retail_order_id);

            log_message('error', 'Shiprocket creation response: ' . json_encode($ship_res));

            // 7. Update B2B retail_orders record with details returned by Shiprocket
            $updated_order = $this->db->get_where('orders', array('id' => $retail_order_id))->row();
            if ($updated_order && !empty($updated_order->shiprocket_order_id)) {
                $this->General_model->update('retail_orders', array('id' => $retail_order_id), array(
                    'shiprocket_order_id' => $updated_order->shiprocket_order_id,
                    'shiprocket_shipment_id' => $updated_order->shiprocket_shipment_id,
                    'shiprocket_synced' => 1,
                    'awb_code' => $updated_order->awb_code ?? null,
                    'courier_name' => $updated_order->courier_name ?? null
                ));
            }
        } catch (Exception $e) {
            log_message('error', 'Shiprocket invocation failed: ' . $e->getMessage());
        }

        // Re-enable foreign key checks
        $this->db->query('SET FOREIGN_KEY_CHECKS = 1');
    }
}
