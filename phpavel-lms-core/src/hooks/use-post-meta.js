/**
 * Read/write a single post meta key via useEntityProp( ..., 'meta' ).
 */
import { useCallback } from '@wordpress/element';
import { useEntityProp } from '@wordpress/core-data';

export default function usePostMeta( postType, metaKey ) {
	const [ meta, setMeta ] = useEntityProp( 'postType', postType, 'meta' );

	const value = meta?.[ metaKey ];

	const setValue = useCallback(
		( newValue ) => {
			setMeta( {
				...( meta || {} ),
				[ metaKey ]: newValue,
			} );
		},
		[ meta, metaKey, setMeta ]
	);

	return [ value, setValue ];
}
