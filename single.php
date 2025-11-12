<?php get_header(); ?>

<?php if (have_posts()): ?>
    <?php while (have_posts()): ?>
        <?php the_post(); ?>
        <h2><?php the_title(); ?></h2>
        <p><?php the_content(); ?></p>
    <?php endwhile; ?>
<?php endif; ?>


<div>
    <button onClick="javascript:history.go(-1)">Back</button>
</div>
<?php get_footer(); ?>