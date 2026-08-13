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

/*
|--------------------------------------------------------------------------
| Public Pages
|--------------------------------------------------------------------------
*/
$route['privacy_policy']   = 'Pages/privacy_policy';
$route['terms_conditions'] = 'Pages/terms_conditions';
$route['terms_condition']  = 'Pages/terms_conditions';
$route['terms_and_conditions'] = 'Pages/terms_conditions';
$route['terms_and_condition']  = 'Pages/terms_conditions';
$route['refund_policy']    = 'Pages/refund_policy';
$route['refund_policies']  = 'Pages/refund_policy';
$route['delete_account']   = 'Pages/delete_account';

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/
$route['admin/login']    = 'Login/login';
$route['admin']          = 'Login/index';
$route['admin/register'] = 'Login/register';
$route['admin/logout']   = 'Login/logout';
$route['admin/profile']  = 'Dashboard/profile';
$route['admin/login/send_login_otp'] = 'Login/send_login_otp';
$route['admin/login/verify_login_otp'] = 'Login/verify_login_otp';
$route['admin/login/send_register_otp'] = 'Login/send_register_otp';
$route['admin/login/verify_register_otp'] = 'Login/verify_register_otp';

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
| Dashboard
|--------------------------------------------------------------------------
*/
$route['admin/dashboard'] = 'Dashboard/index';
$route['retail/admin/dashboard'] = 'retail/Dashboard/index';

/*
|--------------------------------------------------------------------------
| Policy Pages Admin
|--------------------------------------------------------------------------
*/
$route['admin/pages'] = 'Admin_pages/index';
$route['admin/pages/help-support'] = 'Admin_pages/help_support';
$route['admin/pages/help-support/update'] = 'Admin_pages/update_help_support';
$route['admin/pages/edit/(:num)'] = 'Admin_pages/edit/$1';
$route['admin/pages/update/(:num)'] = 'Admin_pages/update/$1';


/*
|--------------------------------------------------------------------------
| Categories
|--------------------------------------------------------------------------
*/
$route['admin/category']               = 'Category/index';
$route['admin/category/add']           = 'Category/add';
$route['admin/category/store']         = 'Category/store';
$route['admin/category/edit/(:num)']   = 'Category/edit/$1';
$route['admin/category/update/(:num)'] = 'Category/update/$1';
$route['admin/category/delete/(:num)'] = 'Category/delete/$1';
$route['admin/category/get_categories'] = 'Category/get_categories';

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
| Products
|--------------------------------------------------------------------------
*/
$route['admin/product']               = 'Product/index';
$route['admin/product/add']           = 'Product/add';
$route['admin/product/store']         = 'Product/store';
$route['admin/product/edit/(:num)']   = 'Product/edit/$1';
$route['admin/product/update/(:num)'] = 'Product/update/$1';
$route['admin/product/delete/(:num)'] = 'Product/delete/$1';
$route['admin/product/ajax_list']      = 'Product/ajax_list';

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
| Orders
|--------------------------------------------------------------------------
*/
$route['admin/order']               = 'Order/index';
$route['admin/orders']              = 'Order/index';
$route['admin/order/view/(:num)']   = 'Order/view/$1';
$route['admin/orders/view/(:num)']  = 'Order/view/$1';
$route['admin/order/print_label/(:num)']   = 'Order/print_label/$1';
$route['admin/order/print_invoice/(:num)'] = 'Order/print_invoice/$1';
$route['admin/orders/print_invoice/(:num)'] = 'Order/print_invoice/$1';
$route['admin/order/invoice/(:num)']       = 'Order/print_invoice/$1';
$route['admin/orders/invoice/(:num)']      = 'Order/print_invoice/$1';
$route['admin/order/delete_order/(:num)']  = 'Order/delete_order/$1';
$route['admin/order/get_orders']           = 'Order/get_orders';
$route['admin/order/mark_local_delivery/(:num)'] = 'Order/mark_local_delivery/$1';
$route['admin/order/update_status/(:num)/(:any)'] = 'Order/update_status/$1/$2';
$route['admin/order/assign_courier/(:num)'] = 'Order/assign_courier/$1';
$route['admin/order/get_couriers/(:num)']   = 'Order/get_couriers/$1';
$route['admin/order/schedule_pickup/(:num)'] = 'Order/schedule_pickup/$1';
$route['admin/order/download_label/(:num)'] = 'Order/download_label/$1';
$route['admin/order/print_local_label/(:num)'] = 'Order/print_local_label/$1';
$route['admin/order/download_invoice/(:num)'] = 'Order/download_invoice/$1';
$route['admin/orders/download_invoice/(:num)'] = 'Order/download_invoice/$1';
$route['admin/order/refresh_tracking/(:num)'] = 'Order/refresh_tracking/$1';

/*
|--------------------------------------------------------------------------
| Home Banners
|--------------------------------------------------------------------------
*/
$route['admin/home_banners']               = 'Home_banners/index';
$route['admin/home_banners/create']        = 'Home_banners/create';
$route['admin/home_banners/store']         = 'Home_banners/store';
$route['admin/home_banners/edit/(:num)']   = 'Home_banners/edit/$1';
$route['admin/home_banners/update/(:num)'] = 'Home_banners/update/$1';
$route['admin/home_banners/delete/(:num)'] = 'Home_banners/delete/$1';
$route['admin/home_banners/change_status/(:num)'] = 'Home_banners/change_status/$1';
$route['admin/home_banners/get_banners']   = 'Home_banners/get_banners';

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
| Offers
|--------------------------------------------------------------------------
*/
$route['admin/offers']               = 'Offers/index';
$route['admin/offers/create']        = 'Offers/create';
$route['admin/offers/store']         = 'Offers/store';
$route['admin/offers/edit/(:num)']   = 'Offers/edit/$1';
$route['admin/offers/update/(:num)'] = 'Offers/update/$1';
$route['admin/offers/delete/(:num)'] = 'Offers/delete/$1';
$route['admin/offers/change_status/(:num)'] = 'Offers/change_status/$1';
$route['admin/offers/toggle_featured/(:num)'] = 'Offers/toggle_featured/$1';
$route['admin/offers/get_offers']    = 'Offers/get_offers';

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
| API
|--------------------------------------------------------------------------
*/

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
