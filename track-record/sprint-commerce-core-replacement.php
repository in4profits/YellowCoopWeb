<?php
$page_title = 'Sprint $170M Commerce Core Replacement';
$page_desc = "Replacing Sprint's legacy order-and-ship portal with a $170M commerce core for a new digital business. Peak search and checkout held through launch.";
$page_path = '/track-record/sprint-commerce-core-replacement.php';
$page_image = '/assets/track-record/sprint-commerce-core-replacement-og-light.png';
$active = 'track-record';
$show_cta = false;
require __DIR__ . '/../includes/header.php';
?>
<section class="container page-hero" style="padding-bottom:8px">
    <span class="eyebrow">Innovate &middot; Sprint</span>
    <h1>Sprint $170M Commerce Core Replacement</h1>
    <p class="tr-role">Senior Software Manager, Sprint. Led the business case, vendors, teams and cutover.</p>
  </section>
  <section class="container" style="display:block"><div class="tr-case">
    <img class="tr-hero" src="/assets/track-record/sprint-commerce-core-replacement-light.webp" width="1000" height="750" alt="Sprint commerce core replacement: decision criteria (lifecycle cost, change-failure rate, time to market, revenue risk, peak TPS, batch windows, feature estimates) led to replacing the legacy portal. Capacity held through peak cycles; lower cost per shipped feature by year two.">
    <h2>Problem</h2>
    <p>Sprint's legacy commerce portal held back the launch of a new digital-commerce business. Its order-and-ship transaction model was a poor fit for high-volume, low-latency digital entitlements. Changing the stack safely required scarce, expensive specialists, and extending it would have kept its search, checkout, regression and delivery limits.</p>
    <h2>What we did</h2>
    <ul>
      <li>Compared &ldquo;keep and extend&rdquo; against replacing the commerce core on lifecycle cost, change-failure rate, time to market, revenue-disruption risk, peak TPS, page-render times, batch windows and representative feature estimates</li>
      <li>Brought e-commerce sales and marketing into revenue planning</li>
      <li>Led the $170M replacement with tighter scope and a controlled cutover, managing vendors, development teams, internal leadership, cost, schedule, quality, resources and executive communications</li>
    </ul>
    <h2>Result</h2>
    <ul class="tr-results">
      <li>Capacity held through first peak cycles</li>
      <li>No peak search or checkout slowdowns</li>
      <li>Lower cost per shipped feature by year two</li>
    </ul>
    <p>The new core gave Sprint a scalable foundation for its digital-commerce business. It handled the shift from a static physical catalog to a larger, faster-changing digital catalog, and held through the first major app-store and promotional cycles. By year two, new engineers could own features without months of ramp-up on the legacy stack.</p>
    <h2>How this applies to you</h2>
    <p>Keep-or-replace is one of the most expensive decisions a company makes, and it usually gets made on gut feel or a vendor pitch. An Innovate engagement puts both options on the same scorecard (lifecycle cost, failure rate, time to market, revenue risk) before any contract is signed. <a href="/what-we-do/#innovate">See the Innovate work &rarr;</a></p>
    <div class="tr-next">
      <a href="/track-record/">&larr; All results</a>
      <a href="/track-record/fedex-rfid-dock-automation.php">Next: FedEx $200M RFID Dock Automation &rarr;</a>
    </div>
  </div></section>
<section class="container">
  <div class="cta-band">
    <p>Want results like these in your operation? That's what the first call is for.</p>
    <a class="btn btn-navy" href="<?= e(booking_href($site)) ?>"<?= booking_attrs($site) ?>>Book a 30-min call</a>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
