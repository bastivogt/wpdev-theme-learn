<?php get_header(); ?>

<div id="content" class="site-content">
    <div id="primary" class="content-area">
        <main id="main" class="site-main">
            <section class="hero">
                HERO
            </section>
            <section class="services">
                SERVICES
            </section>
            <section class="home-blog">
                <?php if (have_posts()): ?>
                    <?php while (have_posts()): ?>
                        <?php the_post(); ?>
                        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                        <p><?php the_content(); ?></p>
                    <?php endwhile; ?>
                <?php endif; ?>
            </section>
        </main>
    </div>
</div>

<?php get_footer(); ?>