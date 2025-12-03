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
$route['default_controller'] = 'Website';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['admin'] = 'Auth';
$route['logout'] = 'Dashboard/logout';

//projects
$route['projects'] = 'Project';

$route['staff-login'] = 'Staff_auth';
$route['staff-change-password'] = 'Staff_auth/change_pass/';

$route['staff'] = 'Staff';
$route['staff-detail/(:num)'] = 'Staff/detail';


// User
$route['user'] = 'User';
$route['user-detail/(:num)'] = 'User/detail';

$route['user-account-delete-reason'] = 'User/account_delete_reason';

// membership
$route['manage-membership'] = 'Membership';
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
$route['author'] = 'Master/author';


$route['author-account-delete-reason'] = 'Master/author_account_delete_reason';

$route['author-login'] = 'Author_auth';
$route['author-change-password'] = 'Author_auth/change_pass/';





//News
$route['news'] = 'News';
$route['imported-news'] = 'News/imported_news';

//Events
$route['events'] = 'Events';
$route['event-organizer'] = 'Events/eventOrganizer';
$route['event-attendee'] = 'Events/eventAttendee';
$route['event-payment'] = 'Events/eventPayment';
$route['scan-event'] = 'Events/scanEvent';

//Article
$route['manage-article'] = 'Article';

//coupons
$route['coupon-vendor'] = 'Coupon/coupon_vendor';
$route['coupon-vendor-detail/(:num)'] = 'Coupon/couponVendorDetail';
$route['coupons'] = 'Coupon';

//Advertiser
$route['advertiser'] = 'Advertiser';
$route['advertiser-detail/(:num)'] = 'Advertiser/advertiserDetail';

//Advertisement
$route['advertisement-slot'] = 'Advertisement/advertisement_slot';
$route['advertisement'] = 'Advertisement';

// site page
$route['manage-terms-condition'] = 'Site';
$route['manage-privacy-policy'] = 'Site/privacyindex';
$route['contactus'] = 'Site/contactindex';

$route['settings'] = 'Settings';


//Website routes


$route['register'] = 'Website/register';
$route['register/(:num)/(:any)'] = 'Website/register';
$route['login'] = 'Website/login';

$route['news-detail/(:num)'] = 'Website/news_detail';
$route['privacy-policy'] = 'Website/privacy_policy';
$route['terms-conditions'] = 'Website/terms_conditions';
$route['contact-us'] = 'Website/contact_us';
$route['news/(:any)/(:num)'] = 'Website/news';
$route['events/(:any)/(:num)'] = 'Website/events';
$route['event-detail/(:num)'] = 'Website/event_detail';

$route['articles/(:any)/(:num)'] = 'Website/articles';
$route['article-detail/(:num)'] = 'Website/article_detail';
//Account
$route['membership'] = 'Website/membership';
$route['user-profile'] = 'Website/userProfile';
$route['user-events'] = 'Website/userEvents';


$route['home/(:num)'] = 'Website';
$route['author-news/(:num)'] = 'Website/authorNews';
