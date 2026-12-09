<?php
$page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Victor Magtanggol | <?php echo ucfirst(str_replace('.php', '', $page)); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">
    <a href="index.php" class="logo">VICTOR<span>.</span></a>

    <button class="menu-toggle" id="menuToggle" aria-label="Toggle navigation">
        ☰
    </button>

    <nav id="navMenu">
        <a href="index.php" class="<?php echo $page == 'index.php' ? 'active' : ''; ?>">Home</a>
        <a href="story.php" class="<?php echo $page == 'story.php' ? 'active' : ''; ?>">The Story</a>
        <a href="characters.php" class="<?php echo $page == 'characters.php' ? 'active' : ''; ?>">Characters</a>
        <a href="gallery.php" class="<?php echo $page == 'gallery.php' ? 'active' : ''; ?>">Gallery</a>
        <a href="contact.php" class="<?php echo $page == 'contact.php' ? 'active' : ''; ?>">Contact</a>
    </nav>
</header>