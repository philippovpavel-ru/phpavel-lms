import {
	Button,
	TextControl,
	TextareaControl,
	__experimentalVStack as VStack,
} from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import usePostMeta from '../hooks/use-post-meta';

const DEFAULT_SOURCES = [
	{ title: 'YouTube', iframe: '' },
	{ title: 'VK', iframe: '' },
];

function resolveSources( sources ) {
	return Array.isArray( sources ) && sources.length > 0
		? sources
		: DEFAULT_SOURCES;
}

export default function VideoSourcesPanel() {
	const [ sources, setSources ] = usePostMeta(
		'lesson',
		'phpavel_lms_video_sources'
	);

	const items = resolveSources( sources );

	const updateItem = ( index, field, value ) => {
		const next = items.map( ( item, i ) =>
			i === index ? { ...item, [ field ]: value } : item
		);
		setSources( next );
	};

	const addItem = () => {
		setSources( [ ...items, { title: '', iframe: '' } ] );
	};

	const removeItem = ( index ) => {
		setSources( items.filter( ( _item, i ) => i !== index ) );
	};

	return (
		<VStack spacing={ 3 }>
			{ items.map( ( item, index ) => (
				<VStack
					key={ index }
					spacing={ 2 }
					style={ {
						padding: '12px',
						border: '1px solid #ddd',
						borderRadius: '4px',
					} }
				>
					<TextControl
						__next40pxDefaultSize
						label={ __( 'Название', 'phpavel-lms-core' ) }
						value={ item.title }
						onChange={ ( value ) =>
							updateItem( index, 'title', value )
						}
					/>
					<TextareaControl
						label={ __( 'Iframe-код', 'phpavel-lms-core' ) }
						value={ item.iframe }
						onChange={ ( value ) =>
							updateItem( index, 'iframe', value )
						}
						rows={ 4 }
					/>
					<Button
						variant="tertiary"
						isDestructive
						onClick={ () => removeItem( index ) }
					>
						{ __( 'Удалить источник', 'phpavel-lms-core' ) }
					</Button>
				</VStack>
			) ) }

			<Button variant="secondary" onClick={ addItem }>
				{ __( 'Добавить источник', 'phpavel-lms-core' ) }
			</Button>
		</VStack>
	);
}
