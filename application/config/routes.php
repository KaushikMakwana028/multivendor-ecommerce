<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'Home';

$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;


/* ==========================================================================
|
|   USER ROUTES
|
========================================================================== */
$route['login']                    = 'Login/login';
$route['register']                 = 'Login/register';
$route['logout']                   = 'Login/logout';
$route['login/send_login_otp']     = 'Login/send_login_otp';
$route['login/verify_login_otp']   = 'Login/verify_login_otp';
$route['login/send_register_otp']  = 'Login/send_register_otp';
$route['login/verify_register_otp']= 'Login/verify_register_otp';
$route['categories']               = 'Home/categories';
$route['categories/(:num)']        = 'Home/category_products/$1';
$route['products']                 = 'Home/products';
$route['products/(:num)']          = 'Home/product_details/$1';
$route['profile']                               = 'Profile/index';
$route['profile/update_profile']                = 'Profile/update_profile';
$route['profile/upload_avatar']                 = 'Profile/upload_avatar';
$route['profile/add_address']                   = 'Profile/add_address';
$route['profile/edit_address/(:num)']           = 'Profile/edit_address/$1';
$route['profile/delete_address/(:num)']         = 'Profile/delete_address/$1';
$route['profile/set_default_address/(:num)']    = 'Profile/set_default_address/$1';
$route['invoice/(:num)']                        = 'Profile/invoice/$1';
$route['cart']                                  = 'Cart/index';
$route['cart/add']                              = 'Cart/add';
$route['cart/update']                           = 'Cart/update';
$route['cart/get_drawer_data']                  = 'Cart/get_drawer_data';
$route['cart/remove/(:num)']                    = 'Cart/remove/$1';
$route['cart/clear']                            = 'Cart/clear';
$route['cart/set_delivery_address']             = 'Cart/set_delivery_address';
$route['checkout']                              = 'Checkout/index';
$route['checkout/place_order']                  = 'Checkout/place_order';
$route['checkout/verify_payment']               = 'Checkout/verify_payment';
$route['checkout/success/(:num)']               = 'Checkout/success/$1';
$route['checkout/retry_payment/(:num)']         = 'Checkout/retry_payment/$1';
$route['profile/cancel_order/(:num)']           = 'Profile/cancel_order/$1';









/* ==========================================================================
|   RETAIL ROUTES
========================================================================== */

/*
|--------------------------------------------------------------------------
| Retail Authentication
|--------------------------------------------------------------------------
*/
$route['retail/admin/login']    = 'retail/Login/login';
$route['retail']                = 'retail/Login/index';
$route['retail/admin']          = 'retail/Login/index';
$route['retail/admin/register'] = 'retail/Login/register';
$route['retail/admin/logout']   = 'retail/Login/logout';
$route['retail/admin/profile']  = 'retail/Dashboard/profile';
$route['retail/admin/login/send_login_otp'] = 'retail/Login/send_login_otp';
$route['retail/admin/login/verify_login_otp'] = 'retail/Login/verify_login_otp';
$route['retail/admin/login/send_register_otp'] = 'retail/Login/send_register_otp';
$route['retail/admin/login/verify_register_otp'] = 'retail/Login/verify_register_otp';

/*
|--------------------------------------------------------------------------
| Retail Dashboard
|--------------------------------------------------------------------------
*/
$route['retail/admin/dashboard'] = 'retail/Dashboard/index';

/*
|--------------------------------------------------------------------------
| Retail Categories
|--------------------------------------------------------------------------
*/
$route['retail/admin/category']               = 'retail/Category/index';
$route['retail/admin/category/add']           = 'retail/Category/add';
$route['retail/admin/category/store']         = 'retail/Category/store';
$route['retail/admin/category/edit/(:num)']   = 'retail/Category/edit/$1';
$route['retail/admin/category/update/(:num)'] = 'retail/Category/update/$1';
$route['retail/admin/category/delete/(:num)'] = 'retail/Category/delete/$1';
$route['retail/admin/category/get_categories'] = 'retail/Category/get_categories';

