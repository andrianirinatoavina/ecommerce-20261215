# Security

- Serve the application with `public/` as the document root.
- Keep secrets out of source control and configure them in the hosting
  environment.
- The application disables Flight's HTTP method override and restricts native
  PHP views to `app/Views`.
- `SecurityHeadersMiddleware` adds a Content Security Policy and standard
  browser security headers. Keep the policy restrictive when adding assets.
- Escape every dynamic value rendered by a PHP view with
  `htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')`.
- `Strict-Transport-Security` is meaningful only when the site is served over
  HTTPS.
