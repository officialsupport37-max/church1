# Requirements Document

## Introduction

The Church Web Application is a full-stack, production-ready web platform built with HTML5, CSS3, Vanilla JavaScript (with AJAX), PHP 8+, and SQLite. It follows a clean MVC architecture and provides two distinct surfaces: a public-facing website for congregation members and visitors, and a secure admin panel for church staff to manage all content. The system must be responsive (mobile-first), secure, accessible, and easy to maintain.

---

## Glossary

- **System**: The Church Web Application as a whole.
- **Public_Site**: The publicly accessible frontend website visible to all visitors.
- **Admin_Panel**: The password-protected backend dashboard accessible only to authenticated administrators.
- **Auth_Module**: The authentication subsystem responsible for admin login, session management, and logout.
- **Sermon_Manager**: The admin subsystem for creating, editing, and deleting sermon records.
- **Event_Manager**: The admin subsystem for creating, editing, and deleting event records.
- **Announcement_Manager**: The admin subsystem for creating, editing, and deleting announcements.
- **Gallery_Manager**: The admin subsystem for uploading and deleting media (images and videos).
- **Blog_Manager**: The admin subsystem for creating, editing, and deleting blog/devotional articles.
- **Message_Manager**: The admin subsystem for viewing contact form submissions.
- **Settings_Manager**: The admin subsystem for managing site-wide settings and admin users.
- **Contact_Form**: The public-facing form on the Contact page for visitor inquiries.
- **Donation_Form**: The public-facing form on the Giving page for donation confirmations.
- **Search_Module**: The subsystem providing site-wide search functionality.
- **Theme_Module**: The subsystem managing dark/light mode toggling.
- **Router**: The PHP MVC component that maps HTTP requests to the appropriate controller.
- **ORM_Layer**: The PHP data-access layer that abstracts SQLite queries.
- **Validator**: The server-side input validation and sanitization component.
- **Hasher**: The PHP component responsible for password hashing and verification using `password_hash` / `password_verify`.
- **Session_Manager**: The PHP component managing secure server-side sessions.
- **CSRF_Guard**: The component that generates and validates CSRF tokens on all state-changing forms.
- **Rate_Limiter**: The component that limits repeated failed login attempts.
- **File_Uploader**: The component that handles secure file uploads (images, audio, video).
- **Paginator**: The component that splits large result sets into pages.
- **Slug_Generator**: The component that converts titles into URL-friendly slugs.

---

## Requirements

---

### Requirement 1: Public Home Page

**User Story:** As a visitor, I want to see a welcoming home page with key church information, so that I can quickly understand the church's identity and find important content.

#### Acceptance Criteria

1. THE Public_Site SHALL display a hero section containing the church name, slogan, and a background image on the home page.
2. THE Public_Site SHALL display a welcome message section below the hero on the home page.
3. THE Public_Site SHALL display a preview of the three most recent upcoming events on the home page.
4. THE Public_Site SHALL display a preview of the three most recent sermons on the home page.
5. THE Public_Site SHALL display call-to-action buttons labeled "Join Us", "Watch Sermons", and "Give Online" on the home page, each linking to the corresponding page.
6. WHEN a visitor clicks a call-to-action button, THE Public_Site SHALL navigate the visitor to the corresponding page without a full page reload where applicable.

---

### Requirement 2: About Us Page

**User Story:** As a visitor, I want to learn about the church's history, mission, vision, and leadership, so that I can decide whether this community is right for me.

#### Acceptance Criteria

1. THE Public_Site SHALL display the church history text on the About Us page.
2. THE Public_Site SHALL display the church mission and vision statements on the About Us page.
3. THE Public_Site SHALL display each leadership team member with a photo, name, title, and biography on the About Us page.
4. WHEN a leadership team member has no photo uploaded, THE Public_Site SHALL display a default placeholder image in place of the missing photo.

---

### Requirement 3: Sermons Page

**User Story:** As a visitor, I want to browse, search, and filter sermons, so that I can find and watch or listen to messages that interest me.

#### Acceptance Criteria

