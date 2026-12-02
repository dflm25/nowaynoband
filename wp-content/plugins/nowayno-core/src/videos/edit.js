import { __ } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, RangeControl } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';

export default function Edit( { attributes, setAttributes } ) {
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Videos', 'nowayno-core' ) }>
					<RangeControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Number of videos', 'nowayno-core' ) }
						help={ __(
							'The newest video is shown large.',
							'nowayno-core'
						) }
						value={ attributes.count }
						min={ 1 }
						max={ 9 }
						onChange={ ( value ) =>
							setAttributes( { count: value } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...useBlockProps() }>
				<ServerSideRender
					block="nowayno/videos"
					attributes={ attributes }
				/>
			</div>
		</>
	);
}
