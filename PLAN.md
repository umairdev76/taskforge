# TaskForge — Development Plan

**Total Duration: 2 Weeks**

---

## Week 1 — Foundation & Core Features

---

## Phase 0: Project Setup (Week 1, Day 1 — Morning)

**Goal:** Get a clean, working Laravel 12 app with auth, database, and tooling configured.

1. Create a new Laravel 12 project: `composer create-project laravel/laravel taskforge`
2. Set up your database (MySQL or PostgreSQL). Create a database named `taskforge`.
3. Configure `.env` — DB credentials, `QUEUE_CONNECTION=database`, mail to Mailpit (`MAIL_HOST=127.0.0.1`, `MAIL_PORT=1025`).
4. Install Laravel Breeze (Blade stack only): `composer require laravel/breeze --dev` then `php artisan breeze:install blade`
5. Run `npm install && npm run build`
6. Run `php artisan migrate` — confirm Breeze auth tables work.
7. Initialize your Git repo, make your first commit: `"chore: initialize Laravel 12 project with Breeze auth [FR-1]"`
8. Create `PLAN.md`, `AI_USAGE.md`, and a basic `README.md` skeleton. Commit them separately.

> **End of Phase 0:** Working login/register, clean repo, three markdown files committed.

---

## Phase 1: Roles & User Model (Week 1, Day 1 — Afternoon)

**Goal:** Extend the User model with roles. This unlocks everything else.

1. Create a migration to add a `role` column to the users table. Use an enum or string with values `admin`, `manager`, `employee`. Default to `employee`.
2. Update the User model — add `role` to `$fillable`, add helper methods like `isAdmin()`, `isManager()`, `isMember()`.
3. Create a `RoleMiddleware` (or use Gate-based approach) that you'll attach to route groups later.
4. Write a `UserSeeder` that creates 6 users: 1 admin, 2 managers, 3 employee. Use realistic names and fixed passwords for demo purposes. Document the credentials in README.
5. Commit: `"feat: add role field to users and seed 6 demo users [FR-1]"`

> Do not build the admin user management UI yet. That comes in Phase 4. Roles must exist first because Policies depend on them.

---

## Phase 2: Database Migrations & Models (Week 1, Day 2 — Day 3)

**Goal:** Build the entire data layer before touching controllers or UI. This is the most important phase.

Work in this exact order — each migration depends on the previous:

### 2a. Clients Table
Fields: `id`, `name`, `contact_email`, `created_by` (foreign key to users), `timestamps`. Add index on `created_by`.

### 2b. Projects Table
Fields: `id`, `client_id`, `name`, `status` (enum: `planning`, `active`, `on_hold`, `done`), `start_date`, `due_date`, `archived_at` (nullable timestamp), `created_by`, `timestamps`. Foreign keys on `client_id` and `created_by`.

### 2c. Project-User Pivot Table (project_user)
Fields: `project_id`, `user_id`, `timestamps`. This is the many-to-many for project membership.

### 2d. Tasks Table
Fields: `id`, `project_id`, `title`, `description`, `status` (enum: `todo`, `in_progress`, `done`), `due_date`, `timestamps`. Foreign key on `project_id`.

### 2e. TimeLogs Table
Fields: `id`, `task_id`, `user_id`, `minutes`, `logged_at`, `note`, `timestamps`. Foreign keys on `task_id` and `user_id`.

### 2f. Audit Logs Table
Fields: `id`, `user_id` (nullable), `action`, `auditable_type`, `auditable_id`, `meta` (JSON, nullable), `timestamps`. This stores the archive event log.

After all migrations are written, run them together and confirm clean migration.

### Model Relationships

| Model    | Relationships |
|----------|--------------|
| User     | `hasMany` TimeLogs, `belongsToMany` Projects (via project_user) |
| Client   | `hasMany` Projects |
| Project  | `belongsTo` Client, `belongsTo` User (as creator), `hasMany` Tasks, `belongsToMany` Users (members) |
| Task     | `belongsTo` Project, `hasMany` TimeLogs |
| TimeLog  | `belongsTo` Task, `belongsTo` User |

Set `$fillable` on every model. Do not use `$guarded = []`. Explicitly list every field that should be mass-assignable.

### Seeders

| Seeder | Records |
|--------|---------|
| ClientSeeder | 5 clients assigned to manager users |
| ProjectSeeder | 10 projects spread across clients, mix of statuses |
| TaskSeeder | 30 tasks across projects, mix of statuses and due dates |
| TimeLogSeeder | 100 time log entries |

Wire all seeders in `DatabaseSeeder.php` in dependency order: Users → Clients → Projects → Tasks → TimeLogs.

Commit: `"feat: complete data model, migrations, relationships, and seeders [FR-2]"`

---

## Phase 3: Policies & Authorization (Week 1, Day 4 — Morning)

