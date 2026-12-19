<?php
// CONTROLLER: "Become a service provider" application form.

class ProviderController
{
    private $provider;

    public function __construct()
    {
        $this->provider = new Provider();
    }

    public function showForm()
    {
        view('provider', [
            'title'   => 'Become a service provider',
            'page'    => 'provider',
            'success' => getFlash('success'),
            'error'   => getFlash('error'),
            'old'     => getFlash('old', ['businessName' => '', 'email' => '', 'phone' => '', 'serviceType' => 'Transport']),
            'csrf'    => csrfToken('provider_csrf'),
        ]);
    }

    public function apply()
    {
        // 1. Check the form token
        if (!csrfValid('provider_csrf')) {
            setFlash('error', 'Your form session expired. Please refresh the page and try again.');
            redirect('provider');
        }

        // 2. Read the form data
        $businessName = trim($_POST['businessName'] ?? '');
        $email        = strtolower(trim($_POST['email'] ?? ''));
        $phone        = trim($_POST['phone'] ?? '');
        $password     = $_POST['password'] ?? '';
        $serviceType  = trim($_POST['serviceType'] ?? '');

        // 3. Ask the model to check and save it
        $error = $this->provider->validate($businessName, $email, $phone, $password, $serviceType);
        if ($error === null) {
            $error = $this->provider->create($businessName, $email, $phone, $password, $serviceType);
        }

        // 4. Decide what to do
        if ($error === null) {
            setFlash('success', 'Your provider application has been submitted successfully. It is now waiting for admin approval.');
            unset($_SESSION['provider_csrf']); // new token for the next form
        } else {
            setFlash('error', $error);
            setFlash('old', [
                'businessName' => $businessName,
                'email'        => $email,
                'phone'        => $phone,
                'serviceType'  => $serviceType,
            ]);
        }
        redirect('provider');
    }

    // ---------- PROVIDER LOGIN / DASHBOARD ----------

    public function showLogin()
    {
        if ($this->provider->isLoggedIn()) {
            redirect('provider_dashboard');
        }

        view('provider_login', [
            'title' => 'Provider login',
            'page'  => 'provider_login',
            'error' => getFlash('error'),
            'email' => getFlash('email', ''),
        ]);
    }

    public function login()
    {
        $email    = strtolower(trim($_POST['identifier'] ?? ''));
        $password = $_POST['password'] ?? '';

        $found = $this->provider->checkLogin($email, $password);
        if ($found) {
            $this->provider->saveSession($found);
            redirect('provider_dashboard');
        }

        setFlash('error', 'Invalid email or password.');
        setFlash('email', $email);
        redirect('provider_login');
    }

    // Returns the logged-in provider's row, or sends him to the provider login
    private function requireProvider()
    {
        if (!$this->provider->isLoggedIn()) {
            setFlash('error', 'Please log in as a provider first.');
            redirect('provider_login');
        }

        $me = $this->provider->findById($_SESSION['provider_id']);
        if (!$me) { // account was removed
            $this->provider->logout();
            redirect('provider_login');
        }
        return $me;
    }

    public function dashboard()
    {
        $me       = $this->requireProvider();
        $id       = (int)$me['provider_id'];
        $isHotel  = $me['service_type'] === 'Hotel';
        $approved = $me['status'] === 'Approved';

        new Payment(); // makes sure the payments table exists for the bookings list

        $listings = $isHotel ? (new Hotel())->forProvider($id) : (new Trip())->forProvider($id);
        $bookings = (new Booking())->forProvider($id);

        // Numbers for the cards: active bookings and money already paid by customers
        $active = 0;
        $earned = 0;
        foreach ($bookings as $b) {
            if ($b['status'] !== 'Cancelled') $active++;
            if ($b['payment_status'] === 'Paid') $earned += $b['total'];
        }

        // Edit form (index.php?action=provider_dashboard&edit=3)
        $editing = null;
        if ($approved && !empty($_GET['edit'])) {
            $editing = $isHotel
                ? (new Hotel())->findForProvider((int)$_GET['edit'], $id)
                : (new Trip())->findForProvider((int)$_GET['edit'], $id);
        }

        view('provider_dashboard', [
            'title'    => 'Provider dashboard',
            'page'     => 'provider_dashboard',
            'provider' => $me,
            'isHotel'  => $isHotel,
            'approved' => $approved,
            'listings' => $listings,
            'bookings' => $bookings,
            'stats'    => ['listings' => count($listings), 'bookings' => $active, 'earned' => $earned],
            'editing'  => getFlash('listing_old', $editing),   // after an error, keep what he typed
            'success'  => getFlash('success'),
            'error'    => getFlash('error'),
            'csrf'     => csrfToken('provider_dash_csrf'),
        ]);
    }

