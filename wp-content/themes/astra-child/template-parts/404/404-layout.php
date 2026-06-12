<?php
	/**
	 * Template for 404
	 *
	 * @package     Astra
	 * @link        https://wpastra.com/
	 * @since       Astra 1.0.0
	 */

	$astra_404_subtitle_tag = true === astra_check_is_structural_setup() ? 'h3' : 'div';

?>
<div <?php echo wp_kses_post(astra_attr('404_page', array('class' => 'ast-404-layout-1'))); ?> >


	<div class="page-content">

		<div class="VPContent" id="VPContent">
			<div class="NotFound">
				<p class="code">404</p>
				<h1 class="title">PAGE NOT FOUND</h1>
				<div class="divider"></div>
				<blockquote class="quote">
					But if you don't change your direction,
					and if you keep looking, you may end
					up where you are heading.
				</blockquote>
				<div class="action">
					<a class="link" href="/" aria-label="go to home">Take me home</a>
				</div>
			</div>
		</div>

	</div><!-- .page-content -->

</div>