/*
|--------------------------------------------------------------------------
| Retail Products
|--------------------------------------------------------------------------
*/
$route['retail/admin/product']               = 'retail/Product/index';
$route['retail/admin/product/add']           = 'retail/Product/add';
$route['retail/admin/product/store']         = 'retail/Product/store';
$route['retail/admin/product/edit/(:num)']   = 'retail/Product/edit/$1';
$route['retail/admin/product/update/(:num)'] = 'retail/Product/update/$1';
$route['retail/admin/product/delete/(:num)'] = 'retail/Product/delete/$1';
$route['retail/admin/product/ajax_list']      = 'retail/Product/ajax_list';

/*
|--------------------------------------------------------------------------
| Retail Home Banners
|--------------------------------------------------------------------------
*/
$route['retail/admin/home_banners']               = 'retail/Home_banners/index';
$route['retail/admin/home_banners/create']        = 'retail/Home_banners/create';
$route['retail/admin/home_banners/store']         = 'retail/Home_banners/store';
$route['retail/admin/home_banners/edit/(:num)']   = 'retail/Home_banners/edit/$1';
$route['retail/admin/home_banners/update/(:num)'] = 'retail/Home_banners/update/$1';
$route['retail/admin/home_banners/delete/(:num)'] = 'retail/Home_banners/delete/$1';
$route['retail/admin/home_banners/change_status/(:num)'] = 'retail/Home_banners/change_status/$1';
$route['retail/admin/home_banners/get_banners']   = 'retail/Home_banners/get_banners';

/*
|--------------------------------------------------------------------------
| Retail Offers
|--------------------------------------------------------------------------
*/
$route['retail/admin/offers']               = 'retail/Offers/index';
$route['retail/admin/offers/create']        = 'retail/Offers/create';
$route['retail/admin/offers/store']         = 'retail/Offers/store';
$route['retail/admin/offers/edit/(:num)']   = 'retail/Offers/edit/$1';
$route['retail/admin/offers/update/(:num)'] = 'retail/Offers/update/$1';
$route['retail/admin/offers/delete/(:num)'] = 'retail/Offers/delete/$1';
$route['retail/admin/offers/change_status/(:num)'] = 'retail/Offers/change_status/$1';
$route['retail/admin/offers/toggle_featured/(:num)'] = 'retail/Offers/toggle_featured/$1';
$route['retail/admin/offers/get_offers']    = 'retail/Offers/get_offers';



/*
|--------------------------------------------------------------------------
| Retail Orders
|--------------------------------------------------------------------------
*/
$route['retail/admin/order']               = 'retail/Order/index';
$route['retail/admin/orders']              = 'retail/Order/index';
$route['retail/admin/order/view/(:num)']   = 'retail/Order/view/$1';
$route['retail/admin/orders/view/(:num)']  = 'retail/Order/view/$1';
$route['retail/admin/order/print_label/(:num)']   = 'retail/Order/print_label/$1';
$route['retail/admin/order/print_invoice/(:num)'] = 'retail/Order/print_invoice/$1';
$route['retail/admin/orders/print_invoice/(:num)'] = 'retail/Order/print_invoice/$1';
$route['retail/admin/order/invoice/(:num)']       = 'retail/Order/print_invoice/$1';
$route['retail/admin/orders/invoice/(:num)']      = 'retail/Order/print_invoice/$1';
$route['retail/admin/order/delete_order/(:num)']  = 'retail/Order/delete_order/$1';
$route['retail/admin/order/get_orders']           = 'retail/Order/get_orders';
$route['retail/admin/order/mark_local_delivery/(:num)'] = 'retail/Order/mark_local_delivery/$1';
$route['retail/admin/order/update_status/(:num)/(:any)'] = 'retail/Order/update_status/$1/$2';
$route['retail/admin/order/assign_courier/(:num)'] = 'retail/Order/assign_courier/$1';
$route['retail/admin/order/get_couriers/(:num)']   = 'retail/Order/get_couriers/$1';
$route['retail/admin/order/schedule_pickup/(:num)'] = 'retail/Order/schedule_pickup/$1';
$route['retail/admin/order/download_label/(:num)'] = 'retail/Order/download_label/$1';
$route['retail/admin/order/print_local_label/(:num)'] = 'retail/Order/print_local_label/$1';
$route['retail/admin/order/download_invoice/(:num)'] = 'retail/Order/download_invoice/$1';
$route['retail/admin/orders/download_invoice/(:num)'] = 'retail/Order/download_invoice/$1';
$route['retail/admin/order/refresh_tracking/(:num)'] = 'retail/Order/refresh_tracking/$1';

