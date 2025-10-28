import { useBlockProps } from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';
import './editor.scss';

export default function Edit() {
	const blockProps = useBlockProps();

	return (
		<div { ...blockProps }>
			<div className="job-application-form-preview">
				<h3>
					{ __( 'Job Application Form', 'psykro-job-applications' ) }
				</h3>
				<p className="description">
					{ __(
						'This form will be displayed to authenticated applicants on the front-end.',
						'psykro-job-applications'
					) }
				</p>
				<div className="form-preview">
					<div className="form-field">
						<label htmlFor="preview-full-name">
							{ __( 'Full Name', 'psykro-job-applications' ) }
						</label>
						<input type="text" id="preview-full-name" disabled />
					</div>
					<div className="form-field">
						<label htmlFor="preview-email">
							{ __( 'Email Address', 'psykro-job-applications' ) }
						</label>
						<input type="email" id="preview-email" disabled />
					</div>
					<div className="form-field">
						<label htmlFor="preview-phone">
							{ __( 'Phone Number', 'psykro-job-applications' ) }
						</label>
						<input type="tel" id="preview-phone" disabled />
					</div>
					<div className="form-field">
						<label htmlFor="preview-resume">
							{ __( 'Resume (PDF)', 'psykro-job-applications' ) }
						</label>
						<input type="file" id="preview-resume" disabled />
					</div>
					<button type="button" disabled className="submit-button">
						{ __(
							'Submit Application',
							'psykro-job-applications'
						) }
					</button>
				</div>
			</div>
		</div>
	);
}
