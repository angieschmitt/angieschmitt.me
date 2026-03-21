<?php
    $pageClass = 'projects';

    $projects = [
        'komfybot' => [
            'name' => 'KomfyBot',
            'url' => 'https://dashboard.komfybot.com/',
            'description' => '
                What originally started as a custom built Twitch bot to power KomfyKiwi\'s stream, 
                Komfybot is growing into a bot designed for anyone to use. Building is still in progress,
                but it has a dashboard for customization, you can see it in action on the KomfyKiwi streams.'
        ],
        'komfykiwi' => [
            'name' => 'KomfyKiwi - Overlays & Hattington',
            'url' => 'https://www.twitch.tv/komfykiwi/',
            'description' => 'From Popcat, to CHAOS MODE, to an anemone stream pet, I’ve built out the random 
                needs and wants for the KomfyKiwi community. We even have the honor of having permission from
                ConcernedApe, the creator of Stardew Valley, to use the assets for her stream pet!'
        ],
    ];

?>
<!DOCTYPE html>
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Angie Schmitt</title>
        <?php include( './includes/head.php' ); ?>

        <link rel="stylesheet" href="./assets/dist/css/<?=$pageClass?>.min.css" />
        <script src="./assets/dist/<?=$pageClass?>.js"></script>
    </head>
    <body class="<?= $pageClass ?>">
        <div class="page-wrapper">
            <?php include( './includes/site-header.php' ); ?>
            <div class="content">
                <div class="content__inner">
                    <div class="projects">
                        <?php foreach ( $projects as $ident => $entry) : ?>
                        <div class="entry <?= $ident ?>">
                            <div class="screenshot <?= $ident ?>"></div>
                            <div class="details">
                                <a class="name" href="<?= $entry['url'] ?>"><?= $entry['name'] ?></a>
                                <div class="description">
                                    <?= $entry['description'] ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php include( './includes/site-footer.php' ); ?>
        </div>
    </body>
</html>