**Goal:** Build authorization before building UI so you never accidentally ship an unprotected route.

### ClientPolicy
- `viewAny`: any authenticated user
- `create`: manager or admin
- `update`: manager who owns the client (`created_by == auth user`) or admin
- `delete`: same as update, plus business rule (no active projects)

### ProjectPolicy
- `viewAny`: any authenticated user
- `create`: manager or admin
- `update`: manager who owns the project's client, or admin
- `archive`: same as update
- `assignMembers`: manager or admin

### TaskPolicy
- `viewAny`: any member assigned to the project, or manager/admin
- `create`: same
- `update`: same
- `delete`: manager of the project or admin

### TimeLogPolicy
- `create`: member assigned to the task's project, or manager/admin
- `update`: owner of the time log
- `delete`: owner or manager/admin

Register all policies in `AppServiceProvider`.

Commit: `"feat: add Policies for Client, Project, Task, TimeLog [ER-B]"`

---

## Phase 4: Actions / Service Layer (Week 1, Day 4 — Afternoon)

**Goal:** Write the business logic layer. Controllers will call these. Nothing complex should live in a controller.

Create the folder `app/Actions/`. Write one class per business operation:

| Action Class | Description |
|---|---|
| `CreateClient.php` | Accepts validated data + the creating user. Returns a Client. |
| `UpdateClient.php` | Accepts client + validated data. Returns updated Client. |
| `DeleteClient.php` | Checks if client has active projects. Throws a custom exception if blocked. Otherwise deletes. |
| `CreateProject.php` | Creates project with `created_by` set automatically. |
| `ArchiveProject.php` | Checks all tasks are `done`. If not, throws domain exception. If OK, sets `archived_at = now()`, dispatches `ProjectArchived` event. |
| `AssignMembersToProject.php` | Syncs the `project_user` pivot table. |
| `CreateTask.php` | Validates that `due_date >= project start_date`. Creates and returns task. |
| `CreateTimeLog.php` | Validates user is assigned to the task's project. Validates `minutes <= 600`. Creates and returns time log. |

Each action should have a single public `handle()` or `execute()` method.

Commit: `"feat: implement Action classes for all business operations [ER-A]"`

---

## Phase 5: Form Requests (Week 1, Day 5)

**Goal:** Centralize all validation. Zero validation in controllers.

Form Request classes in `app/Http/Requests/`:

- `StoreClientRequest` / `UpdateClientRequest`
- `StoreProjectRequest` / `UpdateProjectRequest`
- `StoreTaskRequest` / `UpdateTaskRequest`
- `StoreTimeLogRequest` / `UpdateTimeLogRequest`
- `StoreUserRequest` / `UpdateUserRequest`

### Key Rules

| Field | Validation |
|---|---|
| `minutes` | `required\|integer\|min:1\|max:600` |
| `due_date` (task) | `required\|date\|after_or_equal:project.start_date` |
| `status` fields | `required\|in:todo,in_progress,done` |
| Email fields | `required\|email` |
| String fields | Add `max` length limits |

Each Form Request must override `authorize()`.

Commit: `"feat: add Form Request validation classes for all resources [FR-2, ER-B]"`

---

## Week 2 — UI, Events, Testing & Polish

---

## Phase 6: Controllers & Routes (Week 2, Day 1)

**Goal:** Build thin controllers that wire together Policies, Requests, and Actions.

### Route Structure

```php
Route::middleware(['auth'])->group(function () {

    // Admin only
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('users', UserController::class);
    });

    // Clients
    Route::resource('clients', ClientController::class);

    // Projects
    Route::resource('projects', ProjectController::class);
    Route::post('projects/{project}/archive', [ProjectController::class, 'archive']);
    Route::post('projects/{project}/members', [ProjectController::class, 'assignMembers']);

    // Tasks nested under project
    Route::resource('projects.tasks', TaskController::class)->shallow();

    // TimeLogs nested under task
    Route::resource('tasks.timelogs', TimeLogController::class)->shallow()->except(['show']);
});
```

### Controller Pattern

```php
public function store(StoreProjectRequest $request)
{
    $this->authorize('create', Project::class);
    $project = (new CreateProject)->handle($request->validated(), $request->user());
    return redirect()->route('projects.show', $project)->with('success', 'Project created.');
}
```

Commit: `"feat: add resourceful routes and thin controllers [FR-3, ER-A]"`

---

## Phase 7: Blade Views (Week 2, Day 2 — Day 3)

**Goal:** Build the UI. Function over form, but make it clean and navigable.

### Layout
Create `layouts/app.blade.php` with a sidebar or top nav showing: Dashboard, Clients, Projects, and conditionally the Users link for admins.

### Views

