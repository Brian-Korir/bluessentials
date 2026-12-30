<?php
/**
 * Route table. The router returns this instance to public/index.php.
 */

/** @var Router $router */
$router = new Router();

/* ------------------------------- Storefront ------------------------------ */
$router->get('/', 'StorefrontController@home');
$router->get('/shop', 'StorefrontController@shop');
$router->get('/product/{slug}', 'StorefrontController@product');
$router->get('/about', 'StorefrontController@about');
$router->get('/contact', 'StorefrontController@contact');
$router->post('/contact', 'StorefrontController@contactSubmit');
$router->get('/faq', 'StorefrontController@faq');
$router->get('/delivery-returns', 'StorefrontController@deliveryReturns');
$router->get('/privacy', 'StorefrontController@privacy');

/* ---------------------------------- Cart --------------------------------- */
$router->get('/cart', 'CartController@index');
$router->post('/cart/add', 'CartController@add');
$router->post('/cart/update', 'CartController@update');
$router->post('/cart/remove', 'CartController@remove');
$router->post('/cart/clear', 'CartController@clear');
$router->post('/cart/undo', 'CartController@undo');

/* -------------------------------- Checkout ------------------------------- */
$router->get('/checkout', 'CheckoutController@index');
$router->post('/checkout', 'CheckoutController@placeOrder');
$router->get('/order/{order}', 'CheckoutController@showOrder');

/* ------------------------------ Admin: auth ------------------------------ */
$router->get('/admin/login', 'AdminAuthController@showLogin');
$router->post('/admin/login', 'AdminAuthController@login');
$router->post('/admin/logout', 'AdminAuthController@logout');

/* ---------------------------- Admin: dashboard --------------------------- */
$router->get('/admin', 'AdminDashboardController@index');

/* ---------------------------- Admin: products ---------------------------- */
$router->get('/admin/products', 'AdminProductController@index');
$router->get('/admin/products/new', 'AdminProductController@create');
$router->post('/admin/products', 'AdminProductController@store');
$router->get('/admin/products/{id}/edit', 'AdminProductController@edit');
$router->post('/admin/products/{id}', 'AdminProductController@update');
$router->post('/admin/products/{id}/delete', 'AdminProductController@destroy');

/* --------------------------- Admin: categories --------------------------- */
$router->get('/admin/categories', 'AdminCategoryController@index');
$router->post('/admin/categories', 'AdminCategoryController@store');
$router->get('/admin/categories/{id}/edit', 'AdminCategoryController@edit');
$router->post('/admin/categories/{id}', 'AdminCategoryController@update');
$router->post('/admin/categories/{id}/delete', 'AdminCategoryController@destroy');

/* ---------------------------- Admin: messages ---------------------------- */
$router->get('/admin/messages', 'AdminMessageController@index');
$router->get('/admin/messages/{id}', 'AdminMessageController@show');
$router->post('/admin/messages/{id}/read', 'AdminMessageController@toggleRead');
$router->post('/admin/messages/{id}/delete', 'AdminMessageController@destroy');

/* ----------------------------- Admin: orders ----------------------------- */
$router->get('/admin/orders', 'AdminOrderController@index');
$router->get('/admin/orders/{id}', 'AdminOrderController@show');
$router->post('/admin/orders/{id}', 'AdminOrderController@update');

/* ---------------------------- Admin: settings ---------------------------- */
$router->get('/admin/settings', 'AdminSettingController@index');
$router->post('/admin/settings', 'AdminSettingController@update');

/* ---------------------------- Admin: account ----------------------------- */
$router->get('/admin/account', 'AdminAccountController@index');
$router->post('/admin/account', 'AdminAccountController@update');

return $router;
