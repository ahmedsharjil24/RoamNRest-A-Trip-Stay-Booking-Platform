<?php
// CONTROLLER: booking money flow = pay for a booking, admin payment list/refund.

class PaymentController
{
    private $payment;
    private $booking;

    public function __construct()
    {
        $this->payment = new Payment();
        $this->booking = new Booking();
    }

    private function ownBooking($id)
    {
        foreach ($this->booking->forUser($_SESSION['user_id']) as $b) {
            if ((int)$b['booking_id'] === (int)$id) return $b;
        }
        return null;
    }

    public function showPay()
    {
        requireUser('Please log in to pay for your booking.');
        $booking = $this->ownBooking((int)($_GET['booking_id'] ?? 0));
        if (!$booking) {
            setFlash('error', 'That booking was not found.');
            redirect('dashboard');
        }
        view('pay_booking', [
            'title' => 'Pay for booking', 'page' => 'dashboard',
            'booking' => $booking,
            'payment' => $this->payment->forBooking($booking['booking_id']),
            'error' => getFlash('error'), 'success' => getFlash('success'),
            'csrf' => csrfToken('payment_csrf'),
        ]);
    }

    public function pay()
    {
        requireUser('Please log in to pay for your booking.');
        $id = (int)($_POST['booking_id'] ?? 0);
        if (!csrfValid('payment_csrf')) {
            setFlash('error', 'Your form session expired. Please try again.');
            redirect('pay_booking', '&booking_id=' . $id);
        }
        $booking = $this->ownBooking($id);
        if (!$booking) {
            setFlash('error', 'That booking was not found.');
            redirect('dashboard');
        }
        $error = $this->payment->pay($booking, $_POST['method'] ?? '');
        if ($error !== null) {
            setFlash('error', $error);
            redirect('pay_booking', '&booking_id=' . $id);
        }
        setFlash('success', 'Payment successful for booking #' . $id . '.');
        redirect('pay_booking', '&booking_id=' . $id);
    }

    // ---------- ADMIN ----------

    public function adminPayments()
    {
        requireAdmin();
        view('admin/payments', [
            'title' => 'Payment Management',
            'payments' => $this->payment->all(),
            'totals' => $this->payment->totals(),
            'csrf' => csrfToken('admin_csrf'),
        ]);
    }

    public function adminRefund()
    {
        requireAdmin();
        if (!csrfValid('admin_csrf')) {
            setFlash('error', 'Invalid request token. Refresh the page and try again.');
            redirect('admin_payments');
        }
        $id = filter_input(INPUT_POST, 'payment_id', FILTER_VALIDATE_INT);
        if ($id && $this->payment->refund($id)) {
            setFlash('message', 'Refund recorded for payment #' . $id . '.');
        } else {
            setFlash('error', 'This payment could not be refunded.');
        }
        redirect('admin_payments');
    }
}