| Resource | Views |
|---|---|
| Clients | `index` (table with name, contact, project count), `create`, `edit`, `show` |
| Projects | `index` (with status filter), `create`, `edit`, `show` (tasks, members, archive button) |
| Tasks | Shown within project show page. Each row shows title, status, due date, total minutes logged. |
| TimeLogs | Shown within task view. Form to add/edit. |
| Users (admin only) | List users, change roles, create users. |

### Error Handling in Views
- Show `session('success')` and `session('error')` flash messages on every page.
- Show `@error('field')` messages under each input.
- Customize `resources/views/errors/403.blade.php` with a friendly message.

Commit: `"feat: implement Blade views for all resources [FR-3]"`

---

## Phase 8: Events, Listeners, Jobs, Notifications (Week 2, Day 4)

**Goal:** Implement the async/event-driven requirements.

1. **Create `ProjectArchived` event** — holds `$project` and `$archivedBy` user.
2. **Create `LogProjectArchive` listener** — creates an `AuditLog` record in `handle()`. Register in `AppServiceProvider`.
3. **Create `TaskOverdueNotification`** — receives a Task, builds mail message: *"Task [title] in project [name] is overdue."*
4. **Create `SendOverdueTaskNotifications` job** — queries tasks where `due_date < today AND status != done`. Notifies project manager. Implements `ShouldQueue`.
5. **Schedule the job** — register in `routes/console.php`: `Schedule::job(new SendOverdueTaskNotifications)->daily();`
6. **Set up queue tables** — `php artisan queue:table && php artisan migrate`. Document in README: run `php artisan queue:work`.
7. **Update ArchiveProject action** — add `event(new ProjectArchived($project, $user))` after setting `archived_at`.

Commit: `"feat: implement ProjectArchived event, audit log listener, and overdue task job [ER-D]"`

---

## Phase 9: Testing (Week 2, Day 5)

**Goal:** Write at least 10 meaningful tests. Use `php artisan test` on SQLite.

Set `DB_CONNECTION=sqlite` and `DB_DATABASE=:memory:` in `phpunit.xml`.

### Required Tests

| Test | Description |
|---|---|
| `test_manager_can_create_project` | Happy path, assert project exists in DB |
| `test_member_cannot_create_project` | Assert 403 |
| `test_cannot_archive_project_with_incomplete_tasks` | Assert redirect with error |
| `test_can_archive_project_when_all_tasks_done` | Assert `archived_at` is set |
| `test_task_due_date_cannot_be_before_project_start` | Assert validation error |
| `test_time_log_minutes_max_600` | Submit 601 minutes, assert validation error |
| `test_member_cannot_log_time_on_unassigned_project` | Assert 403 |
| `test_cannot_delete_client_with_active_projects` | Assert redirect with error message |
| `test_overdue_task_job_is_queued` | Use `Queue::fake()`, assert job was pushed |
| `test_project_archived_event_fires_and_audit_log_is_created` | Assert audit log record exists |

**Tips:** Use `RefreshDatabase` trait. Create `UserFactory` role states (`User::factory()->manager()->create()`). Use `actingAs()` for auth context.

Commit: `"test: add 10+ feature tests covering auth, business rules, validation, and jobs [ER-E]"`

---

## Phase 10: Polish, README, and Final Review (Week 2, Day 6 — Day 7)

**Goal:** Make the project submittable.

### README.md Must Contain
- Project description
- Setup instructions (the exact 5 commands from the spec)
- Queue setup instructions
- Mailpit setup instructions
- Demo credentials (admin/manager/member logins)
- Requirement mapping table (FR-1 through FR-4, ER-A through ER-F)
- N+1 avoidance notes (mention where you use `with()`)
- At least 5 screenshots

### Final Checklist

- [ ] Run `php artisan migrate:fresh --seed` on a clean database — zero errors
- [ ] Run `php artisan test` — all pass
- [ ] Check every policy is registered
- [ ] Check every route is protected by auth middleware
- [ ] Check no validation exists in any controller
- [ ] Check no query is executed in a loop without eager loading
- [ ] Review all `$fillable` arrays — nothing dangerous is mass-assignable

---

## Timeline Summary

| Week | Days | Phases |
|------|------|--------|
| Week 1 | Day 1 | Phase 0 — Setup, Phase 1 — Roles |
| Week 1 | Day 2-3 | Phase 2 — Migrations & Models |
| Week 1 | Day 4 | Phase 3 — Policies, Phase 4 — Services |
| Week 1 | Day 5 | Phase 5 — Form Requests |
| Week 2 | Day 1 | Phase 6 — Controllers & Routes |
| Week 2 | Day 2-3 | Phase 7 — Blade Views |
| Week 2 | Day 4 | Phase 8 — Events, Jobs, Notifications |
| Week 2 | Day 5 | Phase 9 — Testing |
| Week 2 | Day 6-7 | Phase 10 — Polish & Final Review |