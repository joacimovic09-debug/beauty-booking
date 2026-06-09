
<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="sr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Beauty Booking</title>
  <link rel="stylesheet" href="style.css?v=10">
</head>
<body>

<div class="background"></div>

<div class="app">

  <aside class="sidebar">
    <div class="logo">
      <div class="logo-icon">🌸</div>
      <div>
        <h2>Bloom Beauty</h2>
        <p>Salon lepote</p>
      </div>
    </div>

<div class="side-info">

  <div class="info-item">
    <span>🕘</span>
    <div>
      <h4>Radno vreme</h4>
      <p>Pon - Pet: 09:00 - 19:00</p>
    </div>
  </div>

  <div class="info-item">
    <span>📍</span>
    <div>
      <h4>Adresa</h4>
      <p>Centar grada, Užice</p>
    </div>
  </div>

  <div class="info-item">
    <span>📞</span>
    <div>
      <h4>Telefon</h4>
      <p>060 123 456</p>
    </div>
  </div>

  <div class="info-item">
    <span>⭐</span>
    <div>
      <h4>Zadovoljstvo klijenata</h4>
      <p>98%</p>
    </div>
  </div>

</div>
  </aside>

  <main class="main">

   <header class="topbar">

  <div>
    <p class="eyebrow">ONLINE ZAKAZIVANJE</p>
    <h1>Tvoj beauty termin, zakazan za par sekundi.</h1>
    <p class="subtitle">
      Izaberi uslugu, datum i vreme — sve je jednostavno, brzo i elegantno.
    </p>
  </div>
<div class="auth-links">
  <span class="user-badge">Zdravo, <?php echo $_SESSION["username"]; ?> 🌸</span>
  <a href="logout.php" class="register-link">Odjava</a>
</div>

</header>

    <section class="content-grid">

      <div class="services-panel" id="usluge">
        <h2>Popularne usluge</h2>

        <div class="service active-service" data-service="Nokti">
          <span>💅</span>
          <div>
            <h3>Nokti</h3>
            <p>Gel lak, french, nail art</p>
          </div>
          <b>1800 RSD</b>
        </div>

        <div class="service" data-service="Šminka">
          <span>💄</span>
          <div>
            <h3>Šminka</h3>
            <p>Dnevna, večernja, svečana</p>
          </div>
          <b>2500 RSD</b>
        </div>

        <div class="service" data-service="Trepavice">
          <span>👁️</span>
          <div>
            <h3>Trepavice</h3>
            <p>Nadogradnja i korekcija</p>
          </div>
          <b>2200 RSD</b>
        </div>

        <div class="service" data-service="Obrve">
          <span>✨</span>
          <div>
            <h3>Obrve</h3>
            <p>Laminacija i oblikovanje</p>
          </div>
          <b>1200 RSD</b>
        </div>
      </div>

      <div class="booking-panel" id="zakazivanje">
        <div class="panel-header">
          <div>
            <p>Novi termin</p>
            <h2>Zakaži tretman</h2>
          </div>
          <div class="sparkle">✦</div>
        </div>

        <form onsubmit="return false;">
          <label>Ime klijenta</label>
          <input type="text" id="nameInput" placeholder="Unesi ime">

          <label>Usluga</label>
          <select id="serviceInput">
            <option value="">Izaberi uslugu</option>
            <option>Nokti</option>
            <option>Šminka</option>
            <option>Trepavice</option>
            <option>Obrve</option>
          </select>

          <div class="form-row">
            <div>
              <label>Datum</label>
              <input type="date" id="dateInput">
            </div>

            <div>
              <label>Vreme</label>
              <select id="timeInput">
  <option value="">Izaberi vreme</option>
  <option>09:00</option>
  <option>10:00</option>
  <option>11:00</option>
  <option>12:00</option>
  <option>13:00</option>
  <option>14:00</option>
  <option>15:00</option>
  <option>16:00</option>
  <option>17:00</option>
  <option>18:00</option>
  <option>19:00</option>
</select>
            </div>
          </div>

          <button type="button" id="bookBtn">Potvrdi termin</button>
        </form>
      </div>

      <div class="summary-panel">
        <div class="summary-card big">
          <p>Ukupno termina</p>
          <h2 id="totalAppointments">0</h2>
        </div>

        <div class="summary-card">
          <p>Sledeći termin</p>
          <h3 id="nextAppointment">-</h3>
        </div>

        <div class="quote-card">
          <h3>Lepota počinje negom.</h3>
          <p>Moderan sistem za organizovan i elegantan salon.</p>
        </div>
      </div>

    </section>

    <section class="appointments-section" id="termini">
      <div class="section-title">
        <h2>Zakazani termini</h2>
        <p>Pregled svih trenutno zakazanih tretmana</p>
      </div>

      <div id="appointmentList" class="appointment-list"></div>
    </section>

  </main>

</div>

<script src="script.js"></script>
</body>
</html>