<?php 
    get_header(); 
?>
<main>

<section class="subpage-sec about-page cmn-sec">
    <div class="perallax-image">
    <?php if ( has_post_thumbnail() ) : ?>
        <img src="<?php echo get_the_post_thumbnail_url() ?>" alt="<?=the_title()?>">
    <?php else : ?>
        <img src="<?php echo get_template_directory_uri(); ?>/images/bg.jpg" alt="<?=the_title()?>" />
  <?php endif; ?>
    </div>
    <div class="contain">
        <div class="sec-heading text-center">
            <h1><?php the_field('banner_short_heading'); ?></h1>
            <h2><?=wp_title()?></h2>
            <span class="line-line"></span>
        </div>
    </div>
    <div class="bottom-shap">
        <div class="cut-shap"></div>
            <div class="middel-shap">
                <svg version="1.1" id="Layer_40636908" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="80px" height="32px" viewBox="0 0 80 32" enable-background="new 0 0 80 32" xml:space="preserve">
                <line fill="none" x1="4.72" y1="1.501" x2="4.721" y2="1.5"></line>
                <path d="M7.9,2.613"></path>
                <path fill="#FFFFFF" d="M80,32V0.004h-0.082C79.892,0.004,79.864,0,79.835,0c-0.031,0-0.064,0.004-0.096,0.004h-0.211v0.01
                                        c-3.099,0.075-5.931,1.262-8.14,3.202l-27.21,25.19c-1.548,1.312-2.979,1.877-4.178,1.877c-1.197,0-2.626-0.562-4.168-1.867
                                        L8.611,3.217c-2.209-1.94-5.042-3.127-8.139-3.202v-0.01h-0.21C0.23,0.004,0.198,0,0.165,0C0.136,0,0.109,0.004,0.081,0.004H0V32H80
                                        z"></path>
                </svg>
            </div>
        <div class="cut-shap"></div>
    </div>
</section>

<section class="cmn-sec grid_serivce" style="margin-top: 40px;">
    <div class="contain">
        <div class="outer_flex">
        <?php 
            $args = array(
                'post_type' => 'post',
                'post_status' => 'publish',
                'posts_per_page' => -1,
                'orderby' => 'date',
                'order' => 'ASC'
            );
            $the_query = new WP_Query($args); ?>

        <?php if ($the_query->have_posts()) : ?>
            <?php while ($the_query->have_posts()) : $the_query->the_post(); ?> 
            <div class="flex">
                <div class="col">
                    <div class="images">
                        <?php echo get_the_post_thumbnail(); ?>
                    </div>
                </div>
                <div class="col">
                    <div class="sec-heading">
                        <h2 data-aos="fade-up" data-aos-duration="1000"><?=the_title()?></h2>
                    </div>
                    <p><?=the_excerpt()?></p>
                    <a href="<?=the_permalink()?>" class="mrgn-top-20 webBtn colorBtn">Read More</a>
                </div>
            </div>
            <?php
                endwhile;
            ?>
            <?php wp_reset_postdata(); ?>
            <?php else: ?>
                <div class="alert alert-danger">No service(s) found!</div>
            <?php endif; ?>
        </div>
    </div>
</section>
</main>
<?php get_footer(); ?>