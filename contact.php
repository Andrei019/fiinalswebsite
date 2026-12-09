<?php include 'header.php'; ?>

<section class="page-heading">
    <p class="eyebrow">GET IN TOUCH</p>
    <h1>CONTACT <span>US</span></h1>
    <p>Share your thoughts about Victor Magtanggol.</p>
</section>

<section class="contact-section">

    <div class="contact-info">
        <p class="eyebrow">JOIN THE LEGEND</p>
        <h2>ARE YOU A<br><span>HAMMERMAN FAN?</span></h2>
        <p>
            Send us your feedback, favorite moments, and thoughts
            about the series.
        </p>
    </div>

    <form id="contactForm" class="contact-form">

        <label for="name">Your Name</label>
        <input type="text" id="name" placeholder="Enter your name" required>

        <label for="email">Email Address</label>
        <input type="email" id="email" placeholder="Enter your email" required>

        <label for="favorite">Favorite Character</label>
        <select id="favorite" required>
            <option value="">Choose a character</option>
            <option>Victor Magtanggol</option>
            <option>Loki</option>
            <option>Sif</option>
            <option>Gwen Regalado</option>
            <option>Thor</option>
        </select>

        <label for="message">Your Message</label>
        <textarea id="message" rows="5"
                  placeholder="Write your message..." required></textarea>

        <button type="submit" class="btn-gold">SUBMIT MESSAGE</button>

        <p id="formMessage"></p>
    </form>

</section>

<?php include 'footer.php'; ?>