<!DOCTYPE html>
<html>
 <head>
    <meta charset="UTF-8">
    <title>Slaydiva</title>
    <?php wp_head(); ?>
</head>
<body>
    <audio id="bg-music" loop autoplay>
    <source src="<?php echo get_template_directory_uri(); ?>/assets/audio/music.mp3" type="audio/mpeg">
</audio>

<button id="music-btn" onclick="toggleMusic()">🔊 Выключить музыку</button>

<script>
function toggleMusic() {
    const music = document.getElementById('bg-music');
    const btn = document.getElementById('music-btn');
    
    if (music.paused) {
        music.play();
        btn.innerHTML = '🔊 Выключить музыку';
    } else {
        music.pause();
        btn.innerHTML = '🔇 Включить музыку';
    }
}
</script>
    
<header>
    <div class="logo">
        <a href="<?php echo home_url(); ?>">Slaydiva</a>
    </div>

<?php
wp_nav_menu( array(
    'theme_location' => 'main-menu',
    'container'      => 'nav',
    'menu_class'     => 'main-menu',
    'fallback_cb'    => false,
) );
?>
</header>
