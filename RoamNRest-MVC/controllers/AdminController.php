<?php
// CONTROLLER: the admin panel.
// Every page except login first checks that the admin is logged in.

class AdminController
{
    private $admin;

    public function __construct()
    {
        $this->admin = new Admin();
    }

    // Stop here and go to the login page if the admin is not logged in
    private function requireAdmin()
    {
        if (!$this->admin->isLoggedIn()) {
            redirect('admin_login');
        }
    }

    // ---------- LOGIN / LOGOUT ----------

    public function showLogin()
    {
        if ($this->admin->isLoggedIn()) {
            redirect('admin_dashboard');
        }

        view('admin/login', [
            'title' => 'Admin Login',
            'error' => getFlash('error'),
        ]);
    }

    public function login()
    {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($this->admin->checkLogin($username, $password)) {
            $this->admin->saveSession();
            redirect('admin_dashboard');
        }

        setFlash('error', 'Invalid Admin ID or Password.');
        redirect('admin_login');
    }

    public function logout()
    {
        $this->admin->logout();
        redirect('admin_login');
    }

    // ---------- DASHBOARD ----------

    public function dashboard()
    {
        $this->requireAdmin();

        $providers = new Provider();

        view('admin/dashboard', [
            'title'          => 'Admin Dashboard',
            'adminName'      => $this->admin->name(),
            'totalUsers'     => (new User())->count(),
            'totalProviders' => $providers->count(),
            'pendingCount'   => $providers->countPending(),
            'totalHotels'    => (new Hotel())->count(),
            'totalTrips'     => (new Trip())->count(),
            'totalBookings'  => (new Booking())->count(),
            'paymentTotals'  => (new Payment())->totals(),
        ]);
    }

    // ---------- USERS ----------

    public function users()
    {
        $this->requireAdmin();

        $users = (new User())->all();

        view('admin/users', [
            'title' => 'User Management',
            'users' => $users,
        ]);
    }

    public function deleteUser()
    {
        $this->requireAdmin();

        if (!csrfValid('admin_csrf')) {
            setFlash('error', 'Invalid request token. Refresh the page and try again.');
            redirect('admin_users');
        }

        $id = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
        if ($id && (new User())->delete($id)) {
            setFlash('message', 'User deleted (their bookings were deleted too).');
        } else {
            setFlash('error', 'User could not be deleted.');
        }
        redirect('admin_users');
    }

    // ---------- PROVIDERS (approve / reject) ----------

    public function providers()
    {
        $this->requireAdmin();

        $provider = new Provider();

        // Filter buttons: All / Pending / Approved / Rejected
        $filters = ['All', 'Pending', 'Approved', 'Rejected'];
        $filter  = $_GET['status'] ?? 'All';
        if (!in_array($filter, $filters, true)) {
            $filter = 'All';
        }

        view('admin/providers', [
            'title'        => 'Provider Management',
            'providers'    => $provider->all($filter),
            'pendingCount' => $provider->countPending(),
            'filters'      => $filters,
            'filter'       => $filter,
        ]);
    }

    public function deleteProvider()
    {
        $this->requireAdmin();

        $filter = $_POST['filter'] ?? 'All';
        $back   = '&status=' . urlencode($filter);

        if (!csrfValid('admin_csrf')) {
            setFlash('error', 'Invalid request token. Refresh the page and try again.');
            redirect('admin_providers', $back);
        }

        $id = filter_input(INPUT_POST, 'provider_id', FILTER_VALIDATE_INT);
        if ($id && (new Provider())->delete($id)) {
            setFlash('message', 'Provider deleted (his hotels and trips were removed too).');
        } else {
            setFlash('error', 'Provider could not be deleted.');
        }
        redirect('admin_providers', $back);
    }

    public function updateProvider()
    {
        $this->requireAdmin();

        $filter = $_POST['filter'] ?? 'All';
        $back   = '&status=' . urlencode($filter);

        if (!csrfValid('admin_csrf')) {
            setFlash('error', 'Invalid request token. Refresh the page and try again.');
            redirect('admin_providers', $back);
        }

        $id       = filter_input(INPUT_POST, 'provider_id', FILTER_VALIDATE_INT);
        $decision = $_POST['decision'] ?? '';
        $status   = $decision === 'approve' ? 'Approved' : ($decision === 'reject' ? 'Rejected' : '');

        if (!$id || $status === '') {
            setFlash('error', 'Invalid provider action.');
        } elseif ((new Provider())->updateStatus($id, $status)) {
            setFlash('message', 'Provider application ' . strtolower($status) . ' successfully.');
        } else {
            setFlash('message', 'No provider record was changed.');
        }

        redirect('admin_providers', $back);
    }
}
