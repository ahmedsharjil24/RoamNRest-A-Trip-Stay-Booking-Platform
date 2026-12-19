<?php view('partials/header', compact('title', 'page')); ?>
  <main class="page help-page">
    <section class="help-hero">
      <p class="eyebrow">Support</p>
      <h1>How can we help?</h1>
      <p class="lead">Quick answers about tickets, hotels, payments and your account.</p>
    </section>

    <section class="help-topics">
      <a class="help-topic" href="index.php?action=transport">
        <span class="help-icon">🚌</span>
        <strong>Book a ticket</strong>
        <small>Bus, train and air</small>
      </a>
      <a class="help-topic" href="index.php?action=hotels">
        <span class="help-icon">🏨</span>
        <strong>Reserve a hotel</strong>
        <small>Search by city</small>
      </a>
      <a class="help-topic" href="index.php?action=dashboard">
        <span class="help-icon">💳</span>
        <strong>Pay &amp; manage</strong>
        <small>Your bookings and payments</small>
      </a>
      <a class="help-topic" href="index.php?action=profile">
        <span class="help-icon">👤</span>
        <strong>My account</strong>
        <small>Profile and details</small>
      </a>
    </section>

    <h2 class="help-heading">Frequently asked questions</h2>
    <div class="faq">
      <details class="card"><summary>How do I book a ticket?</summary><p>Open Transport, pick bus, train or air, then press Book on the trip you want. Choose your date and seats, then complete the payment.</p></details>
      <details class="card"><summary>How do I reserve a hotel?</summary><p>Open Hotels, search by city and press Reserve on a hotel. Choose check-in, check-out and rooms, then complete the payment.</p></details>
      <details class="card"><summary>How do I pay for a booking?</summary><p>After you book, you are taken to the payment page. Choose bKash, Card or Cash and press Pay. If you skip it, use the "Pay now" link next to the booking on your dashboard.</p></details>
      <details class="card"><summary>Can I cancel a booking?</summary><p>Yes. Open your dashboard and press Cancel on a confirmed booking.</p></details>
      <details class="card"><summary>Why do I need my NID to register?</summary><p>We use it to verify passenger identity for tickets.</p></details>
      <details class="card"><summary>How do I become a provider?</summary><p>Use Become a provider, fill in the form, and wait for admin approval. After approval you can log in from Provider login.</p></details>
    </div>

    <section class="card contact help-contact">
      <div>
        <h2 class="form-title">Still need help?</h2>
        <p>Our team is happy to help with bookings, payments and your account.</p>
      </div>
      <a class="help-mail" href="mailto:roamnrestservice24@gmail.com">✉ roamnrestservice24@gmail.com</a>
    </section>
  </main>
<?php view('partials/footer'); ?>
