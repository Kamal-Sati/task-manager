# Task Manager API (Laravel)

## Technical Task – Laravel Developer

Company: Alobha Technologies  
Candidate: Kamal Sati

---

## Project Overview

This project is a multi-tenant Task Management REST API built using Laravel.

The system supports multiple organizations with role-based access control.  
Each organization has users with Admin or Member roles.

Admins can manage projects and tasks, while members can work on assigned tasks.

When all tasks of a project are completed, a background job is triggered asynchronously.

---

## Tech Stack

-   Laravel
-   Laravel Sanctum (API Authentication)
-   MySQL
-   Laravel Queue (Database Driver)
-   PHP 8+

---

## Project Setup

```bash
git clone <repository-url>
cd task-manager
composer install

Environment Setup
cp .env.example .env
php artisan key:generate

Update database credentials in the .env file.

Database & Queue Setup
php artisan migrate --seed
php artisan queue:table
php artisan migrate

Run Application
php artisan serve

Run Queue Worker (Required)
php artisan queue:work

Authentication

Authentication is implemented using Laravel Sanctum.

Login returns a Bearer Token

Token abilities are assigned based on user role

User Roles
Admin

Create and update projects

Create and assign tasks

View all projects within the organization

Member

View assigned tasks

Mark assigned tasks as completed

Architecture Decisions
Form Request Validation

All request validations are handled using Laravel Form Request classes.
Controllers are kept clean and lightweight.

Authorization (Policies)

Authorization is implemented using Laravel Policies:

ProjectPolicy

TaskPolicy

No role-based logic is written inside controllers.

Business Logic

Core business logic is separated into Action classes:

CreateProjectAction

CompleteTaskAction

Multi-Tenancy

Users can only access data belonging to their organization

organization_id is never accepted from request payloads

Background Job (Mandatory Requirement)

When all tasks of a project are marked as completed:

Project status is updated to completed

A background job (ProjectCompletedJob) is dispatched asynchronously

The job logs the following message:

Project {project_name} has been completed


Queue processing is handled using Laravel's database queue driver.

API Endpoints
Login
POST /api/login

Create Project (Admin Only)
POST /api/projects

List Projects (Filter by Status)
GET /api/projects?status=active

Create Task (Admin Only)
POST /api/projects/{project_id}/tasks

Complete Task (Admin / Assigned Member)
PATCH /api/tasks/{task_id}


Request Body:

{
  "is_completed": true
}

Testing

APIs tested using Postman

Queue tested using php artisan queue:work

Background job execution verified via logs

Log file location:

storage/logs/laravel.log

```
