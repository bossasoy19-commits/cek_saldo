<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->group('auth', function ($routes) {
    $controller = 'auth_saldo\auth';
    $routes->get('/', $controller . '::index');

    // Menerima parameter $form di URL, contoh: /login atau /login/welcome
    // $routes->get('(:segment)?', $controller . '::index/$1');
    $routes->get('registers', $controller . '::registers');
    $routes->get('guest', $controller . '::index/guest');
    $routes->get('setup', $controller . '::setup');
    $routes->get('add_room', $controller . '::add_room');
    $routes->get('login', $controller . '::login');
    $routes->get('logout', $controller . '::logout');
    $routes->get('send_wa', $controller . '::send_wa');
    $routes->get('test_momor_wa/(:segment)', $controller . '::test_momor_wa/$1');
    $routes->post('save', $controller . '::save');
    $routes->post('save_first_time', $controller . '::save_first_time', ['filter' => 'auth']);
    $routes->post('save_first_time/(:segment)', $controller . '::save_first_time/$1', ['filter' => 'auth']);
    $routes->post('proccess', $controller . '::proccess'); // /login/proccess
    $routes->get('autocomplete', $controller . '::autocomplete');
});


// $routes->get('/', 'Dashboard::index', ['filter' => 'auth']);   
$routes->get('/', 'home\home::index', ['filter' => 'auth']);
$routes->get('/dashboard', 'home\home::index', ['filter' => 'auth']);
$routes->get('logout', 'auth_saldo\Auth::logout');
$routes->get('history', 'transaction\transaction::history');
$routes->get('login', 'auth_saldo\Auth::login');
$routes->get('setup', 'auth_saldo\Auth::setup');
$routes->get('403', 'auth_saldo\Auth::akses_ditolak');
$routes->get('add_room', 'auth_saldo\Auth::add_room');
$routes->post('webhook/fonnte-status', 'Webhook::fonnteStatus');
$routes->get(
    'webhook/fonnte-status',
    'Webhook::fonnteStatus'
);

$routes->get('adminLTE', 'adminLTE::index', ['filter' => 'auth']);
// $routes->get('adminLTE', 'adminLTE::index');

// ['filter' => 'auth']


$routes->group('home', ['filter' => 'auth'], function ($routes) {
    $controller = 'home\home';
    $routes->get('/', $controller . '::index');
    $routes->get('switch_room/(:segment)', $controller . '::switch_room/$1');
    $routes->get('switch_room/(:segment)/(:segment)', $controller . '::switch_room/$1/$2');
});
$routes->group('account', ['filter' => 'auth'], function ($routes) {
    $controller = 'coa\account';
    $routes->get('/', $controller . '::index');        // /login
    $routes->get('formulir/(:segment)', $controller . '::formulir/$1', ['filter' => 'role:owner,editor']);
    $routes->post('save_akun/(:segment)', $controller . '::save_akun/$1', ['filter' => 'role:owner,editor']);
    $routes->delete('delete', $controller . '::delete', ['filter' => 'role:owner,editor']);
});
$routes->group('transaction', ['filter' => 'auth'], function ($routes) {
    $controller = 'transaction\transaction';
    $routes->get('/', $controller . '::index');
    $routes->get('form/(:segment)', $controller . '::form/$1', ['filter' => 'role:owner,editor']);
    $routes->post('save/(:segment)', $controller . '::save/$1', ['filter' => 'role:owner,editor']);
    $routes->get('history', $controller . '::history');
    $routes->get('loadMore', $controller . '::loadMore');
    $routes->get('detail', $controller . '::detail');
    $routes->delete('delete_transaksi', $controller . '::delete_transaksi', ['filter' => 'role:owner,editor']);
});
$routes->group('report', ['filter' => 'auth'], function ($routes) {
    $controller = 'report\report';
    $routes->get('/', $controller . '::index');
    $routes->get('pemasukan', $controller . '::pemasukan');
    $routes->get('arus_kas', $controller . '::arus_kas');
    $routes->get('data', $controller . '::data');
});
$routes->group('room', ['filter' => 'auth'], function ($routes) {
    $controller = 'room\room';
    rout($routes, $controller);
    $routes->get('recycle_bin', $controller . '::recycle_bin');
    $routes->get('member', $controller . '::member');
    $routes->delete('hapus_selamanya', $controller . '::hapus_selamanya');
    $routes->delete('restore', $controller . '::restore');
    $routes->delete('member_delete', $controller . '::member_delete');
    $routes->put('update_room', $controller . '::update_room');
    $routes->put('switch_access', $controller . '::switch_access');
    $routes->put('role_update', $controller . '::role_update');
    $routes->post('add_member', $controller . '::add_member');
});

// $routes->group('user', ['filter' => 'auth'], function ($routes) {
//     $controller = 'sistem_utility\user';
//     rout($routes,  $controller);
//     $routes->get('profile_form', $controller . '::profile_form');
//     $routes->get('profile_form/(:segment)', $controller . '::profile_form/$1');
//     $routes->get('get_data_profile/(:segment)', $controller . '::get_data_profile/$1');
//     $routes->get('form_reset_password/(:segment)', $controller . '::form_reset_password/$1');
//     $routes->get('akses_cabang/(:segment)', $controller . '::akses_cabang/$1');
//     $routes->get('form_reset_password_profile', $controller . '::form_reset_password_profile');
//     $routes->post('save_profile', $controller . '::save_profile');
//     $routes->post('simpan_gambar/(:segment)', $controller . '::simpan_gambar/$1');
//     $routes->put('update_password/', $controller . '::update_password');
//     $routes->get('save_akses_cabang/', $controller . '::save_akses_cabang');
// });
// $routes->group('ugroup', ['filter' => 'auth'], function ($routes) {
//     $controller = 'sistem_utility\ugroup';
//     rout($routes,  $controller);
// });
// $routes->group('cabang', ['filter' => 'auth'], function ($routes) {
//     $controller = 'sistem_utility\cabang';
//     rout($routes,  $controller);
// });
