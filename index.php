<?php include 'header.php'; ?>
<?php include 'nav.php'; ?>

<section class="home-page">
  <header class="hero-section">
    <h1>Turn Unused Subscription Seats Into Cash</h1>
    <p>Subsshare helps people list unused subscription seats, manage shared access, and earn money from plans they’re already paying for.</p>
    <div style="margin-top: 20px;">
      <a href="share.php" class="cta-button">Start Sharing</a>
    </div>
  </header>

  <section>
    <h2>How Subsshare Works</h2>
    <ol>
      <li><strong>List Your Subscription:</strong> Add your service, price, and number of available seats.</li>
      <li><strong>Get Discovered:</strong> Let interested users find your listing and request access.</li>
      <li><strong>Manage and Earn:</strong> Stay in control of your listings, members, and payments.</li>
    </ol>
  </section>

  <section>
    <h2>Why Hosts Use Subsshare</h2>
    <ul>
      <li>✅ Earn money from unused subscription seats</li>
      <li>✅ Offset the cost of premium or family plans</li>
      <li>✅ Control pricing, availability, and access</li>
      <li>✅ Build a simple stream of monthly income</li>
    </ul>
    <h3>Example Listing</h3>
    <p>Netflix Premium – 2 seats available – $5/month – Milwaukee, WI</p>  
  </section>

  <section class="cta-footer">
    <h3>Start Sharing Smarter</h3>
    <div class="cta-container">
      <a href="share.php" class="cta-button">List a Subscription</a>
      <a href="dashboard.php" class="cta-button-outline">Go to Dashboard</a>
    </div>
  </section>
</section>

<?php include 'footer.php'; ?>

<style>
  .home-page {
    padding: 2rem;
    max-width: 900px;
    margin: 0 auto;
    font-family: Arial, sans-serif;
  }

  .hero-section {
    background: #000;
    color: #fff;
    padding: 2rem;
    text-align: center;
    margin-bottom: 2rem;
    max-width: 700px;
    margin: 0 auto 2rem auto;
  }

  .hero-section h1 {
    font-size: 2.5rem;
    margin-bottom: 0.5rem;
  }

  .hero-section p {
    font-size: 1.2rem;
    max-width: 600px;
    margin: 0 auto;
  }

  .hero-section .cta-button {
  margin-top: 15px;
  display: inline-block;
  }

  .home-page h2 {
    font-size: 1.5rem;
    margin-bottom: 1rem;
    border-bottom: 2px solid #000;
    padding-bottom: 0.5rem;
  }

  .home-page ol li,
  .home-page ul li {
    margin-bottom: 0.75rem;
    line-height: 1.6;
  }

  .cta-container {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    margin-top: 1rem;
    justify-content: center;
  }

  .cta-button,
  .cta-button-outline {
    display: inline-block;
    font-family: Arial, sans-serif;
    font-weight: bold;
    text-transform: uppercase;
    padding: 0.75rem 1.5rem;
    text-decoration: none;
    cursor: pointer;
    border: 2px solid #000;
    padding: 1rem 2rem;
  }

  .cta-button {
    background: #000;
    color: #fff;
  }

  .cta-button:hover {
     background: #222;
     transform: translateY(-2px);
  }

  .cta-button-outline {
    background: #fff;
    color: #000;
  }

  .cta-button-outline:hover {
    background: #000;
    color: #fff;
  }

  .cta-footer {
    margin-top: 3rem;
    text-align: center;
  }
</style>