1. THE Public_Site SHALL display a paginated list of sermons, each showing the title, preacher name, and date.
2. WHEN a sermon has an associated YouTube embed URL, THE Public_Site SHALL render an embedded YouTube player for that sermon.
3. WHEN a sermon has an uploaded audio file, THE Public_Site SHALL display a download link for the audio file on the sermon detail page.
4. WHEN a visitor submits a search query on the Sermons page, THE Search_Module SHALL return sermons whose title or preacher name contains the query string.
5. WHEN a visitor selects a filter (by preacher or date range), THE Public_Site SHALL display only sermons matching the selected filter criteria.
6. THE Paginator SHALL display sermons in pages of ten items per page on the Sermons list page.

---

### Requirement 4: Events Page

**User Story:** As a visitor, I want to view upcoming and past church events with full details, so that I can plan my attendance.

#### Acceptance Criteria

1. THE Public_Site SHALL display upcoming events in chronological ascending order on the Events page.
2. THE Public_Site SHALL display past events in a separate section in chronological descending order on the Events page.
3. WHEN a visitor clicks an event, THE Public_Site SHALL display an event detail page showing the title, date, time, location, and full description.
4. THE Public_Site SHALL visually distinguish upcoming events from past events on the Events list page.

---

### Requirement 5: Gallery Page

**User Story:** As a visitor, I want to browse the church's image and video gallery, so that I can see the community in action.

#### Acceptance Criteria

1. THE Public_Site SHALL display uploaded images in a responsive grid layout on the Gallery page.
2. WHEN a visitor clicks an image in the gallery, THE Public_Site SHALL display the image in a full-screen lightbox overlay.
3. THE Public_Site SHALL display a video gallery section on the Gallery page showing embedded or linked videos.
4. WHEN the gallery contains more than twenty items, THE Paginator SHALL split the gallery into pages of twenty items each.

---

### Requirement 6: Announcements Page

**User Story:** As a visitor, I want to read the latest church announcements, so that I stay informed about important notices.

#### Acceptance Criteria

1. THE Public_Site SHALL display announcements in reverse chronological order on the Announcements page.
2. WHEN an announcement is marked as important by an administrator, THE Public_Site SHALL visually highlight that announcement with a distinct style (e.g., a colored badge or border).
3. THE Public_Site SHALL display the announcement title, body text, and publication date for each announcement.

---

### Requirement 7: Blog / Devotionals Page

**User Story:** As a visitor, I want to read blog articles and devotionals, so that I can grow spiritually through written content.

#### Acceptance Criteria

1. THE Public_Site SHALL display a paginated list of published blog articles showing the title, author name, publication date, and an excerpt on the Blog page.
2. WHEN a visitor clicks a blog article, THE Public_Site SHALL display the full article content on a dedicated article detail page.
3. THE Paginator SHALL display blog articles in pages of ten items per page on the Blog list page.
4. WHEN an article is in draft status, THE Public_Site SHALL NOT display that article to unauthenticated visitors.

---

### Requirement 8: Contact Page

**User Story:** As a visitor, I want to send a message to the church and find contact information, so that I can get in touch easily.

#### Acceptance Criteria

1. THE Public_Site SHALL display a contact form with fields for name, email address, and message on the Contact page.
2. WHEN a visitor submits the Contact_Form with all required fields filled and a valid email address, THE System SHALL store the message in the database and display a success confirmation to the visitor.
3. IF a visitor submits the Contact_Form with a missing required field or an invalid email address, THEN THE Validator SHALL display an inline error message identifying the invalid field.
4. THE Public_Site SHALL display an embedded Google Maps iframe showing the church location on the Contact page.
5. THE Public_Site SHALL display the church phone number and email address on the Contact page.
6. THE CSRF_Guard SHALL validate a CSRF token on every Contact_Form submission.

---

### Requirement 9: Online Giving / Donations Page

**User Story:** As a visitor, I want to submit a donation confirmation, so that the church can acknowledge my giving.

#### Acceptance Criteria

