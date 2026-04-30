<?php include 'header.php'; ?>
<?php include 'nav.php'; ?>

<section class="home-page">
  <header>
    <h1>Offer Shared Access to Your Subscription</h1>
    <p>Subsshare helps you split access and cost with your fans or customers. Embed your link, set your rules, and let us handle the rest.</p>
  </header>

  <section>
    <h2>How It Works</h2>
    <ol>
      <li><strong>Create Your Listing:</strong> Set your price, schedule, and number of participants.</li>
      <li><strong>Get Your Share Badge or Link:</strong> Add it to your site, store, or profile.</li>
      <li><strong>We Handle the Rest:</strong> Subscribers split cost and take turns — fully automated.</li>
    </ol>
  </section>

  <section>
    <h2>Your Subsshare Badge</h2>
    <p>Embed this badge on your site or page:</p>
    <textarea readonly><a href="https://subsshare.com/listings/YOUR-ID" target="_blank">
  <img src="https://subsshare.com/assets/subsshare-badge.png" alt="Powered by Subsshare" width="180">

</a></textarea>

    <p>Prefer a clean text button?</p>
    <textarea readonly><a href="https://subsshare.com/listings/YOUR-ID" style="display:inline-block;padding:10px 20px;border:2px solid #000;font-family:monospace;text-decoration:none;background:#fff;color:#000;">Share with Subsshare</a></textarea>
  </section>

  <section>
    <h2>New to Subsshare?</h2>
    <p>Create your first shared subscription listing in under 2 minutes.</p>
    <a href="/share.php" class="cta-button">Get Started</a>
  </section>

  <div class="footer-note">
    <p>Need help setting it up? <a href="/contact.php">Contact us</a>.</p>
  </div>
</section>

<?php include 'footer.php'; ?>

<style>
  body {
    font-family: Arial, sans-serif;
    background: #f5f5f5;
    color: #1a1a1a;
    margin: 0;
    padding: 0;
  }

  .home-page {
    padding: 2rem;
    max-width: 900px;
    margin: 0 auto;
  }

  header {
    background-color: #000;
    color: #fff;
    padding: 2rem;
    text-align: center;
    margin-bottom: 2rem;
  }

  header h1 {
    font-size: 2.5rem;
    margin-bottom: 0.5rem;
  }

  header p {
    font-size: 1.2rem;
    max-width: 600px;
    margin: 0 auto;
  }

  section h2 {
    font-size: 1.5rem;
    margin-bottom: 1rem;
    border-bottom: 2px solid #000;
    padding-bottom: 0.5rem;
  }

  ol li, ul li {
    margin-bottom: 0.75rem;
    line-height: 1.5;
  }

  textarea {
    width: 100%;
    height: 100px;
    font-family: monospace;
    padding: 1rem;
    background: #f0f0f0;
    border: 2px dashed #000;
    margin-bottom: 1rem;
  }

  .cta-button {
    display: inline-block;
    background: #000;
    color: #fff;
    padding: 0.75rem 1.5rem;
    text-decoration: none;
    border: none;
    font-weight: bold;
    text-transform: uppercase;
    transition: background 0.3s;
  }

  .cta-button:hover {
    background: #333;
  }

  .footer-note {
    text-align: center;
    font-size: 0.9rem;
    color: #555;
    margin-top: 4rem;
  }
</style>
