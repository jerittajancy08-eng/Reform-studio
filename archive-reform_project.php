<?php
/**
 * REFORM Studio — Projects Archive
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main class="reform-projects-page">

    <!-- INTRO -->
    <section class="rp-intro">
        <div class="rp-container">

            <span class="rp-eyebrow">REFORM STUDIO / SELECTED WORK</span>

            <h1>
                Ideas made<br>
                <span>tangible.</span>
            </h1>

            <div class="rp-intro-bottom">
                <p>
                    A collection of creative explorations, digital
                    experiences and intelligent solutions.
                </p>

                <span>OUR PROJECTS — 2026</span>
            </div>

        </div>
    </section>

    <!-- PROJECT COLLECTION -->
    <section class="rp-collection">

        <div class="rp-container">

            <div class="rp-section-heading">
                <span>01 / THE COLLECTION</span>
                <span>THOUGHTFULLY MADE. PURPOSEFULLY DIFFERENT.</span>
            </div>

            <?php if ( have_posts() ) : ?>

                <div class="rp-grid">

                    <?php
                    $project_number = 1;

                    while ( have_posts() ) :
                        the_post();
                    ?>

                        <article class="rp-card">

                            <a class="rp-image-link"
                               href="<?php the_permalink(); ?>">

                                <div class="rp-image">

                                    <?php if ( has_post_thumbnail() ) : ?>

                                        <?php the_post_thumbnail(
                                            'large',
                                            array(
                                                'alt' => get_the_title()
                                            )
                                        ); ?>

                                    <?php else : ?>

                                        <div class="rp-image-placeholder">
                                            REFORM / STUDIO
                                        </div>

                                    <?php endif; ?>

                                    <span class="rp-image-number">
                                        PROJECT / <?php echo esc_html( str_pad( $project_number, 3, '0', STR_PAD_LEFT ) ); ?>
                                    </span>

                                    <span class="rp-image-arrow">↗</span>

                                </div>

                            </a>

                            <div class="rp-card-info">

                                <div>
                                    <span class="rp-card-label">
                                        SELECTED WORK
                                    </span>

                                    <h2>
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_title(); ?>
                                        </a>
                                    </h2>

                                    <p>
                                        <?php echo esc_html(
                                            get_the_excerpt()
                                        ); ?>
                                    </p>
                                </div>

                                <span class="rp-card-index">
                                    0<?php echo esc_html( $project_number ); ?>
                                </span>

                            </div>

                        </article>

                    <?php
                        $project_number++;
                    endwhile;
                    ?>

                </div>

                <div class="rp-pagination">
                    <?php
                    the_posts_pagination(
                        array(
                            'prev_text' => '← Previous',
                            'next_text' => 'Next →'
                        )
                    );
                    ?>
                </div>

            <?php else : ?>

                <div class="rp-empty">
                    <h2>Something meaningful is taking shape.</h2>
                    <p>Our selected projects will be appearing here soon.</p>
                </div>

            <?php endif; ?>

        </div>

    </section>

    <!-- CLOSING CTA -->
    <section class="rp-closing">

        <div class="rp-container">

            <span>HAVE SOMETHING IN MIND?</span>

            <h2>
                Let's make<br>
                <em>it matter.</em>
            </h2>

            <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
                START A CONVERSATION ↗
            </a>

        </div>

    </section>

</main>

<?php get_footer(); ?>