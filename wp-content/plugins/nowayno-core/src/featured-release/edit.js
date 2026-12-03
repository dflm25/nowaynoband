import { __ } from '@wordpress/i18n';
import {
	InspectorControls,
	MediaUpload,
	MediaUploadCheck,
	useBlockProps,
} from '@wordpress/block-editor';
import {
	Button,
	ComboboxControl,
	PanelBody,
	SelectControl,
	ToggleControl,
} from '@wordpress/components';
import { useEntityRecords } from '@wordpress/core-data';
import ServerSideRender from '@wordpress/server-side-render';

export default function Edit( { attributes, setAttributes, context } ) {
	const {
		source,
		releaseId,
		backgroundId,
		headingLevel,
		isHero,
		showPlatforms,
	} = attributes;

	const { records: releases } = useEntityRecords( 'postType', 'nwn_release', {
		per_page: 100,
		_fields: 'id,title',
		status: 'publish,future,draft',
	} );

	const releaseOptions = ( releases || [] ).map( ( release ) => ( {
		value: release.id,
		label: release.title?.rendered || __( '(no title)', 'nowayno-core' ),
	} ) );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Release', 'nowayno-core' ) }>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Show', 'nowayno-core' ) }
						value={ source }
						options={ [
							{
								value: 'featured',
								label: __(
									'Featured release (automatic)',
									'nowayno-core'
								),
							},
							{
								value: 'selected',
								label: __(
									'A specific release',
									'nowayno-core'
								),
							},
							{
								value: 'current',
								label: __(
									'Current release (single release template)',
									'nowayno-core'
								),
							},
							{
								value: 'none',
								label: __(
									'None (leave blank)',
									'nowayno-core'
								),
							},
						] }
						help={
							{
								featured: __(
									'Shows the release marked "Featured on the homepage", or the newest one.',
									'nowayno-core'
								),
								selected: __(
									'Clear the field to leave the block blank.',
									'nowayno-core'
								),
								none: __(
									'No release is shown. As a full-screen hero it keeps only its background image.',
									'nowayno-core'
								),
							}[ source ]
						}
						onChange={ ( value ) =>
							setAttributes( { source: value } )
						}
					/>
					{ source === 'selected' && (
						<ComboboxControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							label={ __( 'Release', 'nowayno-core' ) }
							value={ releaseId || null }
							options={ releaseOptions }
							onChange={ ( value ) =>
								setAttributes( {
									releaseId: Number( value ) || 0,
								} )
							}
						/>
					) }
				</PanelBody>
				<PanelBody title={ __( 'Layout', 'nowayno-core' ) }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Full-screen hero', 'nowayno-core' ) }
						checked={ isHero }
						onChange={ ( value ) =>
							setAttributes( { isHero: value } )
						}
					/>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Title heading level', 'nowayno-core' ) }
						value={ headingLevel }
						options={ [ 1, 2, 3 ].map( ( level ) => ( {
							value: level,
							label: `H${ level }`,
						} ) ) }
						onChange={ ( value ) =>
							setAttributes( { headingLevel: Number( value ) } )
						}
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Show streaming platforms',
							'nowayno-core'
						) }
						checked={ showPlatforms }
						onChange={ ( value ) =>
							setAttributes( { showPlatforms: value } )
						}
					/>
				</PanelBody>
				<PanelBody title={ __( 'Background photo', 'nowayno-core' ) }>
					<p>
						{ __(
							'Optional band or live photo behind the release. It is shown in high-contrast black and white.',
							'nowayno-core'
						) }
					</p>
					<MediaUploadCheck>
						<MediaUpload
							allowedTypes={ [ 'image' ] }
							value={ backgroundId }
							onSelect={ ( media ) =>
								setAttributes( { backgroundId: media.id } )
							}
							render={ ( { open } ) => (
								<Button variant="secondary" onClick={ open }>
									{ backgroundId
										? __( 'Replace photo', 'nowayno-core' )
										: __( 'Choose photo', 'nowayno-core' ) }
								</Button>
							) }
						/>
					</MediaUploadCheck>
					{ !! backgroundId && (
						<Button
							variant="link"
							isDestructive
							onClick={ () =>
								setAttributes( { backgroundId: 0 } )
							}
						>
							{ __( 'Remove photo', 'nowayno-core' ) }
						</Button>
					) }
				</PanelBody>
			</InspectorControls>
			<div { ...useBlockProps() }>
				<ServerSideRender
					block="nowayno/featured-release"
					attributes={ attributes }
					urlQueryArgs={
						context?.postId ? { post_id: context.postId } : {}
					}
				/>
			</div>
		</>
	);
}
