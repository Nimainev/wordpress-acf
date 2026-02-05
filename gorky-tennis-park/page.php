<?php
get_header();
while (have_posts()) :
    the_post();
    ?>
    <article class="page-content">
        <div class="container">
            <h1 class="page-title"><?php the_title(); ?></h1>
            <div class="entry-content"><?php the_content(); ?></div>
        </div>
    </article>
    <?php
endwhile;
get_footer();
