<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<?php include 'header.php'; ?>
<?php include 'nav.php'; ?>

<section class="subscription-sharing">
  <header class="share-hero">
    <h1>Turn Your Extra Seats Into Extra Cash</h1>
    <p>
      Got a subscription plan with unused seats or screens? List it here and let others help cover the cost.<br>
      Whether it’s Spotify, Netflix, Adobe, or something else — you decide the rules, set your rate, and stay in control.
    </p>
  </header>

  <form id="subscriptionForm" action="submit-subscription.php" method="post">
    <div class="form-group">
      <label for="subscriptionName">Subscription Name:</label>
      <input
        type="text"
        id="subscriptionName"
        name="subscriptionName"
        placeholder="Enter subscription name"
        required
      >
    </div>

    <div class="form-group">
      <label for="subscriptionType">Subscription Type:</label>
      <select id="subscriptionType" name="subscriptionType" required>
        <option value="">Select Type</option>
        <option value="streaming">Streaming</option>
        <option value="software">Software</option>
        <option value="music">Music</option>
        <option value="gaming">Gaming</option>
        <option value="productivity">Productivity</option>
        <option value="fitness">Fitness</option>
        <option value="food">Food & Beverage</option>
        <option value="other">Other</option>
      </select>
    </div>

    <div class="form-group">
      <label for="totalSeats">Total Seats:</label>
      <input
        type="number"
        id="totalSeats"
        name="totalSeats"
        placeholder="Enter total number of seats"
        min="1"
        required
      >
    </div>

    <div class="form-group">
      <label for="availableSeats">Available Seats:</label>
      <input
        type="number"
        id="availableSeats"
        name="availableSeats"
        placeholder="Enter number of seats available"
        min="1"
        required
      >
    </div>

    <div class="form-group">
      <label for="pricePerSeat">Price Per Seat ($):</label>
      <input
        type="number"
        id="pricePerSeat"
        name="pricePerSeat"
        placeholder="Enter price per seat"
        min="0.01"
        step="0.01"
        required
      >
    </div>

    <div class="form-group">
      <label for="sharingFrequency">Sharing Frequency:</label>
      <select id="sharingFrequency" name="sharingFrequency" required>
        <option value="">Select Frequency</option>
        <option value="weekly">Weekly</option>
        <option value="monthly">Monthly</option>
        <option value="quarterly">Quarterly</option>
        <option value="yearly">Yearly</option>
      </select>
    </div>

    <div class="form-group">
      <label for="location">City or ZIP Code (Optional):</label>
      <input
        type="text"
        id="location"
        name="location"
        placeholder="Enter your city or ZIP code"
      >
    </div>

    <div class="form-group">
      <label for="subscriptionDetails">Subscription Details:</label>
      <textarea
        id="subscriptionDetails"
        name="subscriptionDetails"
        placeholder="Describe the subscription and sharing rules..."
        required
      ></textarea>
    </div>

    <button type="submit" class="cta-button">Add Subscription</button>
  </form>
</section>

<?php include 'footer.php'; ?>

<style>
  .subscription-sharing {
    max-width: 900px;
    margin: 0 auto;
    padding: 2rem;
    font-family: Arial, sans-serif;
  }

  .share-hero {
    background: #000;
    color: #fff;
    padding: 2rem;
    text-align: center;
    margin: 0 auto 2rem auto;
  }

  .share-hero h1 {
    font-size: 2.2rem;
    margin-bottom: 0.75rem;
  }

  .share-hero p {
    font-size: 1.1rem;
    line-height: 1.6;
    max-width: 700px;
    margin: 0 auto;
  }

  #subscriptionForm {
    border: 2px solid #000;
    padding: 2rem;
    background: #fff;
  }

  .form-group {
    margin-bottom: 1.5rem;
  }

  .form-group label {
    display: block;
    font-weight: bold;
    margin-bottom: 0.5rem;
  }

  .form-group input,
  .form-group select,
  .form-group textarea {
    width: 100%;
    padding: 0.75rem;
    border: 2px solid #000;
    font-family: Arial, sans-serif;
    font-size: 1rem;
    background: #fafafa;
    box-sizing: border-box;
  }

  .form-group textarea {
    height: 120px;
    resize: vertical;
  }

  .cta-button {
    background: #000;
    color: #fff;
    border: 2px solid #000;
    padding: 1rem 2rem;
    font-family: Arial, sans-serif;
    font-weight: bold;
    text-transform: uppercase;
    cursor: pointer;
    display: inline-block;
  }

  .cta-button:hover {
    background: #333;
  }

  @media (max-width: 768px) {
    .subscription-sharing {
      padding: 1rem;
    }

    .share-hero h1 {
      font-size: 1.8rem;
    }

    #subscriptionForm {
      padding: 1.5rem;
    }
  }
</style>
