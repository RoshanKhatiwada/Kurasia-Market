<?php get_header(); ?>

<main id="main" class="wrap section">
	<div class="page-heading">
		<span class="eyebrow">CRAFT MARKET / JOURNAL</span>
		<h1><?php echo esc_html( is_singular() ? get_the_title() : get_bloginfo( 'name' ) ); ?></h1>
	</div>

	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article class="article-content">
				<?php if ( ! is_singular() ) : ?>
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<?php the_excerpt(); ?>
				<?php else : ?>
					<?php
					if ( has_post_thumbnail() ) {
						the_post_thumbnail( 'large' );
					}
					the_content();
					?>
				<?php endif; ?>
			</article>
		<?php endwhile; ?>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p>コンテンツが見つかりませんでした。</p>
	<?php endif; ?>
</main>

<?php get_footer(); ?>
