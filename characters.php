<?php include 'header.php'; ?>

<section class="page-heading">
    <p class="eyebrow">THE PEOPLE OF THE LEGEND</p>
    <h1>THE <span>CHARACTERS</span></h1>
    <p>Meet the heroes, gods, and enemies of Victor Magtanggol.</p>
</section>

<section class="character-section">

    <input type="text" id="characterSearch"
           class="search-input"
           placeholder="Search for a character...">

    <div class="character-grid">

        <article class="character-card" data-name="victor magtanggol alden richards">
            <img src="images/victor.jpg" alt="Victor Magtanggol">
            <div class="character-info">
                <p class="eyebrow">THE HERO</p>
                <h2>Victor Magtanggol</h2>
                <p>Portrayed by Alden Richards</p>
                <button class="details-btn"
                    data-title="Victor Magtanggol"
                    data-description="Victor is an ordinary Filipino who becomes the wielder of Mjolnir and the hero known as Hammerman.">
                    VIEW PROFILE
                </button>
            </div>
        </article>

        <article class="character-card" data-name="loki john estrada">
            <img src="images/loki.jpg" alt="Loki">
            <div class="character-info">
                <p class="eyebrow">GOD OF DECEPTION</p>
                <h2>Loki</h2>
                <p>Portrayed by John Estrada</p>
                <button class="details-btn"
                    data-title="Loki"
                    data-description="Loki is the God of Deception who seeks to obtain Mjolnir and use its power for his own plans.">
                    VIEW PROFILE
                </button>
            </div>
        </article>

        <article class="character-card" data-name="sif andrea torres">
            <img src="images/sif.jpg" alt="Sif">
            <div class="character-info">
                <p class="eyebrow">GODDESS OF LOVE</p>
                <h2>Sif</h2>
                <p>Portrayed by Andrea Torres</p>
                <button class="details-btn"
                    data-title="Sif"
                    data-description="Sif is associated with Thor and helps Victor learn to control his powers and use Mjolnir.">
                    VIEW PROFILE
                </button>
            </div>
        </article>

        <article class="character-card" data-name="gwen janine gutierrez">
            <img src="images/gwen.jpg" alt="Gwen Regalado">
            <div class="character-info">
                <p class="eyebrow">THE REPORTER</p>
                <h2>Gwen Regalado</h2>
                <p>Portrayed by Janine Gutierrez</p>
                <button class="details-btn"
                    data-title="Gwen Regalado"
                    data-description="Gwen is a field reporter who covers the mysterious superhero Hammerman.">
                    VIEW PROFILE
                </button>
            </div>
        </article>

    </div>
</section>

<div class="modal" id="characterModal">
    <div class="modal-content">
        <button class="modal-close" id="modalClose">×</button>
        <p class="eyebrow">CHARACTER PROFILE</p>
        <h2 id="modalTitle"></h2>
        <p id="modalDescription"></p>
    </div>
</div>

<?php include 'footer.php'; ?>