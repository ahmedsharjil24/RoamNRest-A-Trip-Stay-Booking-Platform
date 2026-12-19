# RoamNRest – Rakib-এর অংশ (Dashboard, Booking তালিকা, Payment, Support নিয়ম, Live overview)

এই zip-এ Rakib-এর সব কাজ আছে। সঙ্গে অন্যদের অংশের **নকল (STUB)** আছে, যাতে আজই সব চালিয়ে দেখা যায়। পরে ওদের আসল কোড এলে STUB ফাইলগুলো বদলে দিলেই হবে।

## চালানোর নিয়ম (XAMPP)
1. XAMPP Control Panel-এ **Apache** আর **MySQL** Start করো।
2. এই folder-টা `C:\xampp\htdocs\roamnrest\` এ রাখো (ভেতরে আবার `roamnrest` folder হয়ে গেলে ঠিক করো)।
3. `http://localhost/phpmyadmin` খুলে **Import** চাপো, `database/roamnrest_db.sql` বেছে নাও, Go চাপো।
4. Browser-এ `http://localhost/roamnrest/login.php` খোলো, একটা demo account বেছে নাও।
5. Database বদলালে (নতুন SQL এলে) আবার import করো, demo data ফিরে আসবে।

Demo account (password `demo1234`, শুধু demo): admin, provider, traveller, traveller2, pending (login করতে দেয় না)।
STUB login-এ password চেক হয় না, বাটন চাপলেই ঢুকে যায়।

## কোন ফাইল কার
**Rakib-এর (আসল কাজ):**
- `traveller_dashboard.php`, `provider_dashboard.php`, `admin_dashboard.php`
- `admin_bookings.php`, `admin_payments.php`, `support_ticket.php`, `operations.php`
- `model/bookingModel.php`, `paymentModel.php`, `dashboardModel.php`, `supportModel.php`, `overviewModel.php`, `logModel.php`
- `controller/bookingController.php`, `view/bookingTable.php`, `view/pagination.php`
- `assets/js/overview.js`, CSS-এর শেষের অংশ ("Rakib: dashboards...")

**STUB (ওদের কাজের নকল, আসল এলে বদলে দেবে):**
| STUB ফাইল | কার আসল ফাইল |
|---|---|
| `config.php`, `controller/common.php`, `model/dbModel.php` | Sharjil |
| `login.php`, `logout.php`, `index.php` (home: Raiyan) | Sharjil / Raiyan |
| `view/header.php`, `view/footer.php` | Sharjil |
| `admin_providers.php`, `api/operations_summary.php` | Sharjil |
| `database/roamnrest_db.sql` | Arnob |

## Merge-এর সময় যা মিলিয়ে দেখবে
1. **Database:** Arnob-এর table/column নাম Guide-এর Appendix A-র মতো থাকলে কিছু বদলাতে হবে না। না মিললে শুধু `model/` ফোল্ডারের query বদলাবে (pages বদলাতে হয় না)।
2. **Session ও helper নাম:** Sharjil-এর `common.php`-এ এই ফাংশনগুলো থাকতে হবে: `e()`, `redirect()`, `flash($msg,$type)`, `current_user()`, `require_role()`, `csrf_field()`, `check_csrf()`। না থাকলে নাম মিলিয়ে নেবে।
3. **Rakib-এর helper:** `money()`, `badge()`, `pay_badge()`, `page_no()`, `api_json()`, `take_flash()` এখন `controller/common.php`-এর নিচে আছে। আসল `common.php` এলে এগুলো একটা আলাদা ফাইলে (যেমন `controller/helpers.php`) রেখে include করবে।
4. **DB helper:** `db_query/db_rows/db_one` ছাড়াও আমি `db_exec()` (affected rows) ও `db_insert_id()` ব্যবহার করেছি। এই দুটো `dbModel.php`-তে যোগ করে নেবে।
5. **Header:** `view/header.php`-এ `$pageTitle`, `$extraJs` (JS file-এর তালিকা) আর flash message দেখানোর ব্যবস্থা থাকতে হবে। `body`-তে `data-page="dashboard"` লাগে (CSS-এর জন্য)।
6. **Overview API:** JSON key: `today_bookings, departures_24h, checkins_24h, open_complaints, refund_due{count,amount}, recent[], generated_at`। Sharjil আসল API বানালেও `model/overviewModel.php` ডাকলেই হবে।
7. **PHP extension:** `mbstring` লাগে (XAMPP-এ আগে থেকেই চালু)।

## যা যাচাই করা হয়েছে
MariaDB-তে SQL import, model-এর নিয়ম (cancel, payment, refund, support) আর pages/API curl দিয়ে চালিয়ে দেখা হয়েছে: ownership check, CSRF, role guard, XSS escaping, blocked user-এর session বাতিল, duplicate refund/payment reject।
**যাচাই হয়নি:** আসল XAMPP-এ (Windows) চালানো, অন্য সদস্যদের আসল কোডের সঙ্গে merge, mobile layout, দুই browser-এ একসঙ্গে race test (booking তৈরি Arnob-এর অংশ)।

## সীমাবদ্ধতা
- আসল টাকা লেনদেন নেই, admin শুধু হিসাব লেখে (manual ledger)।
- Partial refund নেই, শুধু পুরো amount।
- Overview AJAX polling (WebSocket নয়)।
- চলমান hotel stay "Past" ট্যাবে দেখায় (check-in শুরু হলে)।
