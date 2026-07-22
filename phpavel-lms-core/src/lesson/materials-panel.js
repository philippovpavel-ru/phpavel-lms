import { MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import {
	Button,
	SelectControl,
	TextControl,
	__experimentalVStack as VStack,
} from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import usePostMeta from '../hooks/use-post-meta';

function emptyMaterial() {
	return {
		title: __( 'Исходники', 'phpavel-lms-core' ),
		type: 'external',
		url: '',
		attachment_id: 0,
	};
}

export default function MaterialsPanel() {
	const [ materials, setMaterials ] = usePostMeta(
		'lesson',
		'phpavel_lms_materials'
	);

	const items = Array.isArray( materials ) ? materials : [];

	const updateItem = ( index, patch ) => {
		const next = items.map( ( item, i ) =>
			i === index ? { ...item, ...patch } : item
		);
		setMaterials( next );
	};

	const addItem = () => {
		setMaterials( [ ...items, emptyMaterial() ] );
	};

	const removeItem = ( index ) => {
		setMaterials( items.filter( ( _item, i ) => i !== index ) );
	};

	const handleTypeChange = ( index, type ) => {
		updateItem( index, { type, url: '', attachment_id: 0 } );
	};

	return (
		<VStack spacing={ 3 }>
			{ items.length === 0 && (
				<p style={ { margin: 0, color: '#757575' } }>
					{ __( 'Материалы не добавлены.', 'phpavel-lms-core' ) }
				</p>
			) }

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
							updateItem( index, { title: value } )
						}
					/>
					<SelectControl
						label={ __( 'Тип', 'phpavel-lms-core' ) }
						value={ item.type }
						options={ [
							{
								label: __( 'Внешняя ссылка', 'phpavel-lms-core' ),
								value: 'external',
							},
							{
								label: __( 'Загрузка', 'phpavel-lms-core' ),
								value: 'upload',
							},
						] }
						onChange={ ( value ) =>
							handleTypeChange( index, value )
						}
					/>

					{ item.type === 'external' ? (
						<TextControl
							__next40pxDefaultSize
							label={ __( 'URL', 'phpavel-lms-core' ) }
							value={ item.url }
							onChange={ ( value ) =>
								updateItem( index, { url: value } )
							}
							type="url"
						/>
					) : (
						<MediaUploadCheck>
							<MediaUpload
								onSelect={ ( media ) =>
									updateItem( index, {
										attachment_id: media.id,
									} )
								}
								allowedTypes={ [
									'application',
									'image',
									'video',
									'audio',
									'text',
								] }
								value={ item.attachment_id || undefined }
								render={ ( { open } ) => (
									<VStack spacing={ 1 }>
										<Button variant="secondary" onClick={ open }>
											{ item.attachment_id
												? __(
														'Заменить файл',
														'phpavel-lms-core'
												  )
												: __(
														'Выбрать файл',
														'phpavel-lms-core'
												  ) }
										</Button>
										{ item.attachment_id > 0 && (
											<p style={ { margin: 0, fontSize: '12px' } }>
												{ __(
													'ID вложения:',
													'phpavel-lms-core'
												) }{ ' ' }
												{ item.attachment_id }
											</p>
										) }
									</VStack>
								) }
							/>
						</MediaUploadCheck>
					) }

					<Button
						variant="tertiary"
						isDestructive
						onClick={ () => removeItem( index ) }
					>
						{ __( 'Удалить материал', 'phpavel-lms-core' ) }
					</Button>
				</VStack>
			) ) }

			<Button variant="secondary" onClick={ addItem }>
				{ __( 'Добавить материал', 'phpavel-lms-core' ) }
			</Button>
		</VStack>
	);
}