/*
|--------------------------------------------------------------------------
| Retail Customers
|--------------------------------------------------------------------------
*/
$route['retail/admin/customers']               = 'retail/Customers/index';
$route['retail/admin/customer']                = 'retail/Customers/index';
$route['retail/admin/customers/view/(:num)']   = 'retail/Customers/view/$1';
$route['retail/admin/customer/view/(:num)']    = 'retail/Customers/view/$1';
$route['retail/admin/customers/get_customers'] = 'retail/Customers/get_customers';
$route['retail/admin/customers/delete/(:num)'] = 'retail/Customers/delete/$1';
$route['retail/admin/customers/delete']        = 'retail/Customers/delete';
$route['retail/admin/customers/delete_selected'] = 'retail/Customers/delete_selected';
$route['retail/admin/customers/delete_all']    = 'retail/Customers/delete_all';


/* ==========================================================================
|   ADMIN ROUTES
========================================================================== */

/*
|--------------------------------------------------------------------------
| Public Pages
|--------------------------------------------------------------------------
*/
$route['privacy_policy']   = 'pages/Pages/privacy_policy';
$route['terms_conditions'] = 'pages/Pages/terms_conditions';
$route['terms_condition']  = 'pages/Pages/terms_conditions';
$route['terms_and_conditions'] = 'pages/Pages/terms_conditions';
$route['terms_and_condition']  = 'pages/Pages/terms_conditions';
$route['refund_policy']    = 'pages/Pages/refund_policy';
$route['refund_policies']  = 'pages/Pages/refund_policy';
$route['delete_account']   = 'pages/Pages/delete_account';

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/
$route['admin/login']    = 'admin/Login/login';
$route['admin']          = 'admin/Login/index';
$route['admin/register'] = 'admin/Login/register';
$route['admin/logout']   = 'admin/Login/logout';
$route['admin/profile']  = 'admin/Dashboard/profile';
$route['admin/login/send_login_otp'] = 'admin/Login/send_login_otp';
$route['admin/login/verify_login_otp'] = 'admin/Login/verify_login_otp';
$route['admin/login/send_register_otp'] = 'admin/Login/send_register_otp';
$route['admin/login/verify_register_otp'] = 'admin/Login/verify_register_otp';

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/
$route['admin/dashboard'] = 'admin/Dashboard/index';

/*
|--------------------------------------------------------------------------
| Policy Pages Admin
|--------------------------------------------------------------------------
*/
$route['admin/pages'] = 'admin/Admin_pages/index';
$route['admin/pages/help-support'] = 'admin/Admin_pages/help_support';
$route['admin/pages/help-support/update'] = 'admin/Admin_pages/update_help_support';
$route['admin/pages/edit/(:num)'] = 'admin/Admin_pages/edit/$1';
$route['admin/pages/update/(:num)'] = 'admin/Admin_pages/update/$1';

/*
|--------------------------------------------------------------------------
| Categories
|--------------------------------------------------------------------------
*/
$route['admin/category']               = 'admin/Category/index';
$route['admin/category/add']           = 'admin/Category/add';
$route['admin/category/store']         = 'admin/Category/store';
$route['admin/category/edit/(:num)']   = 'admin/Category/edit/$1';
$route['admin/category/update/(:num)'] = 'admin/Category/update/$1';
$route['admin/category/delete/(:num)'] = 'admin/Category/delete/$1';
$route['admin/category/get_categories'] = 'admin/Category/get_categories';

