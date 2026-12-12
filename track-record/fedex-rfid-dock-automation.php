<?php
$page_title = 'FedEx $200M RFID Dock Automation';
$page_desc = 'A $200M RFID and real-time location program that tracked every FedEx shipment on the dock automatically, saving $50M a year.';
$page_path = '/track-record/fedex-rfid-dock-automation.php';
$page_image = '/assets/track-record/fedex-rfid-dock-automation-og-light.png';
$active = 'track-record';
$show_cta = false;
require __DIR__ . '/../includes/header.php';
?>
<section class="container page-hero" style="padding-bottom:8px">
    <span class="eyebrow">Innovate &middot; FedEx</span>
    <h1>FedEx $200M RFID Dock Automation</h1>
    <p class="tr-role">Director of IT, FedEx. Program owner for the RFID/RTLS deployment.</p>
  </section>
  <section class="container" style="display:block"><div class="tr-case">
    <img class="tr-hero" src="/assets/track-record/fedex-rfid-dock-automation-light.webp" width="1000" height="750" alt="FedEx RFID and RTLS dock automation flow: RFID tag on freight, dock readers, RTLS platform, shipment management system, dock supervisor view. $50M saved annually.">
    <h2>Problem</h2>
    <p>FedEx needed a real-time view of where every shipment sat on the dock, without manual tracking.</p>
    <h2>What we did</h2>
    <ul>
      <li>Owned the $200M RFID and RTLS program from business case through deployment</li>
      <li>Tied the location data into shipment management so dock operations ran on live data</li>
      <li>Led the engineering and vendor teams through rollout</li>
    </ul>
    <h2>Result</h2>
    <ul class="tr-results">
      <li>$50M in annual savings</li>
    </ul>
    <h2>How this applies to you</h2>
    <p>Innovate engagements start with the question this program answered: which location and status data removes the most labor or delay, and what it costs to capture. You get the business case in dollars before any hardware or software is bought. <a href="/what-we-do/#innovate">See the Innovate work &rarr;</a></p>
    <div class="tr-next">
      <a href="/track-record/">&larr; All results</a>
      <a href="/track-record/fedex-freight-dispatch-platform.php">Next: FedEx Freight $100M Dispatch Platform &rarr;</a>
    </div>
  </div></section>
<section class="container">
  <div class="cta-band">
    <p>Want results like these in your operation? That's what the first call is for.</p>
    <a class="btn btn-navy" href="<?= e(booking_href($site)) ?>"<?= booking_attrs($site) ?>>Book a 30-min call</a>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
