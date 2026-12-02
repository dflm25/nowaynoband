/**
 * Block editor integration:
 * - "Details" sidebar panel with the custom fields of each content type.
 * - Client side of the "nowayno/release" block bindings source, so bound
 *   blocks show real values inside the editor too.
 */
import { __ } from '@wordpress/i18n';
import { registerBlockBindingsSource } from '@wordpress/blocks';
import { registerPlugin } from '@wordpress/plugins';
import {
	PluginDocumentSettingPanel,
	store as editorStore,
} from '@wordpress/editor';
import { MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import {
	Button,
	SelectControl,
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import { store as coreStore, useEntityProp } from '@wordpress/core-data';
import './style.scss';
import { useSelect } from '@wordpress/data';

const { releaseTypes = {}, eventStatuses = {} } = window.nowaynoCore || {};

const toOptions = ( map ) =>
	Object.entries( map ).map( ( [ value, label ] ) => ( { value, label } ) );

/**
 * Small helper: a control bound to one meta key.
 *
 * @param {Object}                        props
 * @param {Object}                        props.meta    Current meta object.
 * @param {(meta: Object) => void}        props.setMeta Setter.
 * @param {string}                        props.name    Meta key.
 * @param {import('react').ComponentType} props.as      Control component.
 */
function Field( { meta, setMeta, name, as: Control = TextControl, ...props } ) {
	const valueProp = Control === ToggleControl ? 'checked' : 'value';
	return (
		<Control
			__next40pxDefaultSize
			__nextHasNoMarginBottom
			{ ...{ [ valueProp ]: meta?.[ name ] ?? '' } }
			onChange={ ( value ) => setMeta( { ...meta, [ name ]: value } ) }
			{ ...props }
		/>
	);
}

function AudioField( { meta, setMeta } ) {
	const audioId = meta?.nwn_preview_audio_id || 0;
	const audio = useSelect(
		( select ) =>
			audioId ? select( coreStore ).getMedia( audioId ) : null,
		[ audioId ]
	);

	return (
		<div>
			<p className="components-base-control__label">
				{ __( 'Audio preview (optional)', 'nowayno-core' ) }
			</p>
			{ audio && <p>{ audio.title?.rendered || audio.source_url }</p> }
			<MediaUploadCheck>
				<MediaUpload
					allowedTypes={ [ 'audio' ] }
					value={ audioId }
					onSelect={ ( media ) =>
						setMeta( { ...meta, nwn_preview_audio_id: media.id } )
					}
					render={ ( { open } ) => (
						<Button variant="secondary" onClick={ open }>
							{ audioId
								? __( 'Replace audio', 'nowayno-core' )
								: __( 'Choose audio', 'nowayno-core' ) }
						</Button>
					) }
				/>
			</MediaUploadCheck>
			{ !! audioId && (
				<Button
					variant="link"
					isDestructive
					onClick={ () =>
						setMeta( { ...meta, nwn_preview_audio_id: 0 } )
					}
				>
					{ __( 'Remove', 'nowayno-core' ) }
				</Button>
			) }
		</div>
	);
}

function ReleaseFields( props ) {
	return (
		<>
			<Field
				{ ...props }
				name="nwn_release_type"
				as={ SelectControl }
				label={ __( 'Type', 'nowayno-core' ) }
				options={ toOptions( releaseTypes ) }
			/>
			<Field
				{ ...props }
				name="nwn_release_date"
				type="date"
				label={ __( 'Release date', 'nowayno-core' ) }
			/>
			<Field
				{ ...props }
				name="nwn_featured"
				as={ ToggleControl }
				label={ __( 'Featured on the homepage', 'nowayno-core' ) }
				help={ __(
					'The newest featured release opens the homepage.',
					'nowayno-core'
				) }
			/>
			<Field
				{ ...props }
				name="nwn_listen_url"
				type="url"
				label={ __( '"Listen now" link', 'nowayno-core' ) }
				help={ __(
					'A smart link (e.g. a link-in-bio page). If empty, the first platform below is used.',
					'nowayno-core'
				) }
			/>
			<Field
				{ ...props }
				name="nwn_spotify_url"
				type="url"
				label="Spotify"
			/>
			<Field
				{ ...props }
				name="nwn_apple_music_url"
				type="url"
				label="Apple Music"
			/>
			<Field
				{ ...props }
				name="nwn_youtube_music_url"
				type="url"
				label="YouTube Music"
			/>
			<Field
				{ ...props }
				name="nwn_deezer_url"
				type="url"
				label="Deezer"
			/>
			<AudioField { ...props } />
		</>
	);
}

function EventFields( props ) {
	return (
		<>
			<Field
				{ ...props }
				name="nwn_event_date"
				type="datetime-local"
				label={ __( 'Date and time', 'nowayno-core' ) }
				help={ __(
					'Local time of the venue (site timezone).',
					'nowayno-core'
				) }
			/>
			<Field
				{ ...props }
				name="nwn_event_city"
				label={ __( 'City', 'nowayno-core' ) }
			/>
			<Field
				{ ...props }
				name="nwn_event_venue"
				label={ __( 'Venue', 'nowayno-core' ) }
			/>
			<Field
				{ ...props }
				name="nwn_event_ticket_url"
				type="url"
				label={ __( 'Tickets link', 'nowayno-core' ) }
			/>
			<Field
				{ ...props }
				name="nwn_event_status"
				as={ SelectControl }
				label={ __( 'Status', 'nowayno-core' ) }
				options={ toOptions( eventStatuses ) }
			/>
		</>
	);
}

function MemberFields( props ) {
	return (
		<Field
			{ ...props }
			name="nwn_member_role"
			label={ __( 'Role / instrument', 'nowayno-core' ) }
			help={ __(
				'Use the "Order" field to sort the line-up.',
				'nowayno-core'
			) }
		/>
	);
}

function VideoFields( props ) {
	return (
		<Field
			{ ...props }
			name="nwn_video_url"
			type="url"
			label={ __( 'YouTube link', 'nowayno-core' ) }
			help={ __(
				'The thumbnail is taken from YouTube unless you set one.',
				'nowayno-core'
			) }
		/>
	);
}

const PANELS = {
	nwn_release: ReleaseFields,
	nwn_event: EventFields,
	nwn_member: MemberFields,
	nwn_video: VideoFields,
};

function DetailsPanel() {
	const postType = useSelect(
		( select ) => select( editorStore ).getCurrentPostType(),
		[]
	);
	const [ meta, setMeta ] = useEntityProp( 'postType', postType, 'meta' );
	const Fields = PANELS[ postType ];

	if ( ! Fields ) {
		return null;
	}

	return (
		<PluginDocumentSettingPanel
			name="nowayno-details"
			title={ __( 'Details', 'nowayno-core' ) }
			className="nowayno-details-panel"
		>
			<div className="nowayno-details-panel__fields">
				<Fields meta={ meta } setMeta={ setMeta } />
			</div>
		</PluginDocumentSettingPanel>
	);
}

registerPlugin( 'nowayno-details', { render: DetailsPanel } );

/**
 * Mirrors NoWayNo\Core\release_binding_value() in PHP.
 */
registerBlockBindingsSource( {
	name: 'nowayno/release',
	usesContext: [ 'postId', 'postType' ],
	getValues( { select, context, bindings } ) {
		const isRelease =
			context?.postType === 'nwn_release' && context?.postId;
		// getEntityRecord triggers the fetch; the edited record adds unsaved changes.
		const record = isRelease
			? select( coreStore ).getEntityRecord(
					'postType',
					'nwn_release',
					context.postId
				) &&
				select( coreStore ).getEditedEntityRecord(
					'postType',
					'nwn_release',
					context.postId
				)
			: null;
		const meta = record?.meta || {};
		const type = releaseTypes[ meta.nwn_release_type ] || '';
		const year = meta.nwn_release_date
			? meta.nwn_release_date.slice( 0, 4 )
			: '';
		const values = {
			type,
			year,
			'meta-line': [ type, year ].filter( Boolean ).join( ' · ' ),
		};

		return Object.fromEntries(
			Object.entries( bindings ).map( ( [ attribute, { args } ] ) => [
				attribute,
				record
					? ( values[ args?.key ] ?? '' )
					: __( 'Release details', 'nowayno-core' ),
			] )
		);
	},
	canUserEditValue: () => false,
} );
