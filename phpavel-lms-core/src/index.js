import { registerPlugin } from '@wordpress/plugins';
import { PluginDocumentSettingPanel } from '@wordpress/editor';
import { useSelect } from '@wordpress/data';
import { __ } from '@wordpress/i18n';

import SectionIdsPanel from './course/section-ids-panel';
import LessonIdsPanel from './section/lesson-ids-panel';
import DurationPanel from './lesson/duration-panel';
import VideoSourcesPanel from './lesson/video-sources-panel';
import MaterialsPanel from './lesson/materials-panel';

function CourseDocumentPanels() {
	const postType = useSelect(
		( select ) => select( 'core/editor' ).getCurrentPostType(),
		[]
	);

	if ( postType !== 'course' ) {
		return null;
	}

	return (
		<PluginDocumentSettingPanel
			name="phpavel-lms-course-sections"
			title={ __( 'Разделы', 'phpavel-lms-core' ) }
			className="phpavel-lms-course-sections-panel"
		>
			<SectionIdsPanel />
		</PluginDocumentSettingPanel>
	);
}

function SectionDocumentPanels() {
	const postType = useSelect(
		( select ) => select( 'core/editor' ).getCurrentPostType(),
		[]
	);

	if ( postType !== 'section' ) {
		return null;
	}

	return (
		<PluginDocumentSettingPanel
			name="phpavel-lms-section-lessons"
			title={ __( 'Уроки', 'phpavel-lms-core' ) }
			className="phpavel-lms-section-lessons-panel"
		>
			<LessonIdsPanel />
		</PluginDocumentSettingPanel>
	);
}

function LessonDocumentPanels() {
	const postType = useSelect(
		( select ) => select( 'core/editor' ).getCurrentPostType(),
		[]
	);

	if ( postType !== 'lesson' ) {
		return null;
	}

	return (
		<>
			<PluginDocumentSettingPanel
				name="phpavel-lms-lesson-duration"
				title={ __( 'Длительность', 'phpavel-lms-core' ) }
			>
				<DurationPanel />
			</PluginDocumentSettingPanel>
			<PluginDocumentSettingPanel
				name="phpavel-lms-lesson-video"
				title={ __( 'Видеоисточники', 'phpavel-lms-core' ) }
			>
				<VideoSourcesPanel />
			</PluginDocumentSettingPanel>
			<PluginDocumentSettingPanel
				name="phpavel-lms-lesson-materials"
				title={ __( 'Материалы', 'phpavel-lms-core' ) }
			>
				<MaterialsPanel />
			</PluginDocumentSettingPanel>
		</>
	);
}

registerPlugin( 'phpavel-lms-course', {
	render: CourseDocumentPanels,
} );

registerPlugin( 'phpavel-lms-section', {
	render: SectionDocumentPanels,
} );

registerPlugin( 'phpavel-lms-lesson', {
	render: LessonDocumentPanels,
} );
