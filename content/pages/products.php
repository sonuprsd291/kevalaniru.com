<?php
/** Shop page: same products and layout as the Elementor page. */
return array(
	'sections' => array(
		array( 'type' => 'page_hero', 'title' => 'Products' ),
		array( 'type' => 'products', 'shortcode' => '[products ids="12,22" columns="2" orderby="post__in"]', 'class' => 'kn-shop' ),
	),
);
