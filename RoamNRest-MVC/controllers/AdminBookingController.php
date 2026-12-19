<?php
// CONTROLLER: admin sees all bookings, changes their status, or deletes them.

class AdminBookingController
{
    private $booking;

    public function __construct()
    {
        $this->booking = new Booking();
    }

    public function index()
    {
        requireAdmin();

        view('admin/bookings', [
            'title'    => 'Booking Management',
            'bookings' => $this->booking->all(),
            'statuses' => ['Confirmed', 'Completed', 'Cancelled'],
        ]);
    }

    public function updateStatus()
    {
        requireAdmin();

        if (!csrfValid('admin_csrf')) {
            setFlash('error', 'Invalid request token. Refresh the page and try again.');
            redirect('admin_bookings');
        }

        $id     = filter_input(INPUT_POST, 'booking_id', FILTER_VALIDATE_INT);
        $status = $_POST['status'] ?? '';

        if ($id && in_array($status, ['Confirmed', 'Completed', 'Cancelled'], true)) {
            $this->booking->updateStatus($id, $status);
            setFlash('message', 'Booking #' . $id . ' is now ' . $status . '.');
        } else {
            setFlash('error', 'Invalid booking action.');
        }
        redirect('admin_bookings');
    }

    public function delete()
    {
        requireAdmin();

        if (!csrfValid('admin_csrf')) {
            setFlash('error', 'Invalid request token. Refresh the page and try again.');
            redirect('admin_bookings');
        }

        $id = filter_input(INPUT_POST, 'booking_id', FILTER_VALIDATE_INT);
        if ($id && $this->booking->delete($id)) {
            setFlash('message', 'Booking deleted.');
        } else {
            setFlash('error', 'Booking could not be deleted.');
        }
        redirect('admin_bookings');
    }
}
