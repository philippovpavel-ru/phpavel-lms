import { registerBlockType } from '@wordpress/blocks';

import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';

import './style.scss';
import './editor.scss';
import metadata from './block.json';

registerBlockType( metadata.name, {
	edit: () => {
		return (
			<div { ...useBlockProps() }>
				{ __( 'Base Dynamic – hello from the editor!', 'phpavel-lms-blocks' ) }
			</div>
		);
	},
	save: () => null
} );
