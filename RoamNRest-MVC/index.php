<?php
// FRONT CONTROLLER: every request enters the app through this file.
// Its only job is to decide which controller method should run.
// Example: index.php?action=login

session_start();

require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/config/database.php';

require_once __DIR__ . '/models/User.php';
require_once __DIR__ . '/models/Provider.php';
require_once __DIR__ . '/models/Admin.php';
require_once __DIR__ . '/models/Hotel.php';
require_once __DIR__ . '/models/Trip.php';
require_once __DIR__ . '/models/Booking.php';
require_once __DIR__ . '/models/Payment.php';

require_once __DIR__ . '/controllers/PageController.php';
require_once __DIR__ . '/controllers/UserController.php';
require_once __DIR__ . '/controllers/ProviderController.php';
require_once __DIR__ . '/controllers/BookingController.php';
require_once __DIR__ . '/controllers/PaymentController.php';
require_once __DIR__ . '/controllers/AdminController.php';
require_once __DIR__ . '/controllers/AdminHotelController.php';
require_once __DIR__ . '/controllers/AdminTransportController.php';
require_once __DIR__ . '/controllers/AdminBookingController.php';

// ROUTES: action name => [Controller, method, allowed request method]
// Showing a page = GET. Anything that changes data = POST (a form submit).
$routes = [
    // Public pages
    'home'             => ['PageController', 'home', 'GET'],
    'transport'        => ['PageController', 'transport', 'GET'],
    'hotels'           => ['PageController', 'hotels', 'GET'],
    'help'             => ['PageController', 'help', 'GET'],

    // Bookings (customer must be logged in)
    'dashboard'            => ['BookingController', 'dashboard', 'GET'],
    'book_trip'            => ['BookingController', 'showTripForm', 'GET'],
    'book_trip_submit'     => ['BookingController', 'bookTrip', 'POST'],
    'trip_seats'           => ['BookingController', 'tripSeats', 'GET'],   // AJAX: free seats as JSON
    'reserve_hotel'        => ['BookingController', 'showHotelForm', 'GET'],
    'reserve_hotel_submit' => ['BookingController', 'reserveHotel', 'POST'],
    'cancel_booking'       => ['BookingController', 'cancel', 'POST'],
    'pay_booking'          => ['PaymentController', 'showPay', 'GET'],
    'pay_booking_submit'   => ['PaymentController', 'pay', 'POST'],

    // Customer account
    'login'            => ['UserController', 'showLogin', 'GET'],
    'login_submit'     => ['UserController', 'login', 'POST'],
    'register'         => ['UserController', 'showRegister', 'GET'],
    'register_submit'  => ['UserController', 'register', 'POST'],
    'profile'          => ['UserController', 'profile', 'GET'],
    'profile_edit'     => ['UserController', 'showEditProfile', 'GET'],
    'profile_update'   => ['UserController', 'updateProfile', 'POST'],
    'password_update'  => ['UserController', 'changePassword', 'POST'],
    'logout'           => ['UserController', 'logout', 'GET'],

    // Provider application
    'provider'         => ['ProviderController', 'showForm', 'GET'],
    'provider_submit'  => ['ProviderController', 'apply', 'POST'],

    // Provider account (login + dashboard)
    'provider_login'        => ['ProviderController', 'showLogin', 'GET'],
    'provider_login_submit' => ['ProviderController', 'login', 'POST'],
    'provider_dashboard'    => ['ProviderController', 'dashboard', 'GET'],
    'provider_listing_save'   => ['ProviderController', 'saveListing', 'POST'],
    'provider_listing_delete' => ['ProviderController', 'deleteListing', 'POST'],
    'provider_logout'       => ['ProviderController', 'logout', 'GET'],

    // Admin panel
    'admin_login'           => ['AdminController', 'showLogin', 'GET'],
    'admin_login_submit'    => ['AdminController', 'login', 'POST'],
    'admin_logout'          => ['AdminController', 'logout', 'GET'],
    'admin_dashboard'       => ['AdminController', 'dashboard', 'GET'],
    'admin_users'           => ['AdminController', 'users', 'GET'],
    'admin_providers'       => ['AdminController', 'providers', 'GET'],
    'admin_provider_update' => ['AdminController', 'updateProvider', 'POST'],
    'admin_provider_delete' => ['AdminController', 'deleteProvider', 'POST'],
    'admin_user_delete'     => ['AdminController', 'deleteUser', 'POST'],

    // Admin: hotels, transport, bookings (add / edit / delete)
    'admin_hotels'          => ['AdminHotelController', 'index', 'GET'],
    'admin_hotel_save'      => ['AdminHotelController', 'save', 'POST'],
    'admin_hotel_delete'    => ['AdminHotelController', 'delete', 'POST'],
    'admin_transport'       => ['AdminTransportController', 'index', 'GET'],
    'admin_trip_save'       => ['AdminTransportController', 'save', 'POST'],
    'admin_trip_delete'     => ['AdminTransportController', 'delete', 'POST'],
    'admin_bookings'        => ['AdminBookingController', 'index', 'GET'],
    'admin_booking_status'  => ['AdminBookingController', 'updateStatus', 'POST'],
    'admin_booking_delete'  => ['AdminBookingController', 'delete', 'POST'],
    'admin_payments'        => ['PaymentController', 'adminPayments', 'GET'],
    'admin_payment_refund'  => ['PaymentController', 'adminRefund', 'POST'],
];

// Which action was asked for? The home page is the Home page.
$action = $_GET['action'] ?? 'home';

// Unknown action, or wrong request method -> go to the home page
if (!isset($routes[$action]) || $_SERVER['REQUEST_METHOD'] !== $routes[$action][2]) {
    $action = 'home';
}

[$controllerName, $method] = $routes[$action];
$controller = new $controllerName();
$controller->$method();
