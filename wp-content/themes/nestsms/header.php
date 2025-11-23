<!doctype html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title><?php wp_title( '|', true, 'right' )?> <?php bloginfo( 'name' ); ?></title>
<link rel="stylesheet" href="<?php bloginfo('template_url') ?>/assets/css/styles.css" type="text/css" />
<!--[if lt IE 9]>
<script src="http://html5shiv.googlecode.com/svn/trunk/html5.js"></script>
<![endif]-->
<?php if ( is_singular() ) wp_enqueue_script( 'comment_reply'); ?>
<?php wp_head(); ?>
</head>
<body>
<div id="container">
    <header>
    	<h1><a href="<?php get_option( 'home' ); ?>"><span><?php bloginfo( 'name' ); ?></span></a></h1>
        <h2><?php bloginfo( 'description' ); ?></h2>
    </header>
    <nav>
    	<ul>
        	<li class="start selected"><a href="<?php echo get_option( 'home' ); ?>">Home</a></li>
            <?php wp_list_pages( 'title_li=' ); ?>
        </ul>
    </nav>

	<img src="<?php bloginfo('template_url') ?>/assets/images/image.jpg" alt="Buildings" />