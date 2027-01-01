<?php
/** Shop page: all four waters. */
return array(
	'sections' => array(
		array( 'type' => 'page_hero', 'title' => 'Products' ),
		array( 'type' => 'products', 'shortcode' => '[products ids="' . ( function_exists( 'kn_water_ids' ) ? implode( ',', kn_water_ids() ) : '12,22' ) . '" columns="2" orderby="post__in"]', 'class' => 'kn-shop' ),
	),
);
