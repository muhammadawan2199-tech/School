# Changelog

## v1.0.0 - Phase 1 (Foundation)

- First-run web installer at `/install`: server check, MySQL verification, automatic `.env`, migrations, Super Admin creation, permanent lock.
- Login with email or username, remember me, login throttling, active/inactive accounts.
- Roles: admin, accountant, teacher, parent, student. Permission table with per-role assignment.
- Dashboard with user counts and recent activity.
- Settings stored in MySQL: school profile, logo, currency, timezone, date format, SMTP with encrypted password and test email.
- System Update screen: check GitHub releases, preflight checks, backup, apply, automatic rollback.
- Activity log table.

## Planned

- v1.1.0 Phase 2: Classes, sections, subjects, students, guardians (auto parent login), staff.
- v1.2.0 Phase 3: Attendance, timetable, teacher panel.
- v1.3.0 Phase 4: Fees, challans, accounts, transport.
- v1.4.0 Phase 5: Exams, result cards, library, notices, reports.
- v1.5.0 Phase 6: Parent/student PWA, REST API, Flutter app.