/*
|--------------------------------------------------------------------------
| Products
|--------------------------------------------------------------------------
*/
$route['admin/product']               = 'admin/Product/index';
$route['admin/product/add']           = 'admin/Product/add';
$route['admin/product/store']         = 'admin/Product/store';
$route['admin/product/edit/(:num)']   = 'admin/Product/edit/$1';
$route['admin/product/update/(:num)'] = 'admin/Product/update/$1';
$route['admin/product/delete/(:num)'] = 'admin/Product/delete/$1';
$route['admin/product/ajax_list']      = 'admin/Product/ajax_list';

/*
|--------------------------------------------------------------------------
| Orders
|--------------------------------------------------------------------------
*/
$route['admin/order']               = 'admin/Order/index';
$route['admin/orders']              = 'admin/Order/index';
$route['admin/order/view/(:num)']   = 'admin/Order/view/$1';
$route['admin/orders/view/(:num)']  = 'admin/Order/view/$1';
$route['admin/order/print_label/(:num)']   = 'admin/Order/print_label/$1';
$route['admin/order/print_invoice/(:num)'] = 'admin/Order/print_invoice/$1';
$route['admin/orders/print_invoice/(:num)'] = 'admin/Order/print_invoice/$1';
$route['admin/order/invoice/(:num)']       = 'admin/Order/print_invoice/$1';
$route['admin/orders/invoice/(:num)']      = 'admin/Order/print_invoice/$1';
$route['admin/order/delete_order/(:num)']  = 'admin/Order/delete_order/$1';
$route['admin/order/get_orders']           = 'admin/Order/get_orders';
$route['admin/order/mark_local_delivery/(:num)'] = 'admin/Order/mark_local_delivery/$1';
$route['admin/order/update_status/(:num)/(:any)'] = 'admin/Order/update_status/$1/$2';
$route['admin/order/assign_courier/(:num)'] = 'admin/Order/assign_courier/$1';
$route['admin/order/get_couriers/(:num)']   = 'admin/Order/get_couriers/$1';
$route['admin/order/schedule_pickup/(:num)'] = 'admin/Order/schedule_pickup/$1';
$route['admin/order/download_label/(:num)'] = 'admin/Order/download_label/$1';
$route['admin/order/print_local_label/(:num)'] = 'admin/Order/print_local_label/$1';
$route['admin/order/download_invoice/(:num)'] = 'admin/Order/download_invoice/$1';
$route['admin/orders/download_invoice/(:num)'] = 'admin/Order/download_invoice/$1';
$route['admin/order/refresh_tracking/(:num)'] = 'admin/Order/refresh_tracking/$1';

/*
|--------------------------------------------------------------------------
| Customers Admin Routes
|--------------------------------------------------------------------------
*/
$route['admin/customers']               = 'admin/Customers/index';
$route['admin/customer']                = 'admin/Customers/index';
$route['admin/customers/view/(:num)']   = 'admin/Customers/view/$1';
$route['admin/customer/view/(:num)']    = 'admin/Customers/view/$1';
$route['admin/customers/get_customers'] = 'admin/Customers/get_customers';
$route['admin/customers/delete/(:num)'] = 'admin/Customers/delete/$1';
$route['admin/customers/delete']        = 'admin/Customers/delete';
$route['admin/customers/delete_selected'] = 'admin/Customers/delete_selected';
$route['admin/customers/delete_all']    = 'admin/Customers/delete_all';

/*
|--------------------------------------------------------------------------
| Home Banners
|--------------------------------------------------------------------------
*/
$route['admin/home_banners']               = 'admin/Home_banners/index';
$route['admin/home_banners/create']        = 'admin/Home_banners/create';
$route['admin/home_banners/store']         = 'admin/Home_banners/store';
$route['admin/home_banners/edit/(:num)']   = 'admin/Home_banners/edit/$1';
$route['admin/home_banners/update/(:num)'] = 'admin/Home_banners/update/$1';
$route['admin/home_banners/delete/(:num)'] = 'admin/Home_banners/delete/$1';
$route['admin/home_banners/change_status/(:num)'] = 'admin/Home_banners/change_status/$1';
$route['admin/home_banners/get_banners']   = 'admin/Home_banners/get_banners';

