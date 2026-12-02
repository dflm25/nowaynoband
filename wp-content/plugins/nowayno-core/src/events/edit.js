import { __ } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	PanelBody,
	RangeControl,
	SelectControl,
	TextareaControl,
} from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';

export default function Edit( { attributes, setAttributes } ) {
	const { show, count, emptyMessage } = attributes;

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Concerts', 'nowayno-core' ) }>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Show', 'nowayno-core' ) }
						value={ show }
						options={ [
							{
								value: 'upcoming',
								label: __(
									'Upcoming concerts',
									'nowayno-core'
								),
							},
							{
								value: 'past',
								label: __( 'Past concerts', 'nowayno-core' ),
							},
							{
								value: 'all',
								label: __( 'All concerts', 'nowayno-core' ),
							},
						] }
						onChange={ ( value ) =>
							setAttributes( { show: value } )
						}
					/>
					<RangeControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Number of concerts', 'nowayno-core' ) }
						value={ count }
						min={ 1 }
						max={ 30 }
						onChange={ ( value ) =>
							setAttributes( { count: value } )
						}
					/>
					<TextareaControl
						__nextHasNoMarginBottom
						label={ __(
							'Message when there are no concerts',
							'nowayno-core'
						) }
						value={ emptyMessage }
						placeholder={ __(
							'No dates announced yet.',
							'nowayno-core'
						) }
						onChange={ ( value ) =>
							setAttributes( { emptyMessage: value } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...useBlockProps() }>
				<ServerSideRender
					block="nowayno/events"
					attributes={ attributes }
				/>
			</div>
		</>
	);
}