    // Add a new hotel / trip, or update one if the id is sent
    public function saveListing()
    {
        $me = $this->requireProvider();
        $providerId = (int)$me['provider_id'];

        if ($me['status'] !== 'Approved') {
            setFlash('error', 'Your account must be approved before you can add listings.');
            redirect('provider_dashboard');
        }
        if (!csrfValid('provider_dash_csrf')) {
            setFlash('error', 'Your form session expired. Please try again.');
            redirect('provider_dashboard');
        }

        if ($me['service_type'] === 'Hotel') {
            $id   = (int)($_POST['hotel_id'] ?? 0);
            $data = [
                'name'      => trim($_POST['name'] ?? ''),
                'city'      => trim($_POST['city'] ?? ''),
                'area'      => trim($_POST['area'] ?? ''),
                'amenities' => trim($_POST['amenities'] ?? ''),
                'price'     => trim($_POST['price'] ?? ''),
            ];
            $model = new Hotel();
            $error = $model->validate($data);
            if ($error !== null) {
                setFlash('error', $error);
                setFlash('listing_old', [
                    'hotel_id' => $id, 'name' => $data['name'], 'city' => $data['city'], 'area' => $data['area'],
                    'amenities' => $data['amenities'], 'price_per_night' => $data['price'],
                ]);
                redirect('provider_dashboard');
            }
            if ($id > 0 && $model->findForProvider($id, $providerId)) {
                $model->updateForProvider($id, $providerId, $data);
                setFlash('success', 'Hotel updated.');
            } else {
                $model->create($data, $providerId);
                setFlash('success', 'Hotel added. Customers can see and reserve it now.');
            }
        } else {
            $id   = (int)($_POST['trip_id'] ?? 0);
            $data = [
                'mode'        => trim($_POST['mode'] ?? ''),
                'name'        => trim($_POST['name'] ?? ''),
                'from_city'   => trim($_POST['from_city'] ?? ''),
                'to_city'     => trim($_POST['to_city'] ?? ''),
                'depart_time' => trim($_POST['depart_time'] ?? ''),
                'arrive_time' => trim($_POST['arrive_time'] ?? ''),
                'price'       => trim($_POST['price'] ?? ''),
                'total_seats' => trim($_POST['total_seats'] ?? ''),
            ];
            if ($data['total_seats'] === '') {
                $data['total_seats'] = (string)Trip::defaultSeats($data['mode']);
            }
            $model = new Trip();
            $error = $model->validate($data);
            if ($error !== null) {
                setFlash('error', $error);
                setFlash('listing_old', ['trip_id' => $id] + $data);
                redirect('provider_dashboard');
            }
            if ($id > 0 && $model->findForProvider($id, $providerId)) {
                $model->updateForProvider($id, $providerId, $data);
                setFlash('success', 'Trip updated.');
            } else {
                $model->create($data, $providerId);
                setFlash('success', 'Trip added. Customers can see and book it now.');
            }
        }
        redirect('provider_dashboard');
    }

    public function deleteListing()
    {
        $me = $this->requireProvider();

        if (!csrfValid('provider_dash_csrf')) {
            setFlash('error', 'Your form session expired. Please try again.');
            redirect('provider_dashboard');
        }

        $providerId = (int)$me['provider_id'];
        if ($me['service_type'] === 'Hotel') {
            $id = filter_input(INPUT_POST, 'hotel_id', FILTER_VALIDATE_INT);
            $ok = $id && (new Hotel())->deleteForProvider($id, $providerId);
        } else {
            $id = filter_input(INPUT_POST, 'trip_id', FILTER_VALIDATE_INT);
            $ok = $id && (new Trip())->deleteForProvider($id, $providerId);
        }

        if ($ok) {
            setFlash('success', 'Listing deleted.');
        } else {
            setFlash('error', 'That listing could not be deleted.');
        }
        redirect('provider_dashboard');
    }

    public function logout()
    {
        $this->provider->logout();
        redirect('home');
    }
}