/*
|--------------------------------------------------------------------------
| Offers
|--------------------------------------------------------------------------
*/
$route['admin/offers']               = 'admin/Offers/index';
$route['admin/offers/create']        = 'admin/Offers/create';
$route['admin/offers/store']         = 'admin/Offers/store';
$route['admin/offers/edit/(:num)']   = 'admin/Offers/edit/$1';
$route['admin/offers/update/(:num)'] = 'admin/Offers/update/$1';
$route['admin/offers/delete/(:num)'] = 'admin/Offers/delete/$1';
$route['admin/offers/change_status/(:num)'] = 'admin/Offers/change_status/$1';
$route['admin/offers/toggle_featured/(:num)'] = 'admin/Offers/toggle_featured/$1';
$route['admin/offers/get_offers']    = 'admin/Offers/get_offers';

/*
|--------------------------------------------------------------------------
| Distributors Admin Routes
|--------------------------------------------------------------------------
*/
$route['admin/distributors'] = 'admin/Distributors/index';
$route['admin/distributors/view/(:num)'] = 'admin/Distributors/view/$1';
$route['admin/distributors/update_status/(:num)'] = 'admin/Distributors/update_status/$1';
$route['admin/distributors/delete/(:num)'] = 'admin/Distributors/delete/$1';
$route['admin/distributors/get_distributors'] = 'admin/Distributors/get_distributors';

/*
|--------------------------------------------------------------------------
| Manufacturers Admin Routes
|--------------------------------------------------------------------------
*/
$route['admin/manufacturers'] = 'admin/Manufacturers/index';
$route['admin/manufacturers/view/(:num)'] = 'admin/Manufacturers/view/$1';
$route['admin/manufacturers/update_status/(:num)'] = 'admin/Manufacturers/update_status/$1';
$route['admin/manufacturers/delete/(:num)'] = 'admin/Manufacturers/delete/$1';
$route['admin/manufacturers/get_manufacturers'] = 'admin/Manufacturers/get_manufacturers';

/*
|--------------------------------------------------------------------------
| Partners Admin Routes
|--------------------------------------------------------------------------
*/
$route['admin/partners'] = 'admin/Partners/index';
$route['admin/partners/view/(:num)'] = 'admin/Partners/view/$1';
$route['admin/partners/update_status/(:num)'] = 'admin/Partners/update_status/$1';
$route['admin/partners/update_investment/(:num)'] = 'admin/Partners/update_investment/$1';
$route['admin/partners/update_agreement/(:num)'] = 'admin/Partners/update_agreement/$1';
$route['admin/partners/delete/(:num)'] = 'admin/Partners/delete/$1';
$route['admin/partners/get_partners'] = 'admin/Partners/get_partners';
$route['admin/partners/add_payment/(:num)'] = 'admin/Partners/add_payment/$1';
$route['admin/partners/add_profit/(:num)'] = 'admin/Partners/add_profit/$1';

/*
|--------------------------------------------------------------------------
| Damage / Refund Request Admin Routes
|--------------------------------------------------------------------------
*/
$route['admin/damage_refund']                   = 'admin/Damage_refund/index';
$route['admin/damage_refund/get_requests']      = 'admin/Damage_refund/get_requests';
$route['admin/damage_refund/view/(:num)']       = 'admin/Damage_refund/view/$1';
$route['admin/damage_refund/update_status/(:num)'] = 'admin/Damage_refund/update_status/$1';
$route['admin/damage_refund/delete/(:num)']     = 'admin/Damage_refund/delete/$1';

/* ==========================================================================
|   API ROUTES
========================================================================== */

