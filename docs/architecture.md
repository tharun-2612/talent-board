# Talent Board Architecture

```mermaid
flowchart TD
    User[Candidate / Employer] --> Theme[Talent Board Theme]
    Theme --> Forms[Frontend Forms]
    Theme --> Ajax[AJAX Search + Favorites]
    Forms --> Core[Talent Board Core Plugin]
    Ajax --> Core
    Core --> CPTs[Jobs / Companies / Applications]
    Core --> Tax[Categories / Locations]
    Core --> UserMeta[Saved Jobs + Roles]
    Core --> Email[wp_mail Templates]
    Core --> REST[REST API]
```

## Separation of Concerns

- Theme: presentation, templates, dashboard UI, job cards, frontend interactions.
- Plugin: data model, custom post types, roles, form handling, security, emails, REST API, favorites.
- Docker: reproducible local WordPress environment for reviewers and recruiters.

## Security Notes

- Nonces protect frontend form and AJAX actions.
- Input is sanitized before persistence.
- Template output is escaped.
- Honeypot fields and transient rate limits reduce form spam.
- Employer job actions verify ownership before edits, closes, or deletes.
