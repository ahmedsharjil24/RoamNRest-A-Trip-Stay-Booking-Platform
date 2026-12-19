<?php
// CONTROLLER: admin adds, edits and deletes bus / train / air trips.

class AdminTransportController
{
    private $trip;

    public function __construct()
    {
        $this->trip = new Trip();
    }

    // List + the add/edit form (index.php?action=admin_transport&edit=3 opens the edit form)
    public function index()
    {
        requireAdmin();

        $editing = null;
        if (!empty($_GET['edit'])) {
            $editing = $this->trip->find((int)$_GET['edit']);
        }

        $search = trim($_GET['q'] ?? '');
        $mode   = $_GET['mode'] ?? '';
        if (!in_array($mode, ['bus', 'train', 'air'], true)) {
            $mode = '';
        }

        view('admin/transport', [
            'title'   => 'Transport Management',
            'trips'   => $this->trip->all($search, $mode),
            'search'  => $search,
            'mode'    => $mode,
            'editing' => getFlash('old', $editing),
        ]);
    }

    // Add a new trip, or update one if trip_id is sent
    public function save()
    {
        requireAdmin();

        if (!csrfValid('admin_csrf')) {
            setFlash('error', 'Invalid request token. Refresh the page and try again.');
            redirect('admin_transport');
        }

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

        $error = $this->trip->validate($data);
        if ($error !== null) {
            setFlash('error', $error);
            setFlash('old', ['trip_id' => $id] + $data);
            redirect('admin_transport');
        }

        if ($id > 0 && $this->trip->find($id)) {
            $this->trip->update($id, $data);
            setFlash('message', 'Trip updated.');
        } else {
            $this->trip->create($data);
            setFlash('message', 'Trip added.');
        }
        redirect('admin_transport');
    }

    public function delete()
    {
        requireAdmin();

        if (!csrfValid('admin_csrf')) {
            setFlash('error', 'Invalid request token. Refresh the page and try again.');
            redirect('admin_transport');
        }

        $id = filter_input(INPUT_POST, 'trip_id', FILTER_VALIDATE_INT);
        if ($id && $this->trip->delete($id)) {
            setFlash('message', 'Trip deleted.');
        } else {
            setFlash('error', 'Trip could not be deleted.');
        }
        redirect('admin_transport');
    }
}
