// Live overview: polls api/operations_summary.php every 10 seconds (AJAX polling, not WebSocket).
(function () {
  'use strict';
  var POLL = 10000, timer = null, fails = 0, stopped = false;
  var $ = function (id) { return document.getElementById(id); };
  function setText(id, v) { var el = $(id); if (el) el.textContent = (v === null || v === undefined) ? '–' : v; }
  function showMsg(m) { var el = $('ov-msg'); if (el) { el.textContent = m || ''; el.hidden = !m; } }
  function money(n) { return '৳' + Number(n).toLocaleString('en-US'); }
  function clearData(msg) {
    ['ov-today', 'ov-dep', 'ov-chk', 'ov-cmp', 'ov-refund', 'ov-updated'].forEach(function (i) { setText(i, '–'); });
    var b = $('ov-recent'); if (b) b.textContent = '';
    showMsg(msg);
  }
  function render(d) {
    setText('ov-today', d.today_bookings); setText('ov-dep', d.departures_24h); setText('ov-chk', d.checkins_24h); setText('ov-cmp', d.open_complaints);
    if (d.refund_due) setText('ov-refund', d.refund_due.count + ' · ' + money(d.refund_due.amount));
    setText('ov-updated', new Date(d.generated_at).toLocaleTimeString());
    var body = $('ov-recent'); if (!body) return;
    body.textContent = '';
    d.recent.forEach(function (r) {
      var tr = document.createElement('tr');
      [r.code, r.traveller, r.details, money(r.amount), r.status + ' / ' + r.payment].forEach(function (t) {
        var td = document.createElement('td'); td.textContent = t; tr.appendChild(td);   // textContent only: no HTML injection
      });
      body.appendChild(tr);
    });
  }
  function schedule(ms) { clearTimeout(timer); timer = setTimeout(tick, ms); }
  function tick() { if (document.hidden) { schedule(POLL); return; } load(); }   // tab hidden: no request
  function load() {
    fetch('api/operations_summary.php', { cache: 'no-store', credentials: 'same-origin' })
      .then(function (r) {
        if (r.status === 401 || r.status === 403) { stopped = true; clearData('Your session ended or your account was blocked. Updates stopped.'); throw 'stop'; }
        if (!r.ok) throw new Error('HTTP ' + r.status);
        return r.json();
      })
      .then(function (d) { fails = 0; showMsg(''); render(d); schedule(POLL); })
      .catch(function (e) {
        if (e === 'stop') return;
        fails++; showMsg('Could not refresh. Retrying…');
        schedule(Math.min(POLL * Math.pow(2, fails), 60000));   // slow down after repeated failures
      });
  }
  document.addEventListener('visibilitychange', function () { if (!document.hidden && !stopped) { clearTimeout(timer); load(); } });
  load();
})();
