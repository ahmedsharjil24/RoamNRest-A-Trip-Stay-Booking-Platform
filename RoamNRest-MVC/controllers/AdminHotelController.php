<?php
// CONTROLLER: admin adds, edits and deletes hotels.

class AdminHotelController
{
    private $hotel;

    public function __construct()
    {
        $this->hotel = new Hotel();
    }

    // List + the add/edit form (index.php?action=admin_hotels&edit=3 opens the edit form)
    public function index()
    {
        requireAdmin();

        $editing = null;
        if (!empty($_GET['edit'])) {
            $editing = $this->hotel->find((int)$_GET['edit']);
        }

        $search = trim($_GET['q'] ?? '');

        view('admin/hotels', [
            'title'   => 'Hotel Management',
            'hotels'  => $this->hotel->all($search),
            'search'  => $search,
            'editing' => getFlash('old', $editing),   // after an error, keep what the admin typed
        ]);
    }

    // Add a new hotel, or update one if hotel_id is sent
    public function save()
    {
        requireAdmin();

        if (!csrfValid('admin_csrf')) {
            setFlash('error', 'Invalid request token. Refresh the page and try again.');
            redirect('admin_hotels');
        }

        $id   = (int)($_POST['hotel_id'] ?? 0);
        $data = [
            'name'      => trim($_POST['name'] ?? ''),
            'city'      => trim($_POST['city'] ?? ''),
            'area'      => trim($_POST['area'] ?? ''),
            'amenities' => trim($_POST['amenities'] ?? ''),
            'price'     => trim($_POST['price'] ?? ''),
        ];

        $error = $this->hotel->validate($data);
        if ($error !== null) {
            setFlash('error', $error);
            // keep the typed values (same column names the view uses)
            setFlash('old', [
                'hotel_id' => $id, 'name' => $data['name'], 'city' => $data['city'], 'area' => $data['area'],
                'amenities' => $data['amenities'], 'price_per_night' => $data['price'],
            ]);
            redirect('admin_hotels');
        }

        if ($id > 0 && $this->hotel->find($id)) {
            $this->hotel->update($id, $data);
            setFlash('message', 'Hotel updated.');
        } else {
            $this->hotel->create($data);
            setFlash('message', 'Hotel added.');
        }
        redirect('admin_hotels');
    }

    public function delete()
    {
        requireAdmin();

        if (!csrfValid('admin_csrf')) {
            setFlash('error', 'Invalid request token. Refresh the page and try again.');
            redirect('admin_hotels');
        }

        $id = filter_input(INPUT_POST, 'hotel_id', FILTER_VALIDATE_INT);
        if ($id && $this->hotel->delete($id)) {
            setFlash('message', 'Hotel deleted.');
        } else {
            setFlash('error', 'Hotel could not be deleted.');
        }
        redirect('admin_hotels');
    }
}
