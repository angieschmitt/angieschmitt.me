<?php $pageClass = 'home'; ?>
<!DOCTYPE html>
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Angie Schmitt</title>
        <?php include( './includes/head.php' ); ?>
    </head>
    <body class="<?= $pageClass ?>">
        <div class="page-wrapper">
            <?php include( './includes/site-header.php' ); ?>
            <div class="content">
                <div class="content__inner">
                    <div>
                        Hi. I'm Angie.<br/><br/>
                        Welcome to my site.<br/><br/>
                        I'm a web developer who's been writing code<br/>
                        since High School, turned it into my career in my 20's,<br/>
                        and still loves to create silly things in my down time.<br/><br/>
                        Still learning, still experimenting, and still creating.<br/><br/>
                        If you're interested in what I can do or create, <a href="mailto:angiejschmitt+portfolio@gmail.com">email me</a>.

                    </div>
                </div>
            </div>
            <?php include( './includes/site-footer.php' ); ?>
        </div>
    </body>
</html>