1. THE Public_Site SHALL display a donation confirmation form on the Giving page.
2. WHEN a visitor submits the Donation_Form with a name, email address, and amount, THE System SHALL store the donation record in the database and display a thank-you confirmation to the visitor.
3. IF a visitor submits the Donation_Form with a missing required field or a non-positive amount, THEN THE Validator SHALL display an inline error message identifying the invalid field.
4. THE CSRF_Guard SHALL validate a CSRF token on every Donation_Form submission.

---

### Requirement 10: Footer

**User Story:** As a visitor, I want a consistent footer with navigation and social links, so that I can quickly access key pages and follow the church online.

#### Acceptance Criteria

1. THE Public_Site SHALL display a footer on every page containing social media links, quick navigation links, and a copyright notice.
2. WHEN a social media link is not configured in site settings, THE Public_Site SHALL hide that social media link from the footer.

---

### Requirement 11: Admin Authentication

**User Story:** As a church administrator, I want to securely log in and out of the admin panel, so that only authorized staff can manage content.

#### Acceptance Criteria

1. THE Auth_Module SHALL present a login form requiring a username and password to access the Admin_Panel.
2. WHEN an administrator submits valid credentials, THE Auth_Module SHALL create a secure server-side session and redirect the administrator to the Admin_Panel dashboard.
3. IF an administrator submits invalid credentials, THEN THE Auth_Module SHALL display an error message and increment the failed-attempt counter for that username.
4. WHEN an administrator has submitted five consecutive failed login attempts within ten minutes, THE Rate_Limiter SHALL block further login attempts from that username for fifteen minutes and display a lockout message.
5. THE Hasher SHALL store all admin passwords using PHP's `password_hash` function with the `PASSWORD_BCRYPT` algorithm.
6. WHEN an administrator clicks logout, THE Auth_Module SHALL destroy the server-side session and redirect the administrator to the login page.
7. WHILE an unauthenticated request is made to any Admin_Panel route, THE Auth_Module SHALL redirect the request to the login page.
8. THE CSRF_Guard SHALL validate a CSRF token on every login form submission.

---

### Requirement 12: Admin Dashboard

**User Story:** As a church administrator, I want an overview dashboard showing key statistics, so that I can quickly assess the state of the site's content.

#### Acceptance Criteria

1. THE Admin_Panel SHALL display the total count of sermons, events, announcements, blog articles, gallery items, and unread contact messages on the dashboard.
2. THE Admin_Panel SHALL display the five most recently received contact messages on the dashboard.
3. THE Admin_Panel SHALL display the five most recently created sermons on the dashboard.

---

### Requirement 13: Manage Sermons

**User Story:** As a church administrator, I want to add, edit, and delete sermons, so that the sermon library stays current.

#### Acceptance Criteria

1. THE Sermon_Manager SHALL provide a form to create a new sermon with fields for title, preacher name, date, description, YouTube embed URL, and audio file upload.
2. WHEN an administrator saves a new sermon, THE Slug_Generator SHALL generate a URL-friendly slug from the sermon title and store it with the sermon record.
3. WHEN an administrator uploads an audio file, THE File_Uploader SHALL accept only MP3 and M4A file formats and reject all other formats with an error message.
4. WHEN an administrator uploads an audio file larger than 50 MB, THE File_Uploader SHALL reject the file and display an error message stating the size limit.
5. THE Sermon_Manager SHALL allow an administrator to edit all fields of an existing sermon.
6. WHEN an administrator deletes a sermon, THE Sermon_Manager SHALL remove the sermon record and its associated uploaded audio file from the server.
7. THE Sermon_Manager SHALL display a paginated list of all sermons in the admin panel.

---

### Requirement 14: Manage Events

**User Story:** As a church administrator, I want to create, update, and delete events, so that the events calendar stays accurate.

#### Acceptance Criteria

1. THE Event_Manager SHALL provide a form to create a new event with fields for title, date, time, location, and description.
2. THE Event_Manager SHALL allow an administrator to edit all fields of an existing event.
3. WHEN an administrator deletes an event, THE Event_Manager SHALL remove the event record from the database.
4. THE Event_Manager SHALL display a paginated list of all events in the admin panel sorted by date descending.

