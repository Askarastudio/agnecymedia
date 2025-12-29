# Contributing to INSIA Media ERP System

Thank you for your interest in contributing to the INSIA Media ERP System! This document provides guidelines and instructions for contributing to the project.

## Table of Contents

1. [Code of Conduct](#code-of-conduct)
2. [Getting Started](#getting-started)
3. [Development Workflow](#development-workflow)
4. [Coding Standards](#coding-standards)
5. [Commit Guidelines](#commit-guidelines)
6. [Pull Request Process](#pull-request-process)
7. [Testing Guidelines](#testing-guidelines)
8. [Documentation](#documentation)

---

## Code of Conduct

### Our Pledge

We are committed to providing a welcoming and inspiring environment for all contributors. We expect everyone to:

- Be respectful and inclusive
- Exercise empathy and kindness
- Accept constructive criticism gracefully
- Focus on what is best for the project and the community

### Unacceptable Behavior

- Harassment, discrimination, or offensive comments
- Trolling or insulting/derogatory comments
- Publishing others' private information
- Other conduct inappropriate in a professional setting

---

## Getting Started

### Prerequisites

Before contributing, ensure you have:

- PHP 8.2 or higher
- Composer
- Node.js 18+ and NPM
- MySQL 8.0+
- Git
- Code editor (VS Code recommended)

### Setting Up Development Environment

1. **Fork and Clone**
   ```bash
   git clone <your-fork-url>
   cd insiamedia-erp
   ```

2. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database Setup**
   ```bash
   # Create database
   mysql -u root -p
   CREATE DATABASE insiamedia_erp_dev;
   EXIT;

   # Run migrations
   php artisan migrate --seed
   ```

5. **Run Development Server**
   ```bash
   # Terminal 1: Backend
   php artisan serve

   # Terminal 2: Frontend
   npm run dev
   ```

---

## Development Workflow

### Branch Strategy

We use **Git Flow** branching model:

- `main`: Production-ready code
- `develop`: Integration branch for features
- `feature/*`: New features
- `bugfix/*`: Bug fixes
- `hotfix/*`: Urgent production fixes
- `release/*`: Release preparation

### Creating a New Feature

1. **Create Feature Branch**
   ```bash
   git checkout develop
   git pull origin develop
   git checkout -b feature/your-feature-name
   ```

2. **Make Changes**
   - Write clean, documented code
   - Follow coding standards
   - Add tests for new functionality

3. **Commit Changes**
   ```bash
   git add .
   git commit -m "feat: add your feature description"
   ```

4. **Push to Fork**
   ```bash
   git push origin feature/your-feature-name
   ```

5. **Create Pull Request**
   - Go to GitHub and create PR from your fork to `develop` branch
   - Fill in PR template
   - Request review from maintainers

---

## Coding Standards

### PHP/Laravel Standards

Follow **PSR-12** coding standard:

```php
<?php

namespace App\Services;

use App\Models\Employee;
use Illuminate\Support\Facades\DB;

class EmployeeService
{
    /**
     * Create a new employee with validation.
     *
     * @param  array  $data
     * @return Employee
     */
    public function createEmployee(array $data): Employee
    {
        return DB::transaction(function () use ($data) {
            $employee = Employee::create([
                'employee_code' => $this->generateEmployeeCode(),
                'full_name' => $data['full_name'],
                'email' => $data['email'],
                // ...
            ]);

            return $employee;
        });
    }

    /**
     * Generate unique employee code.
     *
     * @return string
     */
    private function generateEmployeeCode(): string
    {
        $lastEmployee = Employee::latest('id')->first();
        $number = $lastEmployee ? ((int) substr($lastEmployee->employee_code, 4)) + 1 : 1;
        
        return 'EMP-' . str_pad($number, 3, '0', STR_PAD_LEFT);
    }
}
```

**Key Points:**
- Use type hints for parameters and return types
- Add PHPDoc comments for methods
- Use dependency injection
- Keep methods small and focused (Single Responsibility)
- Use meaningful variable names
- No trailing whitespace

### JavaScript Standards

Follow **Airbnb JavaScript Style Guide**:

```javascript
// Good
const calculateTotalSalary = (baseSalary, allowances, deductions) => {
    const totalAllowances = allowances.reduce((sum, item) => sum + item.amount, 0);
    const totalDeductions = deductions.reduce((sum, item) => sum + item.amount, 0);
    
    return baseSalary + totalAllowances - totalDeductions;
};

// Bad
function calc(b,a,d){
    let t1=0;
    for(let i=0;i<a.length;i++)t1+=a[i].amount;
    let t2=0;
    for(let i=0;i<d.length;i++)t2+=d[i].amount;
    return b+t1-t2;
}
```

**Key Points:**
- Use `const` and `let`, not `var`
- Use arrow functions for callbacks
- Use template literals for strings
- Add JSDoc comments
- Use destructuring where appropriate

### Blade Templates

```blade
{{-- Good --}}
<div class="bg-white rounded-lg shadow-md p-6">
    <h2 class="text-xl font-semibold text-gray-800 mb-4">
        {{ $title }}
    </h2>
    
    @if($employees->count())
        <div class="overflow-x-auto">
            <table class="w-full">
                {{-- Table content --}}
            </table>
        </div>
    @else
        <p class="text-gray-500 text-center py-8">
            No employees found.
        </p>
    @endif
</div>

{{-- Bad --}}
<div class=bg-white>
<h2>{{$title}}</h2>
@if($employees->count())
<table>
...
```

**Key Points:**
- Use Blade comments `{{-- --}}` not HTML `<!-- -->`
- Escape output with `{{ }}` not `{!! !!}` unless necessary
- Use `@if/@else/@endif` not PHP tags
- Keep indentation consistent
- Use Tailwind utility classes, not inline styles

---

## Commit Guidelines

We follow **Conventional Commits** specification:

### Format

```
<type>(<scope>): <subject>

<body>

<footer>
```

### Types

- `feat`: New feature
- `fix`: Bug fix
- `docs`: Documentation changes
- `style`: Code style changes (formatting, no code change)
- `refactor`: Code refactoring
- `perf`: Performance improvements
- `test`: Adding or updating tests
- `chore`: Maintenance tasks, dependencies

### Examples

```bash
# Feature
git commit -m "feat(attendance): add geofence validation for check-in"

# Bug fix
git commit -m "fix(payroll): correct late deduction calculation"

# Documentation
git commit -m "docs(readme): update installation instructions"

# Refactor
git commit -m "refactor(employee): extract code generation to service"

# Multiple lines
git commit -m "feat(payroll): implement auto-calculation service

- Add PayrollService with calculateTotals method
- Integrate attendance data for deductions
- Add configuration for late/absence penalties

Closes #123"
```

---

## Pull Request Process

### PR Template

When creating a PR, include:

1. **Description**: What does this PR do?
2. **Motivation**: Why is this change needed?
3. **Changes Made**: List of changes
4. **Testing**: How was this tested?
5. **Screenshots**: If UI changes
6. **Checklist**: Pre-merge checklist

### PR Checklist

Before submitting PR:

- [ ] Code follows coding standards
- [ ] All tests pass
- [ ] Added tests for new features
- [ ] Documentation updated
- [ ] No console errors or warnings
- [ ] Migrations run successfully
- [ ] Seeders work correctly
- [ ] Responsive design verified (if UI changes)

### Review Process

1. **Automated Checks**: CI/CD runs tests and linters
2. **Code Review**: At least 1 approval from maintainer required
3. **Testing**: Manual testing in staging environment
4. **Merge**: Squash and merge to keep history clean

---

## Testing Guidelines

### Writing Tests

We use **PHPUnit** for backend tests:

```php
<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_can_view_employees_list()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('employees.view');

        $employees = Employee::factory()->count(5)->create();

        $response = $this->actingAs($user)->get(route('employees.index'));

        $response->assertStatus(200);
        $response->assertSee($employees->first()->full_name);
    }

    /** @test */
    public function employee_code_is_auto_generated()
    {
        $employee = Employee::factory()->create();

        $this->assertStringStartsWith('EMP-', $employee->employee_code);
    }
}
```

### Running Tests

```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test tests/Feature/EmployeeControllerTest.php

# Run with coverage
php artisan test --coverage
```

### Test Coverage

Aim for:
- **Unit Tests**: 80%+ coverage
- **Feature Tests**: All critical paths covered
- **Browser Tests**: Major user flows (using Laravel Dusk)

---

## Documentation

### Code Documentation

Add PHPDoc comments for:
- All public methods
- Complex private methods
- Class properties

Example:
```php
/**
 * Calculate net salary for an employee.
 *
 * This method calculates the net salary by adding base salary
 * and allowances, then subtracting deductions.
 *
 * @param  Employee  $employee
 * @param  Collection  $components
 * @return float
 * 
 * @throws \InvalidArgumentException If employee has no base salary
 */
public function calculateNetSalary(Employee $employee, Collection $components): float
{
    // Implementation
}
```

### Updating Documentation

When adding features, update:
- `README.md`: If adding major feature
- `API_DOCUMENTATION.md`: If adding/changing API endpoints
- `CHANGELOG.md`: Add entry under [Unreleased]
- Inline code comments: For complex logic

### Markdown Style

- Use headers (`#`, `##`, `###`) for structure
- Use code blocks with language specification
- Use tables for structured data
- Use bullet points for lists
- Add line breaks for readability

---

## Database Changes

### Migrations

Always create migration for database changes:

```bash
# Create migration
php artisan make:migration add_bonus_to_payroll_items_table

# Edit migration file
# Run migration
php artisan migrate

# If testing, can rollback
php artisan migrate:rollback
```

**Important:**
- Never edit existing migrations in production
- Always add new migration for changes
- Include `down()` method for rollback
- Test migrations on fresh database

### Seeders

Update seeders when:
- Adding new default data
- Changing permission structure
- Adding new roles

---

## Questions?

If you have questions:

1. **Check Documentation**: README, INSTALLATION, PROJECT_SUMMARY
2. **Search Issues**: Check if question already answered
3. **Ask in Slack**: #erp-dev channel
4. **Email**: dev@insiamedia.com

---

## Recognition

Contributors will be:
- Listed in CHANGELOG.md
- Mentioned in release notes
- Acknowledged in team meetings

---

**Thank you for contributing to INSIA Media ERP System!** 🚀

Your contributions help make this project better for everyone.
