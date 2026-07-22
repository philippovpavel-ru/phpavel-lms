/**
 * Shared panel for ordered post ID relationships.
 */
import { useState } from '@wordpress/element';
import { useSelect } from '@wordpress/data';
import apiFetch from '@wordpress/api-fetch';
import usePostMeta from '../hooks/use-post-meta';
import {
	Button,
	Spinner,
	TextControl,
	__experimentalVStack as VStack,
} from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';
import { store as coreDataStore } from '@wordpress/core-data';

function usePostTitle( postType, postId ) {
	return useSelect(
		( select ) => {
			if ( ! postId ) {
				return { title: null, isLoading: false };
			}

			const record = select( coreDataStore ).getEntityRecord(
				'postType',
				postType,
				postId
			);
			const isLoading = select( coreDataStore ).isResolving(
				'getEntityRecord',
				[ 'postType', postType, postId ]
			);

			if ( isLoading ) {
				return { title: null, isLoading: true };
			}

			if ( ! record ) {
				return { title: null, isLoading: false };
			}

			return {
				title: record.title?.rendered ?? `#${ postId }`,
				isLoading: false,
			};
		},
		[ postType, postId ]
	);
}

function SelectedItem( {
	postType,
	postId,
	index,
	total,
	onRemove,
	onMove,
	onDragStart,
	onDragOver,
	onDrop,
} ) {
	const { title, isLoading } = usePostTitle( postType, postId );
	const isMissing = ! isLoading && title === null;

	return (
		<div
			className="phpavel-lms-relationship-item"
			draggable
			onDragStart={ ( event ) => onDragStart( event, index ) }
			onDragOver={ ( event ) => {
				event.preventDefault();
				onDragOver( index );
			} }
			onDrop={ ( event ) => {
				event.preventDefault();
				onDrop( index );
			} }
			style={ {
				display: 'flex',
				alignItems: 'center',
				gap: '8px',
				padding: '8px',
				border: '1px solid #ddd',
				borderRadius: '4px',
				background: isMissing ? '#fff5f5' : '#fff',
				cursor: 'grab',
			} }
		>
			<span style={ { flex: 1 } }>
				{ isLoading && <Spinner /> }
				{ ! isLoading && isMissing
					? sprintf(
							/* translators: %d: post ID */
							__( 'Удалён (ID %d)', 'phpavel-lms-core' ),
							postId
					  )
					: null }
				{ ! isLoading && ! isMissing ? title : null }
			</span>
			<Button
				variant="secondary"
				size="small"
				onClick={ () => onMove( index, -1 ) }
				disabled={ index === 0 }
				label={ __( 'Вверх', 'phpavel-lms-core' ) }
			>
				↑
			</Button>
			<Button
				variant="secondary"
				size="small"
				onClick={ () => onMove( index, 1 ) }
				disabled={ index >= total - 1 }
				label={ __( 'Вниз', 'phpavel-lms-core' ) }
			>
				↓
			</Button>
			<Button
				variant="tertiary"
				isDestructive
				size="small"
				onClick={ () => onRemove( postId ) }
			>
				{ __( 'Удалить', 'phpavel-lms-core' ) }
			</Button>
		</div>
	);
}