---

### Requirement 15: Manage Announcements

**User Story:** As a church administrator, I want to post, edit, and delete announcements, so that the congregation receives timely notices.

#### Acceptance Criteria

1. THE Announcement_Manager SHALL provide a form to create a new announcement with fields for title, body text, publication date, and an "important" flag.
2. THE Announcement_Manager SHALL allow an administrator to edit all fields of an existing announcement.
3. WHEN an administrator deletes an announcement, THE Announcement_Manager SHALL remove the announcement record from the database.
4. THE Announcement_Manager SHALL display a paginated list of all announcements in the admin panel sorted by publication date descending.

---

### Requirement 16: Manage Gallery

**User Story:** As a church administrator, I want to upload and delete gallery images and videos, so that the gallery reflects current church life.

#### Acceptance Criteria

1. THE Gallery_Manager SHALL provide an upload form accepting JPEG, PNG, GIF, and WebP image files.
2. WHEN an administrator uploads an image larger than 10 MB, THE File_Uploader SHALL reject the file and display an error message stating the size limit.
3. THE Gallery_Manager SHALL allow an administrator to add a video gallery item by providing an embed URL and a caption.
4. WHEN an administrator deletes a gallery image, THE Gallery_Manager SHALL remove the image record from the database and delete the image file from the server.
5. THE Gallery_Manager SHALL display a paginated grid of all gallery items in the admin panel.

---

### Requirement 17: Manage Blog Posts

**User Story:** As a church administrator, I want to create, edit, and delete blog articles and devotionals, so that the blog content stays fresh and relevant.

#### Acceptance Criteria

1. THE Blog_Manager SHALL provide a form to create a new article with fields for title, content (rich text), author name, publication date, and status (draft or published).
2. THE Blog_Manager SHALL allow an administrator to edit all fields of an existing article.
3. WHEN an administrator deletes an article, THE Blog_Manager SHALL remove the article record from the database.
4. WHEN an administrator saves a new article, THE Slug_Generator SHALL generate a URL-friendly slug from the article title and store it with the article record.
5. THE Blog_Manager SHALL display a paginated list of all articles in the admin panel sorted by publication date descending.

---

### Requirement 18: Manage Contact Messages

**User Story:** As a church administrator, I want to view messages submitted through the contact form, so that I can respond to visitor inquiries.

#### Acceptance Criteria

1. THE Message_Manager SHALL display a paginated list of all contact form submissions in the admin panel sorted by submission date descending.
2. THE Message_Manager SHALL display each message with the sender's name, email address, message body, and submission timestamp.
3. WHEN an administrator views a message, THE Message_Manager SHALL mark that message as read and update its status in the database.
4. THE Admin_Panel dashboard SHALL display the count of unread messages as a badge on the Messages navigation item.

---

### Requirement 19: Site Settings

**User Story:** As a church administrator, I want to manage site-wide settings and admin users, so that the site reflects current church information.

#### Acceptance Criteria

1. THE Settings_Manager SHALL provide a form to update the church name, tagline, contact email, contact phone number, physical address, and Google Maps embed code.
2. WHEN an administrator uploads a new church logo, THE File_Uploader SHALL accept only JPEG, PNG, and WebP formats and reject all other formats with an error message.
3. THE Settings_Manager SHALL provide a form to create a new admin user with a username, email address, and password.
4. WHEN an administrator creates a new admin user, THE Hasher SHALL hash the password using `password_hash` with `PASSWORD_BCRYPT` before storing it.
5. THE Settings_Manager SHALL allow an administrator to update the social media links (Facebook, Twitter/X, Instagram, YouTube) stored in site settings.
6. WHEN an administrator saves site settings, THE System SHALL apply the updated values to all public-facing pages immediately on the next page load.

---

### Requirement 20: Search Functionality

**User Story:** As a visitor, I want to search across sermons, events, blog articles, and announcements, so that I can quickly find relevant content.

