import RelationshipPanel from '../components/relationship-panel';
import { __ } from '@wordpress/i18n';

export default function LessonIdsPanel() {
	return (
		<RelationshipPanel
			ownerPostType="section"
			metaKey="phpavel_lms_lesson_ids"
			relatedPostType="lesson"
			createLabel={ __( 'Создать урок', 'phpavel-lms-core' ) }
			searchPlaceholder={ __( 'Искать уроки…', 'phpavel-lms-core' ) }
		/>
	);
}
