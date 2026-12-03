<?php
// This file is generated. Do not modify it manually.
return array(
	'brand-logo' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'nowayno/brand-logo',
		'version' => '1.0.0',
		'title' => 'Brand logo',
		'category' => 'nowayno',
		'icon' => 'marker',
		'description' => 'The official No Way No logo or its circular symbol. Upload it once and it updates everywhere it is used.',
		'keywords' => array(
			'logo',
			'symbol',
			'brand',
			'identity'
		),
		'textdomain' => 'nowayno-core',
		'attributes' => array(
			'variant' => array(
				'type' => 'string',
				'enum' => array(
					'full',
					'symbol'
				),
				'default' => 'full'
			),
			'width' => array(
				'type' => 'number',
				'default' => 160
			),
			'isLink' => array(
				'type' => 'boolean',
				'default' => true
			)
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'left',
				'center',
				'right',
				'wide'
			),
			'spacing' => array(
				'margin' => true
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'events' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'nowayno/events',
		'version' => '1.0.0',
		'title' => 'Concerts',
		'category' => 'nowayno',
		'icon' => 'tickets-alt',
		'description' => 'List of upcoming or past concerts with dates, venues and ticket links.',
		'keywords' => array(
			'tour',
			'shows',
			'gigs',
			'events',
			'tickets',
			'live'
		),
		'textdomain' => 'nowayno-core',
		'attributes' => array(
			'show' => array(
				'type' => 'string',
				'enum' => array(
					'upcoming',
					'past',
					'all'
				),
				'default' => 'upcoming'
			),
			'count' => array(
				'type' => 'number',
				'default' => 6
			),
			'emptyMessage' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide',
				'full'
			),
			'anchor' => true,
			'spacing' => array(
				'margin' => array(
					'top',
					'bottom'
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'featured-release' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'nowayno/featured-release',
		'version' => '1.0.0',
		'title' => 'Featured release',
		'category' => 'nowayno',
		'icon' => 'album',
		'description' => 'Hero for a release: cover art, title, Listen now button, streaming links and optional audio preview.',
		'keywords' => array(
			'music',
			'album',
			'EP',
			'single',
			'hero',
			'listen'
		),
		'textdomain' => 'nowayno-core',
		'attributes' => array(
			'source' => array(
				'type' => 'string',
				'enum' => array(
					'featured',
					'selected',
					'current',
					'none'
				),
				'default' => 'featured'
			),
			'releaseId' => array(
				'type' => 'number',
				'default' => 0
			),
			'backgroundId' => array(
				'type' => 'number',
				'default' => 0
			),
			'headingLevel' => array(
				'type' => 'number',
				'default' => 2
			),
			'isHero' => array(
				'type' => 'boolean',
				'default' => false
			),
			'showPlatforms' => array(
				'type' => 'boolean',
				'default' => true
			)
		),
		'usesContext' => array(
			'postId',
			'postType'
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide',
				'full'
			),
			'anchor' => true,
			'interactivity' => true,
			'spacing' => array(
				'margin' => array(
					'top',
					'bottom'
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'viewScriptModule' => 'file:./view.js',
		'render' => 'file:./render.php'
	),
	'videos' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'nowayno/videos',
		'version' => '1.0.0',
		'title' => 'Music videos',
		'category' => 'nowayno',
		'icon' => 'video-alt3',
		'description' => 'Latest music videos. The YouTube player loads only when a visitor presses play.',
		'keywords' => array(
			'youtube',
			'video',
			'clip',
			'music video'
		),
		'textdomain' => 'nowayno-core',
		'attributes' => array(
			'count' => array(
				'type' => 'number',
				'default' => 3
			)
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide',
				'full'
			),
			'anchor' => true,
			'interactivity' => true,
			'spacing' => array(
				'margin' => array(
					'top',
					'bottom'
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'viewScriptModule' => 'file:./view.js',
		'render' => 'file:./render.php'
	)
);
