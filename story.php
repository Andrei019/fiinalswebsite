<?php include 'header.php'; ?>

<section class="page-heading">
    <p class="eyebrow">THE LEGEND</p>
    <h1>THE <span>STORY</span></h1>
    <p>Discover the journey of Victor Magtanggol.</p>
</section>

<section class="story-section">
    <div class="story-main">
        <div class="story-block">
            <span class="story-number">01</span>
            <h2>The Search</h2>
            <p>
                Victor works overseas and travels in search of his
                missing mother. His journey leads him into a world
                far beyond what he expected.
            </p>
        </div>

        <div class="story-block">
            <span class="story-number">02</span>
            <h2>The Mysterious Hammer</h2>
            <p>
                Victor discovers a mysterious path to Mjolnir,
                the legendary hammer connected to the Norse god Thor.
            </p>
        </div>

        <div class="story-block">
            <span class="story-number">03</span>
            <h2>The Rise of Hammerman</h2>
            <p>
                With extraordinary power comes a difficult mission.
                Victor becomes a protector against powerful enemies.
            </p>
        </div>
    </div>

    <div class="story-image">
        <img src="images/thor.jpg" alt="Thor mythology artwork">
    </div>
</section>

<section class="interactive-section">
    <p class="eyebrow">EXPLORE THE LEGEND</p>
    <h2>CHOOSE A <span>CHAPTER</span></h2>

    <div class="chapter-buttons">
        <button class="chapter-btn active" data-chapter="chapter1">Chapter 1</button>
        <button class="chapter-btn" data-chapter="chapter2">Chapter 2</button>
        <button class="chapter-btn" data-chapter="chapter3">Chapter 3</button>
    </div>

    <div class="chapter-display" id="chapterDisplay">
        <h3>The Search for Family</h3>
        <p>Victor's journey begins with his search for his mother.</p>
    </div>
</section>

<?php include 'footer.php'; ?>