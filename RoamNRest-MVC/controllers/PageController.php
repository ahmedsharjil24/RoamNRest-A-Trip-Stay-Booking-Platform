<?php
// CONTROLLER: public pages (transport list, hotel list, help).

class PageController
{
    // The first page people see when they open the site
    public function home()
    {
        view('home', [
            'title'  => 'Home',
            'page'   => 'home',
            'hotels' => array_slice((new Hotel())->all('', true), 0, 3),
        ]);
    }

    public function transport()
    {
        // Search words come from the form (GET)
        $from = trim($_GET['from'] ?? '');
        $to   = trim($_GET['to'] ?? '');
        $date = trim($_GET['date'] ?? '');
        if (!isValidDate($date)) {
            $date = '';
        }

        view('transport', [
            'title' => 'Transport',
            'page'  => 'transport',
            'trips' => (new Trip())->search($from, $to, $date),
            'from'  => $from,
            'to'    => $to,
            'date'  => $date,
        ]);
    }

    public function hotels()
    {
        view('hotels', [
            'title'  => 'Hotels',
            'page'   => 'hotels',
            'hotels' => (new Hotel())->all('', true),
        ]);
    }

    public function help()
    {
        view('help', ['title' => 'Help', 'page' => 'help']);
    }
}