#### Acceptance Criteria

1. THE Public_Site SHALL display a search input in the site navigation accessible on every page.
2. WHEN a visitor submits a search query of at least two characters, THE Search_Module SHALL return matching results from sermons, events, blog articles, and announcements.
3. THE Search_Module SHALL display results grouped by content type (Sermons, Events, Blog, Announcements) on the search results page.
4. WHEN a search query returns no results, THE Search_Module SHALL display a "No results found" message.
5. IF a visitor submits a search query shorter than two characters, THEN THE Search_Module SHALL display a validation message asking for a longer query.

---

### Requirement 21: Dark / Light Mode Toggle

**User Story:** As a visitor, I want to toggle between dark and light display modes, so that I can read the site comfortably in different lighting conditions.

#### Acceptance Criteria

1. THE Public_Site SHALL display a dark/light mode toggle button in the site navigation accessible on every page.
2. WHEN a visitor clicks the toggle button, THE Theme_Module SHALL switch the site between dark mode and light mode without a full page reload.
3. THE Theme_Module SHALL persist the visitor's mode preference in the browser's `localStorage` so that the preference is restored on subsequent visits.
4. WHEN a visitor visits the site for the first time with no stored preference, THE Theme_Module SHALL apply the mode that matches the visitor's operating system preference (`prefers-color-scheme`).

---

### Requirement 22: Security and Data Integrity

**User Story:** As a system operator, I want the application to follow security best practices, so that user data and admin access are protected.

#### Acceptance Criteria

1. THE Validator SHALL sanitize all user-supplied input before it is used in database queries or rendered in HTML output.
2. THE ORM_Layer SHALL use parameterized queries (prepared statements) for all database interactions to prevent SQL injection.
3. THE CSRF_Guard SHALL generate a unique CSRF token per session and validate it on all state-changing HTTP POST requests.
4. THE System SHALL set the `HttpOnly` and `Secure` flags on all session cookies.
5. THE System SHALL set a `Content-Security-Policy` HTTP response header on all pages.
6. THE File_Uploader SHALL validate file MIME types server-side and store uploaded files outside the web root or in a directory with execution disabled.
7. THE Auth_Module SHALL regenerate the session ID upon successful login to prevent session fixation attacks.

---

### Requirement 23: Responsive Design and Accessibility

**User Story:** As a visitor using any device, I want the site to be readable and usable on mobile, tablet, and desktop screens, so that I have a consistent experience regardless of device.

#### Acceptance Criteria

1. THE Public_Site SHALL use a mobile-first responsive layout built with Bootstrap 5 that adapts to screen widths of 320 px, 768 px, and 1200 px and above.
2. THE Public_Site SHALL achieve a Lighthouse mobile performance score of 70 or above on the home page.
3. THE Public_Site SHALL include `alt` text on all `<img>` elements.
4. THE Public_Site SHALL ensure all interactive elements (buttons, links, form fields) are keyboard-navigable and have visible focus indicators.
5. THE Public_Site SHALL use semantic HTML5 elements (`<header>`, `<nav>`, `<main>`, `<article>`, `<section>`, `<footer>`) throughout all pages.

---

### Requirement 24: MVC Architecture and Code Quality

**User Story:** As a developer maintaining the application, I want the codebase to follow a clean MVC structure, so that it is easy to understand, extend, and debug.

#### Acceptance Criteria

1. THE Router SHALL map all incoming HTTP requests to a corresponding Controller class method based on the URL path and HTTP method.
2. THE System SHALL separate presentation logic (Views) from business logic (Controllers) and data access logic (Models/ORM_Layer).
3. THE System SHALL use PHP autoloading (PSR-4 compatible) so that class files are loaded automatically without manual `require` statements.
4. THE System SHALL store all environment-specific configuration (database path, upload directory, session secret) in a single configuration file that is excluded from version control.
5. THE ORM_Layer SHALL provide create, read, update, and delete operations for each database entity (sermons, events, announcements, gallery items, blog articles, contact messages, donations, admin users, site settings).
