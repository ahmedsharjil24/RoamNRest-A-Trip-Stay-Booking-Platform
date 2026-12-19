<?php
// CONTROLLER: customer bookings = book a ticket, reserve a hotel,
// see "My dashboard", cancel a booking.

class BookingController
{
    private $booking;

    public function __construct()
    {
        $this->booking = new Booking();
    }

    // ---------- DASHBOARD ----------

    public function dashboard()
    {
        $loggedIn = !empty($_SESSION['user_id']);

        view('dashboard', [
            'title'    => 'Dashboard',
            'page'     => 'dashboard',
            'loggedIn' => $loggedIn,
            'name'     => $_SESSION['user_name'] ?? '',
            'stats'    => $loggedIn ? $this->booking->statsForUser($_SESSION['user_id']) : ['total' => 0, 'upcoming' => 0, 'hotels' => 0],
            'bookings' => $loggedIn ? $this->booking->forUser($_SESSION['user_id']) : [],
            'payments' => $loggedIn ? $this->paymentMap($_SESSION['user_id']) : [],
            'success'  => getFlash('success'),
            'error'    => getFlash('error'),
            'csrf'     => csrfToken('booking_csrf'),
        ]);
    }

    // booking_id => payment row, for the Payment column on the dashboard
    private function paymentMap($userId)
    {
        $map = [];
        $payment = new Payment();
        foreach ($this->booking->forUser($userId) as $b) {
            $p = $payment->forBooking($b['booking_id']);
            if ($p) $map[(int)$b['booking_id']] = $p;
        }
        return $map;
    }

    public function cancel()
    {
        requireUser('Please log in first.');

        if (!csrfValid('booking_csrf')) {
            setFlash('error', 'Your form session expired. Please try again.');
            redirect('dashboard');
        }

        $id = filter_input(INPUT_POST, 'booking_id', FILTER_VALIDATE_INT);
        if ($id && $this->booking->cancel($id, $_SESSION['user_id'])) {
            setFlash('success', 'Booking #' . $id . ' was cancelled.');
        } else {
            setFlash('error', 'This booking could not be cancelled.');
        }
        redirect('dashboard');
    }

    // ---------- BOOK A TICKET ----------

    public function showTripForm()
    {
        requireUser('Please log in to book a ticket.');

        $trip = (new Trip())->findPublic((int)($_GET['id'] ?? 0));
        if (!$trip) {
            setFlash('error', 'That trip was not found.');
            redirect('dashboard');
        }

        $date = isValidDate($_GET['date'] ?? '') ? $_GET['date'] : '';

        // Free seats on the chosen date (null until a date is chosen)
        $available = null;
        if ($date !== '') {
            $available = max(0, (int)$trip['total_seats'] - (new Trip())->bookedSeats($trip['trip_id'], $date));
        }

        view('book_trip', [
            'title' => 'Book ticket',
            'page'  => 'transport',
            'trip'  => $trip,
            'date'  => $date,
            'available' => $available,
            'error' => getFlash('error'),
            'csrf'  => csrfToken('booking_csrf'),
        ]);
    }

    // AJAX: free seats of one trip on one date, answered as JSON.
    // The booking page calls it when the customer picks a date.
    public function tripSeats()
    {
        if (empty($_SESSION['user_id'])) {
            jsonResponse(['ok' => false, 'error' => 'Please log in first.'], 401);
        }

        $trip = (new Trip())->findPublic((int)($_GET['id'] ?? 0));
        if (!$trip) {
            jsonResponse(['ok' => false, 'error' => 'That trip was not found.'], 404);
        }

        $date = $_GET['date'] ?? '';
        if (!isValidDate($date) || $date < date('Y-m-d')) {
            jsonResponse(['ok' => false, 'error' => 'Please choose a travel date that is today or later.'], 422);
        }

        $total  = (int)$trip['total_seats'];
        $booked = (new Trip())->bookedSeats($trip['trip_id'], $date);
        jsonResponse(['ok' => true, 'date' => $date, 'total' => $total, 'booked' => $booked, 'available' => max(0, $total - $booked)]);
    }

    public function bookTrip()
    {
        requireUser('Please log in to book a ticket.');

        $tripId = (int)($_POST['trip_id'] ?? 0);

        if (!csrfValid('booking_csrf')) {
            setFlash('error', 'Your form session expired. Please try again.');
            redirect('book_trip', '&id=' . $tripId);
        }

        $trip = (new Trip())->findPublic($tripId);
        if (!$trip) {
            setFlash('error', 'That trip was not found.');
            redirect('dashboard');
        }

        $result = $this->booking->bookTrip(
            $_SESSION['user_id'], $trip,
            trim($_POST['travel_date'] ?? ''), (int)($_POST['seats'] ?? 0)
        );

        if (is_string($result)) {
            setFlash('error', $result);
            redirect('book_trip', '&id=' . $tripId . '&date=' . urlencode($_POST['travel_date'] ?? ''));
        }

        setFlash('success', 'Ticket booked successfully: ' . $trip['name'] . '. Please complete payment.');
        redirect('pay_booking', '&booking_id=' . $result);
    }

    // ---------- RESERVE A HOTEL ----------

    public function showHotelForm()
    {
        requireUser('Please log in to reserve a hotel.');

        $hotel = (new Hotel())->findPublic((int)($_GET['id'] ?? 0));
        if (!$hotel) {
            setFlash('error', 'That hotel was not found.');
            redirect('dashboard');
        }

        view('reserve_hotel', [
            'title' => 'Reserve hotel',
            'page'  => 'hotels',
            'hotel' => $hotel,
            'error' => getFlash('error'),
            'csrf'  => csrfToken('booking_csrf'),
        ]);
    }

    public function reserveHotel()
    {
        requireUser('Please log in to reserve a hotel.');

        $hotelId = (int)($_POST['hotel_id'] ?? 0);

        if (!csrfValid('booking_csrf')) {
            setFlash('error', 'Your form session expired. Please try again.');
            redirect('reserve_hotel', '&id=' . $hotelId);
        }

        $hotel = (new Hotel())->findPublic($hotelId);
        if (!$hotel) {
            setFlash('error', 'That hotel was not found.');
            redirect('dashboard');
        }

        $result = $this->booking->reserveHotel(
            $_SESSION['user_id'], $hotel,
            trim($_POST['check_in'] ?? ''), trim($_POST['check_out'] ?? ''), (int)($_POST['rooms'] ?? 0)
        );

        if (is_string($result)) {
            setFlash('error', $result);
            redirect('reserve_hotel', '&id=' . $hotelId);
        }

        setFlash('success', 'Hotel reserved successfully: ' . $hotel['name'] . '. Please complete payment.');
        redirect('pay_booking', '&booking_id=' . $result);
    }
}
