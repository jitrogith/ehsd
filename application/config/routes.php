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
|	$route['2025/default_controller'] = '2025/welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['2025/404_override'] = '2025/errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['2025/translate_uri_dashes'] = FALSE;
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

$route['default_controller'] = 'chartdashboard';
$route['404_override'] = 'admin/error404';
$route['translate_uri_dashes'] = FALSE;

// $route["404"] = "admin/error404";


for ($year = 2025; $year <= 2030; $year++) {
    for ($i = 1; $i <= 4; $i++) {
        $route["$year/tenaga/$i"] = "$year/admintenaga$i";
        $route["$year/material/$i"] = "$year/adminmaterial$i";
        $route["$year/alat/$i"] = "$year/adminalat$i";
        $route["$year/itempekerjaan/$i"] = "$year/adminitempekerjaan$i";
        $route["$year/smkk/$i"] = "$year/adminsmkk$i";
        $route["$year/pengujianteknis/$i"] = "$year/adminpengujianteknis$i";
    }
    
    $route["$year"] = "$year/chartdashboard";
    $route["$year/dashboard"] = "$year/chartdashboard";
    $route["$year/auth/login"] = "$year/auth/login";
    $route["$year/auth/logout"] = "$year/auth/logout";
    
    $route["$year/administrator/delete_item_by_name"] = "$year/administrator/delete_item_by_name";
    
    $route["$year/admin/dok_tenaga"] = "$year/admindokumen/tenaga";
    $route["$year/admin/dok_material"] = "$year/admindokumen/material";
    $route["$year/admin/dok_alat"] = "$year/admindokumen/alat";
    $route["$year/admin/dok_itempekerjaan"] = "$year/admindokumen/itempekerjaan";
    $route["$year/admin/dok_smkk"] = "$year/admindokumen/smkk";
    $route["$year/admin/dok_pengujianteknis"] = "$year/admindokumen/pengujianteknis";
    
    $route["$year/admin/periodekontrol"] = "$year/administrator/periodekontrol";
    $route["$year/admin/statusinput"] = "$year/administrator/statusinput";
    $route["$year/admin/log"] = "$year/log";
    $route["$year/admin/user"] = "$year/user";
    $route["$year/administrator/save_periode"] = "$year/administrator/save_periode";
    
    $route["$year/admin/itemtenaga"] = "$year/itemtenaga";
    $route["$year/admin/itemmaterial"] = "$year/itemmaterial";
    $route["$year/admin/itemalat"] = "$year/itemalat";
    $route["$year/admin/itempekerjaan"] = "$year/itempekerjaan";
    $route["$year/admin/itemsmkk"] = "$year/itemsmkk";
    $route["$year/admin/itempengujianteknis"] = "$year/itempengujianteknis";

}
