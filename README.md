# Psykro Job Applications

A WordPress plugin for managing job applications with a custom applicant user role and block-embedded form submission.

## Features

- **Custom User Role**: Adds an "Applicant" user role for managing user access
- **Gutenberg Block**: A job application form block that can be embedded on any page
- **Secure File Upload**: PDF resume upload with validation
- **Admin Dashboard**: Custom post type interface for reviewing and managing applications
- **Authentication Required**: Only logged-in applicants can submit applications
- **Responsive Design**: Mobile-friendly form with modern styling

## Requirements

- **WordPress**: 6.8 or higher
- **PHP**: 8.1 or higher
- **Node.js**: 20.19.5 or higher (for development)
- **npm**: 10.8.2 or higher (for development)
- **Composer**: 2.8.12 or higher (for development)

## Installation

### From ZIP File

1. Download the plugin ZIP file
2. In WordPress admin, go to Plugins → Add New → Upload Plugin
3. Choose the ZIP file and click Install Now
4. Activate the plugin

### From Source

1. Clone this repository into your WordPress plugins directory:
   ```bash
   cd wp-content/plugins/
   git clone https://github.com/jonathanbossenger/psykro-job-applications.git
   ```

2. Install dependencies and build:
   ```bash
   cd psykro-job-applications
   npm install
   composer install --no-interaction
   npm run build
   ```

3. Activate the plugin in WordPress admin

## Usage

### For Site Administrators

1. **Creating Applicant Users**:
   - Go to Users → Add New
   - Fill in user details
   - Select "Applicant" as the role
   - Save the user

2. **Adding the Application Form**:
   - Create or edit a page
   - Add the "Job Application Form" block from the block inserter
   - Publish the page

3. **Managing Applications**:
   - Go to "Job Applications" in the WordPress admin menu
   - View all submitted applications
   - Each application shows:
     - Applicant name
     - Email address
     - Phone number
     - Link to view uploaded resume
     - Submission date

### For Applicants

1. **Registering** (if enabled by admin):
   - Register a new account on the site
   - Contact admin to be assigned the "Applicant" role

2. **Submitting an Application**:
   - Log in to the site
   - Navigate to the page with the application form
   - Fill in required fields:
     - Full Name
     - Email Address
     - Phone Number
   - Upload resume (PDF only)
   - Click "Submit Application"

## Development

### Setup Development Environment

```bash
# Install dependencies
npm install
composer install --no-interaction

# Start development build with hot reload
npm run start

# Or build for production
npm run build
```

### Available Scripts

- `npm run build` - Production build with minification
- `npm run start` - Development build with watch mode
- `npm run format` - Auto-format code with Prettier
- `npm run lint:js` - Lint JavaScript files
- `npm run lint:css` - Lint CSS/SCSS files
- `npm run plugin-zip` - Create distributable ZIP file

### Code Quality

Before committing changes, run:

```bash
npm run format
npm run lint:js
npm run lint:css
npm run build
```

For PHP linting:
```bash
./vendor/bin/phpcs psykro-job-applications.php
```

### Project Structure

```
psykro-job-applications/
├── .editorconfig              # Editor configuration
├── .gitignore                 # Git ignore rules
├── composer.json              # PHP dependencies
├── package.json               # npm dependencies and scripts
├── psykro-job-applications.php # Main plugin file
├── src/                       # Source files
│   └── job-application-form/  # Form block source
│       ├── block.json         # Block metadata
│       ├── index.js           # Block registration
│       ├── edit.js            # Editor component
│       ├── save.js            # Save component
│       ├── view.js            # Front-end JavaScript
│       ├── editor.scss        # Editor styles
│       └── style.scss         # Front-end styles
└── build/                     # Generated files (auto-created)
    ├── blocks-manifest.php    # Block manifest
    └── job-application-form/  # Built block files
```

## Security

- **Nonce Verification**: All form submissions are verified with WordPress nonces
- **File Type Validation**: Only PDF files are accepted for resume uploads
- **User Authentication**: Forms can only be submitted by logged-in applicants
- **Data Sanitization**: All user input is sanitized before saving
- **Capability Checks**: Admin functions are restricted to appropriate user roles

## Troubleshooting

### Form Not Displaying

- Ensure the user is logged in
- Verify the user has the "Applicant" role
- Check that JavaScript is enabled in the browser

### Upload Failing

- Verify the file is a PDF
- Check file size limits in PHP configuration
- Ensure the uploads directory is writable

### Build Errors

- Run `npm install` to ensure all dependencies are installed
- Delete `node_modules` and run `npm install` again
- Check Node.js version meets requirements

## Support

For issues, questions, or contributions, please visit:
https://github.com/jonathanbossenger/psykro-job-applications

## License

This plugin is licensed under the GPL-2.0-or-later license.

## Changelog

### 1.0.0
- Initial release
- Custom "Applicant" user role
- Job application form Gutenberg block
- PDF resume upload
- Admin dashboard for managing applications
