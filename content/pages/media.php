<?php
/** Media: video hero, same as the Elementor page. */
ob_start();
?>
<section class="ks-hero ks-hero--media">
	<div class="ks-hero__video" aria-hidden="true"><iframe src="https://www.youtube-nocookie.com/embed/nb2uTagx7_o?autoplay=1&amp;mute=1&amp;loop=1&amp;playlist=nb2uTagx7_o&amp;controls=0&amp;playsinline=1&amp;rel=0&amp;modestbranding=1" title="" tabindex="-1" allow="autoplay"></iframe></div>
	<div class="kn-wrap ks-hero__inner">
		<h1>Sip Sustainably with Kevala Niru</h1>
		<p>Kevala Niru Water Packaging takes pride in being India’s first company, to introduce three high quality water brands packaged in environmentally friendly and sustainable GableTop Pak cartons.</p>
	</div>
</section>
<?php
return array(
	'sections' => array( array( 'type' => 'html', 'html' => ob_get_clean() ) ),
);
