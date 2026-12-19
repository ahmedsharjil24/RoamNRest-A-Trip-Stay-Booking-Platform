<?php
// CONTROLLER: customer login, register, profile and logout.
// It reads the request, asks the User model to do the work,
// and then loads a View (or redirects).

class UserController
{
    private $user;

    public function __construct()
    {
        $this->user = new User();
    }

    // ---------- LOGIN ----------

    public function showLogin()
    {
        if ($this->user->isLoggedIn()) {
            redirect('dashboard');
        }

        view('login', [
            'title'      => 'Log in',
            'page'       => 'login',
            'error'      => getFlash('error'),
            'success'    => isset($_GET['registered']) ? 'Account created successfully. Please log in.' : '',
            'identifier' => getFlash('identifier', ''),
        ]);
    }

    public function login()
    {
        // 1. Read the form data
        $identifier = trim($_POST['identifier'] ?? '');
        $password   = $_POST['password'] ?? '';

        // 2. Ask the model to check it
        $found = $this->user->checkLogin($identifier, $password);

        // 3. Decide what to do
        if ($found) {
            $this->user->saveSession($found);
            redirect('dashboard');
        }

        setFlash('error', 'Invalid email/phone or password.');
        setFlash('identifier', $identifier);
        redirect('login');
    }

    // ---------- REGISTER ----------

    public function showRegister()
    {
        $emptyForm = ['fullName' => '', 'email' => '', 'phone' => '', 'gender' => '', 'dob' => '', 'nid' => ''];

        view('register', [
            'title' => 'Create account',
            'page'  => 'register',
            'error' => getFlash('error'),
            'old'   => getFlash('old', $emptyForm),
        ]);
    }

    public function register()
    {
        // 1. Read the form data
        $data = [];
        foreach (['fullName', 'email', 'phone', 'gender', 'dob', 'nid'] as $field) {
            $data[$field] = trim($_POST[$field] ?? '');
        }
        $data['email'] = strtolower($data['email']);
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm'] ?? '';

        // 2. Ask the model to check and save it
        $error = $this->user->validate($data, $password, $confirm);
        if ($error === null) {
            $error = $this->user->create($data, $password);
        }

        // 3. Decide what to do
        if ($error === null) {
            redirect('login', '&registered=1');
        }

        setFlash('error', $error);
        setFlash('old', $data);
        redirect('register');
    }

    // ---------- PROFILE / LOGOUT ----------

    public function profile()
    {
        $currentUser = null;
        if ($this->user->isLoggedIn()) {
            $currentUser = $this->user->findById($_SESSION['user_id']);
        }

        view('profile', [
            'title'       => 'Profile',
            'page'        => 'profile',
            'currentUser' => $currentUser,
            'success'     => getFlash('success'),
        ]);
    }

    public function logout()
    {
        $this->user->logout();
        redirect('login');
    }

    // ---------- EDIT PROFILE ----------

    public function showEditProfile()
    {
        requireUser('Please log in to edit your profile.');

        $current = $this->user->findById($_SESSION['user_id']);
        $old = getFlash('old', null);

        view('profile_edit', [
            'title'    => 'Edit profile',
            'page'     => 'profile',
            'form'     => $old ?: [
                'fullName' => $current['full_name'], 'email' => $current['email'], 'phone' => $current['phone'],
                'gender'   => $current['gender'],    'dob'   => $current['dob'],
            ],
            'nid'      => $current['nid'],
            'error'    => getFlash('error'),
            'pwError'  => getFlash('pw_error'),
            'success'  => getFlash('success'),
            'csrf'     => csrfToken('profile_csrf'),
        ]);
    }

    public function updateProfile()
    {
        requireUser('Please log in to edit your profile.');

        if (!csrfValid('profile_csrf')) {
            setFlash('error', 'Your form session expired. Please try again.');
            redirect('profile_edit');
        }

        $data = [];
        foreach (['fullName', 'email', 'phone', 'gender', 'dob'] as $field) {
            $data[$field] = trim($_POST[$field] ?? '');
        }
        $data['email'] = strtolower($data['email']);

        $error = $this->user->validateProfile($data);
        if ($error === null) {
            $error = $this->user->updateProfile($_SESSION['user_id'], $data);
        }

        if ($error === null) {
            setFlash('success', 'Profile updated successfully.');
            redirect('profile');
        }

        setFlash('error', $error);
        setFlash('old', $data);
        redirect('profile_edit');
    }

    public function changePassword()
    {
        requireUser('Please log in to change your password.');

        if (!csrfValid('profile_csrf')) {
            setFlash('pw_error', 'Your form session expired. Please try again.');
            redirect('profile_edit');
        }

        $error = $this->user->changePassword(
            $_SESSION['user_id'],
            $_POST['current_password'] ?? '', $_POST['new_password'] ?? '', $_POST['confirm_password'] ?? ''
        );

        if ($error === null) {
            setFlash('success', 'Password changed successfully.');
            redirect('profile');
        }

        setFlash('pw_error', $error);
        redirect('profile_edit');
    }
}
