<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use Dompdf\Dompdf;
use Dompdf\Options;

class Invoice_pdf
{
    protected $CI;

    public function __construct()
    {
        $this->CI =& get_instance();
    }

    /**
     * Generates invoice PDF for a given order and saves it to uploads/invoices/
     * Returns array: ['success' => bool, 'file_path' => string, 'public_url' => string, 'invoice_number' => string]
     */
    public function generate($order_id)
    {
        $this->CI->db->select('orders.*, 
                  users.name as customer_name, 
                  users.email as customer_email, 
                  users.mobile as customer_phone,
                  users.gst_number as customer_gst_number,
                  user_addresses.full_name,
                  user_addresses.mobile as delivery_mobile,
                  user_addresses.address_line1,
                  user_addresses.address_line2,
                  user_addresses.landmark,
                  user_addresses.city,
                  user_addresses.state,
                  user_addresses.pincode,
                  user_addresses.country');
        $this->CI->db->from('orders');
        $this->CI->db->join('users', 'users.id = orders.user_id', 'left');
        $this->CI->db->join('user_addresses', 'user_addresses.id = orders.address_id', 'left');
        $this->CI->db->where('orders.id', $order_id);
        $order = $this->CI->db->get()->row_array();

        if (!$order) {
            return ['success' => false, 'message' => 'Order not found'];
        }

        $this->CI->db->select('order_items.*, products.name as product_name');
        $this->CI->db->from('order_items');
        $this->CI->db->join('products', 'products.id = order_items.product_id', 'left');
        $this->CI->db->where('order_items.order_id', $order_id);
        $order['items'] = $this->CI->db->get()->result_array();

        $html = $this->CI->load->view('admin/invoice_pdf_view', ['order' => $order], TRUE);

        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $upload_dir = FCPATH . 'uploads/invoices/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $invoice_number = 'INV-' . $order['order_number'];
        $file_name = $invoice_number . '.pdf';
        $file_path = $upload_dir . $file_name;

        file_put_contents($file_path, $dompdf->output());

        return [
            'success'        => true,
            'file_path'      => $file_path,
            'public_url'     => base_url('uploads/invoices/' . $file_name),
            'invoice_number' => $invoice_number
        ];
    }
}