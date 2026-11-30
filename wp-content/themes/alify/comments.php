<?php
/** Comments template. */
if ( post_password_required() ) return;
?>
<section class="comments-area mt-5" id="comments">
	<?php if ( have_comments() ) : ?><h2 class="h3"><?php printf( esc_html( _n( '%s comment', '%s comments', get_comments_number(), 'alify' ) ), esc_html( number_format_i18n( get_comments_number() ) ) ); ?></h2><ol class="comment-list list-unstyled"><?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true ) ); ?></ol><?php the_comments_pagination(); endif; ?>
	<?php if ( ! comments_open() && get_comments_number() ) : ?><p><?php esc_html_e( 'Comments are closed.', 'alify' ); ?></p><?php endif; ?>
	<?php comment_form(); ?>
</section>