export default function RelationshipPanel( {
	ownerPostType,
	metaKey,
	relatedPostType,
	createLabel,
	searchPlaceholder,
} ) {
	const [ ids, setIds ] = usePostMeta( ownerPostType, metaKey );
	const [ search, setSearch ] = useState( '' );
	const [ dragIndex, setDragIndex ] = useState( null );
	const [ isCreating, setIsCreating ] = useState( false );

	const selectedIds = Array.isArray( ids ) ? ids : [];

	useSelect(
		( select ) => {
			selectedIds.forEach( ( id ) => {
				select( coreDataStore ).getEntityRecord(
					'postType',
					relatedPostType,
					id
				);
			} );
			return null;
		},
		[ relatedPostType, selectedIds ]
	);

	const searchResults = useSelect(
		( select ) => {
			if ( search.length < 2 ) {
				return [];
			}

			return (
				select( coreDataStore ).getEntityRecords(
					'postType',
					relatedPostType,
					{
						search,
						per_page: 20,
						status: [ 'publish', 'draft', 'pending', 'private' ],
						_fields: 'id,title',
					}
				) ?? []
			);
		},
		[ relatedPostType, search ]
	);

	const isResolving = useSelect(
		( select ) => {
			if ( search.length < 2 ) {
				return false;
			}

			return select( coreDataStore ).isResolving( 'getEntityRecords', [
				'postType',
				relatedPostType,
				{
					search,
					per_page: 20,
					status: [ 'publish', 'draft', 'pending', 'private' ],
					_fields: 'id,title',
				},
			] );
		},
		[ relatedPostType, search ]
	);

	const addId = ( id ) => {
		if ( selectedIds.includes( id ) ) {
			return;
		}
		setIds( [ ...selectedIds, id ] );
		setSearch( '' );
	};

	const removeId = ( id ) => {
		setIds( selectedIds.filter( ( item ) => item !== id ) );
	};

	const moveItem = ( index, direction ) => {
		const nextIndex = index + direction;
		if ( nextIndex < 0 || nextIndex >= selectedIds.length ) {
			return;
		}

		const next = [ ...selectedIds ];
		const [ moved ] = next.splice( index, 1 );
		next.splice( nextIndex, 0, moved );
		setIds( next );
	};

	const handleDrop = ( targetIndex ) => {
		if ( dragIndex === null || dragIndex === targetIndex ) {
			setDragIndex( null );
			return;
		}

		const next = [ ...selectedIds ];
		const [ moved ] = next.splice( dragIndex, 1 );
		next.splice( targetIndex, 0, moved );
		setIds( next );
		setDragIndex( null );
	};

	const createRelated = async () => {
		setIsCreating( true );

		try {
			const created = await apiFetch( {
				path: `/wp/v2/${ relatedPostType }`,
				method: 'POST',
				data: {
					title: createLabel,
					status: 'draft',
				},
			} );

			if ( created?.id ) {
				addId( created.id );
			}
		} finally {
			setIsCreating( false );
		}
	};

	const availableResults = ( searchResults ?? [] ).filter(
		( item ) => ! selectedIds.includes( item.id )
	);

	return (
		<VStack spacing={ 3 }>
			{ selectedIds.length === 0 && (
				<p style={ { margin: 0, color: '#757575' } }>
					{ __( 'Ничего не выбрано.', 'phpavel-lms-core' ) }
				</p>
			) }

			{ selectedIds.map( ( id, index ) => (
				<SelectedItem
					key={ id }
					postType={ relatedPostType }
					postId={ id }
					index={ index }
					total={ selectedIds.length }
					onRemove={ removeId }
					onMove={ moveItem }
					onDragStart={ ( _event, idx ) => setDragIndex( idx ) }
					onDragOver={ () => {} }
					onDrop={ handleDrop }
				/>
			) ) }

			<TextControl
				__next40pxDefaultSize
				label={ __( 'Поиск', 'phpavel-lms-core' ) }
				value={ search }
				onChange={ setSearch }
				placeholder={ searchPlaceholder }
			/>

			{ isResolving && <Spinner /> }

			{ ! isResolving && availableResults.length > 0 && (
				<VStack spacing={ 1 }>
					{ availableResults.map( ( item ) => (
						<Button
							key={ item.id }
							variant="secondary"
							onClick={ () => addId( item.id ) }
							style={ { justifyContent: 'flex-start' } }
						>
							{ item.title?.rendered || `#${ item.id }` }
						</Button>
					) ) }
				</VStack>
			) }

			<Button
				variant="primary"
				onClick={ createRelated }
				isBusy={ isCreating }
				disabled={ isCreating }
			>
				{ createLabel }
			</Button>
		</VStack>
	);
}
