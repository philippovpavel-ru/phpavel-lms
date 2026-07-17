import { registerBlockType } from '@wordpress/blocks';

import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';

import './style.scss';
import './editor.scss';
import metadata from './block.json';

registerBlockType( metadata.name, {
	edit: () => {
		return (
			<p { ...useBlockProps() }>
				{ __( 'Lms Blocks – hello from the editor!', 'lms-blocks' ) }
			</p>
		);
	},
	save: () => {
		return (
			<p { ...useBlockProps.save() }>
				{ 'Lms Blocks – hello from the saved content!' }
			</p>
		);
	},
} );