$route['api/register_user'] = 'api/register_user';
$route['api/send_otp']    = 'api/send_otp';
$route['api/verify_otp']  = 'api/verify_otp';
$route['api/logout'] = 'api/logout_user';
$route['api/logout_user'] = 'api/logout_user';
$route['api/get_my_profile']                  = 'api/get_my_profile';
$route['api/update_my_profile']               = 'api/update_my_profile';
$route['api/get_category_list']               = 'api/get_category_list';
$route['api/get_category_detail/(:num)']      = 'api/get_category_detail/$1';
$route['api/get_products_by_category/(:num)'] = 'api/get_products_by_category/$1';
$route['api/get_product_list']                = 'api/get_product_list';
$route['api/get_product_detail/(:num)']       = 'api/get_product_detail/$1';
$route['api/add_to_cart']                     = 'api/add_to_cart';
$route['api/get_cart']                        = 'api/get_cart';
$route['api/update_cart_quantity']            = 'api/update_cart_quantity';
$route['api/remove_from_cart']                = 'api/remove_from_cart';
$route['api/clear_cart']                      = 'api/clear_cart';
$route['api/get_addresses']                   = 'api/get_addresses';
$route['api/save_address']                    = 'api/save_address';
$route['api/update_address']                  = 'api/update_address';
$route['api/delete_address']                  = 'api/delete_address';
$route['api/delete_account']                  = 'api/delete_account';
$route['api/privacy_policy']                  = 'api/privacy_policy';
$route['api/terms_conditions']                = 'api/terms_conditions';
$route['api/terms_condition']                 = 'api/terms_conditions';
$route['api/refund_policy']                   = 'api/refund_policy';
$route['api/refund_policies']                 = 'api/refund_policy';
$route['api/help_support']                    = 'api/help_support';
$route['api/place_order']                    = 'api/place_order';
$route['api/verify_order_payment']           = 'api/verify_order_payment';
$route['api/get_orders']                     = 'api/get_orders';
$route['api/get_order_details/(:num)']       = 'api/get_order_details/$1';
$route['api/cancel_order']                   = 'api/cancel_order';
$route['api/delete_order']                   = 'api/delete_order';
$route['api/check_delivery_charge']          = 'api/check_delivery_charge';
$route['api/get_home_data']                  = 'api/get_home_data';
$route['api/get_home_data_no_auth']          = 'api/get_home_data_no_auth';
$route['api/get_category_list_no_auth']      = 'api/get_category_list_no_auth';
$route['api/get_category_detail_no_auth/(:num)'] = 'api/get_category_detail_no_auth/$1';
$route['api/get_products_by_category_no_auth/(:num)'] = 'api/get_products_by_category_no_auth/$1';
$route['api/get_product_list_no_auth']       = 'api/get_product_list_no_auth';
$route['api/get_product_detail_no_auth/(:num)'] = 'api/get_product_detail_no_auth/$1';
$route['api/get_cart_no_auth']               = 'api/get_cart_no_auth';
$route['api/add_to_cart_no_auth']            = 'api/add_to_cart_no_auth';
$route['api/update_cart_quantity_no_auth']   = 'api/update_cart_quantity_no_auth';
$route['api/remove_from_cart_no_auth']       = 'api/remove_from_cart_no_auth';
$route['api/clear_cart_no_auth']             = 'api/clear_cart_no_auth';
$route['api/track_order']          = 'api/track_order';
$route['live_status_webhook']          = 'api/shiprocket_webhook';
$route['api/distributor']                  = 'api/distributor';
$route['api/get_distributor']              = 'api/get_distributor';
$route['api/manufacturer']                  = 'api/manufacturer';
$route['api/get_manufacturer']              = 'api/get_manufacturer';
$route['api/partners']['post']             = 'api/partners';
$route['api/partners']['get']              = 'api/get_partner';
$route['api/get_partner']                  = 'api/get_partner';

// Damage / Refund Request API Routes
$route['api/get_damage_refund']['get']  = 'api/get_damage_refund_requests';
$route['api/damage_refund']['post'] = 'api/create_damage_refund_request';
