<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Whatsapp_lib
{
    protected $CI;
    protected $api_url;
    protected $token;

    public function __construct()
    {
        $this->CI =& get_instance();
        $this->CI->config->load('whatsapp');

        $phone_number_id = $this->CI->config->item('wa_phone_number_id');
        $version          = $this->CI->config->item('wa_api_version');

        $this->api_url = "https://graph.facebook.com/{$version}/{$phone_number_id}/messages";
        $this->token   = $this->CI->config->item('wa_access_token');
    }

    /**
     * Send the "new_product" template to one number
     *
     * @param string $to            customer phone in international format e.g. 9198XXXXXXXX
     * @param string $customer_name used for {{1}}
     * @param string $product_name  used for {{2}}
     * @param string $price         used for {{3}}
     * @param string $image_url     public https url of the product image (header)
     */
    public function send_new_product_template($to, $customer_name, $product_name, $price, $image_url)
    {
        $payload = array(
            'messaging_product' => 'whatsapp',
            'to'                => $to,
            'type'              => 'template',
            'template'          => array(
                'name'     => 'new_product',
                'language' => array('code' => $this->CI->config->item('wa_template_lang')),
                'components' => array(
                    array(
                        'type'       => 'header',
                        'parameters' => array(
                            array(
                                'type'  => 'image',
                                'image' => array('link' => $image_url)
                            )
                        )
                    ),
                    array(
                        'type'       => 'body',
                        'parameters' => array(
                            array('type' => 'text', 'text' => $customer_name),
                            array('type' => 'text', 'text' => $product_name),
                            array('type' => 'text', 'text' => $price),
                        )
                    )
                )
            )
        );

        return $this->_curl_post($payload);
    }

    protected function _curl_post($payload)
    {
        $ch = curl_init($this->api_url);

        curl_setopt_array($ch, array(
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_HTTPHEADER     => array(
                'Authorization: Bearer ' . $this->token,
                'Content-Type: application/json'
            ),
            CURLOPT_TIMEOUT => 15
        ));

        $response   = curl_exec($ch);
        $http_code  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_error = curl_error($ch);
        curl_close($ch);

        return array(
            'status_code' => $http_code,
            'response'    => json_decode($response, true),
            'curl_error'  => $curl_error
        );
    }


    public function send_invoice_template($to, $customer_name, $invoice_number, $order_number, $invoice_date, $total_amount, $pdf_url)
{
    $payload = array(
        'messaging_product' => 'whatsapp',
        'to'                => $to,
        'type'              => 'template',
        'template'          => array(
            'name'     => 'order_invoice',
            'language' => array('code' => 'en'), // matches template language you set
            'components' => array(
                array(
                    'type'       => 'header',
                    'parameters' => array(
                        array(
                            'type'     => 'document',
                            'document' => array(
                                'link'     => $pdf_url,
                                'filename' => $invoice_number . '.pdf'
                            )
                        )
                    )
                ),
                array(
                    'type'       => 'body',
                    'parameters' => array(
                        array('type' => 'text', 'text' => $customer_name),
                        array('type' => 'text', 'text' => $invoice_number),
                        array('type' => 'text', 'text' => $order_number),
                        array('type' => 'text', 'text' => $invoice_date),
                        array('type' => 'text', 'text' => $total_amount),
                    )
                )
            )
        )
    );

    return $this->_curl_post($payload);
}
}