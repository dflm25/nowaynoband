import { __ } from '@wordpress/i18n';
import {
	BlockControls,
	InspectorControls,
	MediaPlaceholder,
	MediaReplaceFlow,
	useBlockProps,
} from '@wordpress/block-editor';
import {
	PanelBody,
	RangeControl,
	SelectControl,
	ToggleControl,
	MenuItem,
} from '@wordpress/components';
import { store as coreStore, useEntityProp } from '@wordpress/core-data';
import { useSelect } from '@wordpress/data';

const OPTION = {
	full: 'nowayno_logo_full',
	symbol: 'nowayno_logo_symbol',
};

export default function Edit( { attributes, setAttributes } ) {
	const { variant, width, isLink } = attributes;

	// Logos are site settings, saved with the site (like core's Site Logo).
	const [ logoId, setLogoId ] = useEntityProp(
		'root',
		'site',
		OPTION[ variant ]
	);
	const [ fullId ] = useEntityProp( 'root', 'site', OPTION.full );
	const [ siteTitle ] = useEntityProp( 'root', 'site', 'title' );

	const shownId = logoId || ( variant === 'symbol' ? fullId : 0 );

	const media = useSelect(
		( select ) =>
			shownId
				? select( coreStore ).getMedia( shownId, { context: 'view' } )
				: null,
		[ shownId ]
	);

	const label =
		variant === 'symbol'
			? __( 'Circular symbol', 'nowayno-core' )
			: __( 'Full logo', 'nowayno-core' );

	const onSelect = ( item ) => item?.id && setLogoId( item.id );

	const blockProps = useBlockProps( {
		className: `nwn-brand-logo is-${ variant }`,
	} );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Logo', 'nowayno-core' ) }>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Version', 'nowayno-core' ) }
						value={ variant }
						options={ [
							{
								value: 'full',
								label: __( 'Full logo', 'nowayno-core' ),
							},
							{
								value: 'symbol',
								label: __( 'Circular symbol', 'nowayno-core' ),
							},
						] }
						help={ __(
							'Use the official artwork only (transparent SVG or PNG). The symbol falls back to the full logo until it is uploaded.',
							'nowayno-core'
						) }
						onChange={ ( value ) =>
							setAttributes( { variant: value } )
						}
					/>
					<RangeControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Width (px)', 'nowayno-core' ) }
						value={ width }
						min={ 24 }
						max={ 800 }
						onChange={ ( value ) =>
							setAttributes( { width: value } )
						}
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Link to homepage', 'nowayno-core' ) }
						checked={ isLink }
						onChange={ ( value ) =>
							setAttributes( { isLink: value } )
						}
					/>
				</PanelBody>
			</InspectorControls>

			{ !! logoId && (
				<BlockControls group="other">
					<MediaReplaceFlow
						mediaId={ logoId }
						allowedTypes={ [ 'image' ] }
						accept="image/*"
						onSelect={ onSelect }
						name={ __( 'Replace', 'nowayno-core' ) }
					>
						<MenuItem onClick={ () => setLogoId( 0 ) }>
							{ __( 'Reset', 'nowayno-core' ) }
						</MenuItem>
					</MediaReplaceFlow>
				</BlockControls>
			) }

			<div { ...blockProps }>
				{ media?.source_url && (
					<img
						src={ media.source_url }
						alt={ siteTitle || '' }
						style={ { width: `${ width }px`, height: 'auto' } }
					/>
				) }
				{ ! logoId && (
					<MediaPlaceholder
						icon="marker"
						labels={ {
							title: label,
							instructions: __(
								'Upload the official No Way No artwork. It is stored once and reused in every place this block appears.',
								'nowayno-core'
							),
						} }
						allowedTypes={ [ 'image' ] }
						accept="image/*"
						onSelect={ onSelect }
						disableMediaButtons={ false }
					/>
				) }
			</div>
		</>
	);
}
