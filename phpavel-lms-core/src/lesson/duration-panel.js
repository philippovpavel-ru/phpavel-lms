import { __experimentalNumberControl as NumberControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import usePostMeta from '../hooks/use-post-meta';

export default function DurationPanel() {
	const [ duration, setDuration ] = usePostMeta(
		'lesson',
		'phpavel_lms_duration'
	);

	return (
		<NumberControl
			__next40pxDefaultSize
			label={ __( 'Длительность (мин.)', 'phpavel-lms-core' ) }
			value={ duration ?? 0 }
			min={ 0 }
			onChange={ ( value ) => setDuration( parseInt( value, 10 ) || 0 ) }
		/>
	);
}
