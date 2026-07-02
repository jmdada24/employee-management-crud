# 00 — Introduction: What You Are Building

You are going to rebuild your static **Employee Management** page as a real Laravel 13 app using:

- Laravel 13
- SQLite
- Blade templates
- Tailwind CSS
- Form Request validation
- Repository pattern for practice
- Resource controller
- Feature tests

The goal is not only to finish the app. The real goal is to build a habit of Laravel flow.

## Final app features

The app will allow you to:

- Add an employee
- Display employees in a table
- Edit an employee
- Delete an employee
- Validate employee input
- Store employee data in SQLite
- Test the backend before designing the page

## Backend-first flow

You will follow this order:

```txt
Project setup
→ Configuration
→ Migration
→ Model
→ Factory
→ Form Requests
→ Repository
→ Controller
→ Routes
→ Backend tests
→ Blade layout
→ Tailwind design
→ CRUD views
→ Final cleanup
```

This is intentional. Do not start with the UI first. You should make the backend work first, then connect the views.

## Important mindset

For every step:

1. Create the file.
2. Write the code.
3. Run the verification command.
4. Fix errors.
5. Only move to the next markdown file after the current one is working.

Do not copy everything blindly. Type the code slowly when practicing.

## About repositories

For a very small CRUD app, Laravel does not require a repository. A controller can directly use the model.

But for practice, using a repository is okay because it helps you understand:

- Separation of concerns
- Dependency injection
- Cleaner controllers
- Easier testing later

Use it here as a learning exercise, not because every Laravel app must have one.
