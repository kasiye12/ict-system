# Helpdesk Employee Workflow Update

## Included
- Employee identity and department are displayed from the signed-in employee profile on the new request screen.
- Non-ICT employees cannot submit a different department: the server always saves the department linked to their user account.
- ICT roles (Admin, ICT Manager, ICT Officer, ICT Technician) retain department selection for requests they log on behalf of a department.
- Helpdesk list search now filters by ticket number and request description.
- Employees can confirm a resolved request; confirmation records the employee and timestamp, changes status to `closed`, and adds a ticket history entry.
- The employee Helpdesk request form has no quantity field. Inventory quantity fields elsewhere in the system are unchanged.

## Workflow
1. Employee signs in and opens Helpdesk > New Ticket.
2. Name, email, and department are displayed from the employee account. Department is not editable for non-ICT users.
3. Employee chooses project site, issue category, priority and impact, then describes the issue.
4. Ticket is created as Open and ICT management receives the existing new-ticket notification.
5. ICT reviews, assigns a technician, and updates status/resolution through the existing management panel.
6. When marked Resolved, the employee can confirm the fix. Confirmation closes the ticket and is recorded in the activity timeline.

## Apply
1. Back up the existing project and database.
2. Merge these files into the matching locations in your Laravel project:
   - `app/Http/Controllers/TicketController.php`
   - `routes/web.php`
   - `resources/views/tickets/create.blade.php`
   - `resources/views/tickets/show.blade.php`
3. Run `php artisan optimize:clear`.
4. No database migration is required; the existing tickets table already contains `user_confirmed_at` and `closed_at`.

## Validation note
PHP syntax was checked for the modified controller and routes. Full Laravel integration tests could not be run in this packaging environment because Composer dependencies (`vendor/`) are not included.
