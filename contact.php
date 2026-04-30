<?php include 'header.php'; ?>
<?php include 'nav.php'; ?>

<section class="contact-page">
  <header>
    <h1>Contact Us</h1>
    <p>Have questions, feedback, or need support? Use the form below and we'll get back to you soon.</p>
  </header>

  <form id="contactForm" class="contact-form" method="post" action="send-contact.php">
    <div class="form-group">
      <label for="name">Name:</label>
      <input type="text" id="name" name="name" required>
    </div>

    <div class="form-group">
      <label for="email">Email:</label>
      <input type="email" id="email" name="email" required>
    </div>

    <div class="form-group">
      <label for="subject">Subject:</label>
      <input type="text" id="subject" name="subject" required>
    </div>

    <div class="form-group">
      <label for="message">Message:</label>
      <textarea id="message" name="message" rows="5" required></textarea>
    </div>

    <div class="form-submit">
      <button type="submit" class="cta-button">Send Message</button>
    </div>
  </form>
</section>

<?php include 'footer.php'; ?>

<style>
  .contact-page {
    max-width: 900px;
    margin: 0 auto;
    padding: 2rem;
    font-family: Arial, sans-serif;
  }

  header {
    background: #000;
    color: #fff;
    padding: 2rem;
    text-align: center;
    margin-bottom: 2rem;
  }

  header h1 {
    font-size: 2.2rem;
    margin-bottom: 0.5rem;
  }

  header p {
    font-size: 1.1rem;
    max-width: 600px;
    margin: 0 auto;
    line-height: 1.6;
  }

  .contact-form {
    background: #fff;
    border: 2px solid #000;
    padding: 2rem;
  }

  .form-group {
    margin-bottom: 1.5rem;
  }

  label {
    display: block;
    font-weight: bold;
    margin-bottom: 0.5rem;
  }

  input,
  textarea {
    width: 100%;
    padding: 0.75rem;
    border: 2px solid #000;
    font-family: monospace;
    font-size: 1rem;
    background: #fafafa;
  }

  .form-submit {
    text-align: center;
  }

  .cta-button {
    background: #000;
    color: #fff;
    border: 2px solid #000;
    padding: 0.75rem 1.5rem;
    text-decoration: none;
    font-weight: bold;
    text-transform: uppercase;
    cursor: pointer;
    display: inline-block;
  }

  .cta-button:hover {
    background: #333;
  }
</style>
