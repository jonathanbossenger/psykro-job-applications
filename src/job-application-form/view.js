/* global psykroJobAppData */
document.addEventListener( 'DOMContentLoaded', function () {
	const containers = document.querySelectorAll(
		'.wp-block-psykro-job-application-form .job-application-form-container'
	);

	containers.forEach( function ( container, index ) {
		// Generate unique ID for this form instance
		const formId = `job-application-form-${ index }`;
		const fullNameId = `full-name-${ index }`;
		const emailId = `email-${ index }`;
		const phoneId = `phone-${ index }`;
		const resumeId = `resume-${ index }`;

		// Create form HTML
		const formHTML = `
			<form class="job-application-form" id="${ formId }">
				<div class="form-field">
					<label for="${ fullNameId }">Full Name *</label>
					<input type="text" id="${ fullNameId }" name="fullName" required />
				</div>
				<div class="form-field">
					<label for="${ emailId }">Email Address *</label>
					<input type="email" id="${ emailId }" name="email" required />
				</div>
				<div class="form-field">
					<label for="${ phoneId }">Phone Number *</label>
					<input type="tel" id="${ phoneId }" name="phone" required />
				</div>
				<div class="form-field">
					<label for="${ resumeId }">Resume (PDF only) *</label>
					<input type="file" id="${ resumeId }" name="resume" accept=".pdf" required />
				</div>
				<div class="form-messages"></div>
				<button type="submit" class="submit-button">Submit Application</button>
			</form>
		`;

		container.innerHTML = formHTML;

		const form = container.querySelector( '.job-application-form' );
		const messagesDiv = container.querySelector( '.form-messages' );

		form.addEventListener( 'submit', async function ( e ) {
			e.preventDefault();

			// Clear previous messages
			messagesDiv.innerHTML = '';
			messagesDiv.className = 'form-messages';

			// Get form data
			const formData = new FormData( form );
			formData.append( 'action', 'psykro_submit_job_application' );
			formData.append( 'nonce', psykroJobAppData.nonce );

			// Disable submit button
			const submitButton = form.querySelector( 'button[type="submit"]' );
			submitButton.disabled = true;
			submitButton.textContent = 'Submitting...';

			try {
				const response = await fetch( psykroJobAppData.ajaxUrl, {
					method: 'POST',
					body: formData,
				} );

				const data = await response.json();

				if ( data.success ) {
					messagesDiv.className = 'form-messages success';
					messagesDiv.textContent = data.data.message;
					form.reset();
				} else {
					messagesDiv.className = 'form-messages error';
					messagesDiv.textContent = data.data.message;
				}
			} catch ( error ) {
				messagesDiv.className = 'form-messages error';
				messagesDiv.textContent =
					'An error occurred. Please try again.';
			} finally {
				submitButton.disabled = false;
				submitButton.textContent = 'Submit Application';
			}
		} );
	} );
} );
