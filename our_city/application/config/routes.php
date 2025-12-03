<?php
defined('BASEPATH') OR exit('No direct script access allowed');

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
$route['default_controller'] = 'auth';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['logout'] = 'Dashboard/logout';

//projects
$route['projects'] = 'Project';
$route['staff'] = 'Staff';
$route['staff-detail/(:num)'] = 'Staff/detail';


// User
$route['user'] = 'User';
$route['user-detail/(:num)'] = 'User/detail';


// membership
$route['membership'] = 'Membership';
$route['membership-detail/(:num)'] = 'Membership/detail';

$route['inquiry'] = 'Inquiry';
$route['inquiry-detail/(:num)'] = 'Inquiry/detail';
$route['booking'] = 'Booking';
$route['booking-detail/(:num)'] = 'Booking/detail';
$route['reporting'] = 'Reporting';
$route['notification'] = 'Notification';
$route['change-password'] = 'Auth/change_pass/';

//masters
$route['news-category'] = 'Master/news_category';
$route['news-language'] = 'Master/news_language';
$route['news-city'] = 'Master/news_city';
$route['news-reaction'] = 'Master/news_reaction';

$route['event-category'] = 'Master/event_category';

//News
$route['news'] = 'News';

//Events
$route['events'] = 'Events';
$route['event-organizer'] = 'Events/eventOrganizer';

//coupons
$route['coupon-vendor'] = 'Coupon/coupon_vendor';
$route['coupon-vendor-detail/(:num)'] = 'Coupon/couponVendorDetail';
$route['coupons'] = 'Coupon/coupon';

//Advertiser
$route['advertiser'] = 'Advertiser';
$route['advertiser-detail/(:num)'] = 'Advertiser/advertiserDetail';

//Advertisement
$route['advertisement-slot'] = 'Advertisement/advertisement_slot';
$route['advertisement'] = 'Advertisement/advertisement';



// site page
$route['terms-condition'] = 'Site';
$route['privacy-policy'] = 'Site/privacyindex';
$route['contactus'] = 'Site/contactindex';