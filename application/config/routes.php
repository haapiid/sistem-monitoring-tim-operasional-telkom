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
$route['default_controller'] = 'auth/index';
$route['analisis'] = 'analisis/index';
$route['teknisi'] = 'teknisi/index';
$route['teknisi/tambah'] = 'teknisi/tambah';
$route['teknisi/delete/(:any)'] = 'teknisi/delete/$1';
$route['teknisi/update'] = 'teknisi/update';
$route['teknisi/upload_csv'] = 'teknisi/upload_csv';
$route['jadwal/upload_csv'] = 'jadwal/upload_csv';
$route['order/upload_csv'] = 'order/upload_csv';
$route['sektor/delete/(:any)'] = 'sektor/delete/$1';
$route['sector/get_sector'] = 'sector/get_sector_by_id';
$route['seqclose/upload_csv'] = 'seqclose/upload_csv';
$route['seqclose'] = 'seqclose/index';
$route['seqclose/delete/(:any)'] = 'seqclose/delete/$1';
$route['jadwal'] = 'jadwal/index';
$route['order'] = 'order/index';
$route['jadwal/delete/(:any)'] = 'jadwal/delete/$1';
$route['jadwal/get_jadwal'] = 'jadwal/get_jadwal';
$route['jadwal/tambah_jadwal'] = 'jadwal/tambah_jadwal';
$route['jadwal/update_jadwal'] = 'jadwal/update';
$route['seqclose/update'] = 'seqclose/update';
$route['sector/get_sector_by_id'] = 'sector/get_sector_by_id';
$route['sector/update_sector'] = 'sector/update_sector';
$route['order/update/(:any)'] = 'order/update/$1';
$route['monthly'] = 'monthly/index';
$route['uslis'] = 'uslis/index';
$route['uslis/upload_csv'] = 'uslis/upload_csv';
$route['uslis/get_sto'] = 'uslis/get_sto_by_id';
$route['uslis/update'] = 'uslis/update_sto';
$route['uslis/delete/(:any)'] = 'uslis/delete/$1';
$route['semesta'] = 'semesta/index';
$route['semesta/upload_csv'] = 'semesta/upload_csv';
$route['semesta/delete/(:any)'] = 'semesta/delete/$1';
$route['semesta/update'] = 'semesta/update';
$route['cp'] = 'cp/index';
$route['cp/update'] = 'cp/update';
$route['cp/delete/(:any)'] = 'cp/delete/$1';
$route['cp/upload_csv'] = 'cp/upload_csv';
$route['saldo'] = 'saldo/index';
$route['saldo/upload_csv'] = 'saldo/upload_csv';
$route['saldo/delete/(:any)'] = 'saldo/delete/$1';
$route['saldo/update'] = 'saldo/update';
$route['tsel'] = 'tsel/index';
$route['tsel/upload_csv'] = 'tsel/upload_csv';
$route['tsel/delete/(:any)'] = 'tsel/delete/$1';
$route['tsel/update'] = 'tsel/update';
$route['ibooster'] = 'ibooster/index';
$route['ibooster/upload_csv'] = 'ibooster/upload_csv';
$route['ibooster/delete/(:any)'] = 'ibooster/delete/$1';
$route['ibooster/update'] = 'ibooster/update';
$route['global'] = 'globalus/index';
$route['usdaily'] = 'usdaily/index';
$route['update-status'] = 'globalus/update_status';
$route['404_override'] = '';
$route['cp'] = 'cp';
$route['translate_uri_dashes'] = FALSE;
