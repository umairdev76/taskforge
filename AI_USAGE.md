# AI Usage Disclosure

## Project: TaskForge

---

## AI Tools Used

| Tool        | Purpose                          |
|-------------|----------------------------------|
| Claude | Code assistance & debugging |

---

## How AI Was Used

### 1. Debugging
- Used Claude to help identify and fix migration errors (missing columns like `created_by`, `description`, `status`)
- Used Claude to diagnose failing PHPUnit tests and understand error messages
- Used Claude to fix route mismatches between test expectations and actual route definitions

### 2. Code Structure Guidance
- Asked Claude for guidance on where to place business logic (Services vs Controllers)
- Asked Claude how to properly register Policies in `AppServiceProvider`
- Asked Claude for the correct way to fire Events and register Listeners

### 3. Boilerplate Generation
- Used Claude to generate initial Seeder file structure (`UserSeeder`, `ClientSeeder`, etc.)
- Used Claude to generate this `README.md` and `AI_USAGE.md`

### 4. Concept Clarification
- Asked Claude to explain the difference between `Gate::define()` and `Gate::policy()`
- Asked Claude to explain how `withValidator()` works in Form Requests
- Asked Claude to explain why `@can` directive was not working (Policy not registered)

---
## 5. Feature Implementation

-  The member assignment feature within projects (assigning and managing project members) was fully     implemented with the assistance of AI (Claude by Anthropic).
-  UI Styling — The base HTML structure was written by me. All CSS styling, visual refinements,   and UI improvements were refined and enhanced with AI assistance.
-  Bug Fixing — System-level bugs and errors encountered during development (such as migration issues, route errors, policy registration, and test failures) were diagnosed and resolved with AI assistance.
---