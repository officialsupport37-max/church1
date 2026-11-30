# Smoke Test Checklist

## Public Pages
- [ ] Home page loads with hero, events, sermons sections
- [ ] About page shows history, mission, vision, leadership
- [ ] Sermons page shows paginated list with filter bar
- [ ] Sermon detail page shows YouTube embed and/or audio player
- [ ] Events page shows upcoming (colored border) and past (muted) sections
- [ ] Event detail page shows full details in definition list
- [ ] Gallery page shows image grid with lightbox on click
- [ ] Announcements page shows important badge on flagged items
- [ ] Blog page shows paginated articles with excerpts
- [ ] Blog detail page shows full article
- [ ] Contact page shows two-column layout with map
- [ ] Giving page shows centered donation form
- [ ] Search returns grouped results for query >= 2 chars
- [ ] Search shows "No results found" for unmatched query
- [ ] Search shows validation message for query < 2 chars

## Theme
- [ ] Dark/light toggle switches theme without page reload
- [ ] Theme persists across page reloads (localStorage)
- [ ] First visit uses OS prefers-color-scheme

## Admin Panel
- [ ] Login form shows at /admin/login
- [ ] Valid credentials redirect to dashboard
- [ ] 5 failed logins show lockout message
- [ ] Dashboard shows stat cards and recent items
- [ ] Create/edit/delete sermon works
- [ ] Create/edit/delete event works
- [ ] Create/edit/delete announcement works
- [ ] Upload gallery image works
- [ ] Add video embed works
- [ ] Create/edit/delete blog post works
- [ ] Contact messages list shows unread highlighted
- [ ] Viewing message marks it as read
- [ ] Site settings form saves correctly
- [ ] Logout destroys session

## Security
- [ ] POST without CSRF token returns 403
- [ ] Unauthenticated /admin/* redirects to login
- [ ] 5 failed logins trigger 15-minute lockout
- [ ] Uploaded files stored outside web root
- [ ] All output HTML-escaped (no XSS)
