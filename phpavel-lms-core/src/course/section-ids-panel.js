import RelationshipPanel from '../components/relationship-panel';
import { __ } from '@wordpress/i18n';

export default function SectionIdsPanel() {
	return (
		<RelationshipPanel
			ownerPostType="course"
			metaKey="phpavel_lms_section_ids"
			relatedPostType="section"
			createLabel={ __( 'Создать раздел', 'phpavel-lms-core' ) }
			searchPlaceholder={ __(
				'Искать разделы…',
				'phpavel-lms-core'
			) }
		/>
	);
}
