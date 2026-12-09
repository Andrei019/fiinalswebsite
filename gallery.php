<?php include 'header.php'; ?>

<section class="page-heading">
    <p class="eyebrow">VISUAL ARCHIVE</p>
    <h1>THE <span>GALLERY</span></h1>
    <p>Explore the world of Victor Magtanggol.</p>
</section>

<section class="gallery-section">

    <div class="gallery-filters">
        <button class="filter-btn active" data-filter="all">ALL</button>
        <button class="filter-btn" data-filter="hero">HERO</button>
        <button class="filter-btn" data-filter="myth">MYTHOLOGY</button>
    </div>

    <div class="gallery-grid">

        <div class="gallery-item hero" data-category="hero">
            <img src="images/victor.jpg" alt="Victor Magtanggol">
            <span>VICTOR MAGTANGGOL</span>
        </div>

        <div class="gallery-item myth" data-category="myth">
            <img src="images/mjolnir.jpg" alt="Mjolnir">
            <span>MJOLNIR</span>
        </div>

        <div class="gallery-item myth" data-category="myth">
            <img src="images/thor.jpg" alt="Thor">
            <span>THOR</span>
        </div>

        <div class="gallery-item hero" data-category="hero">
            <img src="images/loki.jpg" alt="Loki">
            <span>LOKI</span>
        </div>

        <div class="gallery-item myth" data-category="myth">
            <img src="images/sif.jpg" alt="Sif">
            <span>SIF</span>
        </div>

        <div class="gallery-item hero" data-category="hero">
            <img src="images/gwen.jpg" alt="Gwen">
            <span>GWEN REGALADO</span>
        </div>

    </div>
</section>

<div class="lightbox" id="lightbox">
    <button id="lightboxClose">×</button>
    <img id="lightboxImage" src="" alt="Gallery preview">
</div>

<?php include 'footer.php'; ?>