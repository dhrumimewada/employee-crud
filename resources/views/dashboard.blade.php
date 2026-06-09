<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Employees - {{ config('app.name', 'Employee CRUD') }}</title>
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
<body>
    @php
        $formEmployee = $editingEmployee;
        $totalPages = max(1, $employees->lastPage());
    @endphp

    <main class="page">
        <div class="crud-grid">
            <section class="panel" aria-labelledby="employees-title">
                <div class="panel-header">
                    <h1 id="employees-title">Employees List</h1>
                    <a class="btn btn-primary" href="{{ route('dashboard') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                            <path d="M12 5v14"></path>
                            <path d="M5 12h14"></path>
                        </svg>
                        Add Employee
                    </a>
                </div>

                <form class="filters" method="GET" action="{{ route('dashboard') }}">
                    <input class="field" name="search" value="{{ request('search') }}" placeholder="Search by Name" aria-label="Search by name">

                    <select class="field" name="department_id" aria-label="Filter by department" onchange="this.form.submit()">
                        <option value="">All Departments</option>
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}" @selected((string) request('department_id') === (string) $department->id)>
                                {{ $department->department_name }}
                            </option>
                        @endforeach
                    </select>

                    <select class="field" name="manager_id" aria-label="Filter by manager" onchange="this.form.submit()">
                        <option value="">All Managers</option>
                        @foreach ($managers as $manager)
                            <option value="{{ $manager->id }}" @selected((string) request('manager_id') === (string) $manager->id)>
                                {{ $manager->manager_name }}
                            </option>
                        @endforeach
                    </select>

                    <div class="date-range">
                        <input type="date" name="from_date" value="{{ request('from_date') }}" aria-label="Joining date from">
                        <span>-</span>
                        <input type="date" name="to_date" value="{{ request('to_date') }}" aria-label="Joining date to" onchange="this.form.submit()">
                    </div>
                </form>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Employee Name</th>
                                <th>Employee Code</th>
                                <th>Department</th>
                                <th>Manager</th>
                                <th>Joined Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($employees as $employee)
                                <tr>
                                    <td><span class="employee-name">{{ $employee->full_name }}</span></td>
                                    <td>{{ $employee->employee_code }}</td>
                                    <td>{{ $employee->department?->department_name }}</td>
                                    <td>{{ $employee->manager?->manager_name }}</td>
                                    <td>{{ $employee->joining_date ? \Illuminate\Support\Carbon::parse($employee->joining_date)->format('m/d/Y') : '' }}</td>
                                    <td>
                                        <div class="actions">
                                            <a class="icon-button edit-link" href="{{ route('dashboard', array_merge(request()->except('page'), ['edit' => $employee->id])) }}" title="Edit {{ $employee->full_name }}">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="m16.5 3.5 4 4L7 21H3v-4L16.5 3.5z"></path>
                                                </svg>
                                                Edit
                                            </a>
                                            <form method="POST" action="{{ route('employees.destroy', $employee) }}" onsubmit="return confirm('Delete {{ $employee->full_name }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="icon-button delete-button" type="submit" title="Delete {{ $employee->full_name }}">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M3 6h18"></path>
                                                        <path d="M8 6V4h8v2"></path>
                                                        <path d="m19 6-1 15H6L5 6"></path>
                                                        <path d="M10 11v6"></path>
                                                        <path d="M14 11v6"></path>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="empty" colspan="6">No employees found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <nav class="pagination" aria-label="Employees pagination">
                    @if ($employees->onFirstPage())
                        <span class="page-link disabled">Previous</span>
                    @else
                        <a class="page-link" href="{{ $employees->previousPageUrl() }}">Previous</a>
                    @endif

                    <span class="page-current">{{ $employees->currentPage() }}</span>
                    <span class="page-total">of {{ $totalPages }}</span>

                    @if ($employees->hasMorePages())
                        <a class="page-link" href="{{ $employees->nextPageUrl() }}">Next</a>
                    @else
                        <span class="page-link disabled">Next</span>
                    @endif
                </nav>
            </section>

            <section class="panel" aria-labelledby="form-title">
                <div class="panel-header">
                    <h2 id="form-title">{{ $formEmployee ? 'Edit Employee' : 'Add Employee' }}</h2>
                </div>

                <form id="employee-form" method="POST" action="{{ $formEmployee ? route('employees.update', $formEmployee) : route('employees.store') }}" data-parsley-validate>
                    @csrf
                    @if ($formEmployee)
                        @method('PUT')
                    @endif

                    <div class="form-body">
                        @if (session('status'))
                            <div class="alert alert-success">{{ session('status') }}</div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-error">
                                <ul class="errors">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="form-row">
                            <label for="full_name">Full Name</label>
                            <input class="field" id="full_name" name="full_name" value="{{ old('full_name', $formEmployee?->full_name) }}" required data-parsley-required-message="Full name is required." data-parsley-minlength="3" data-parsley-minlength-message="Full name must be at least 3 characters.">
                        </div>

                        <div class="form-row compact">
                            <label for="employee_code">Employee Code</label>
                            <input class="field" id="employee_code" name="employee_code" value="{{ old('employee_code', $formEmployee?->employee_code) }}" required data-parsley-required-message="Employee code is required." data-parsley-pattern="^[A-Za-z0-9-]+$" data-parsley-pattern-message="Use only letters, numbers, or hyphens.">
                        </div>

                        <div class="form-row compact">
                            <label for="department_id">Department</label>
                            <select class="field" id="department_id" name="department_id" required data-parsley-required-message="Please select a department.">
                                <option value="">Select Department</option>
                                @foreach ($departments as $department)
                                    <option value="{{ $department->id }}" @selected((string) old('department_id', $formEmployee?->department_id) === (string) $department->id)>
                                        {{ $department->department_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-row compact">
                            <label for="manager_id">Manager</label>
                            <select class="field" id="manager_id" name="manager_id" required data-parsley-required-message="Please select a manager.">
                                <option value="">Select Manager</option>
                                @foreach ($managers as $manager)
                                    <option value="{{ $manager->id }}" @selected((string) old('manager_id', $formEmployee?->manager_id) === (string) $manager->id)>
                                        {{ $manager->manager_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-row compact">
                            <label for="joining_date">Joining Date</label>
                            <input class="field" id="joining_date" type="date" name="joining_date" value="{{ old('joining_date', $formEmployee?->joining_date) }}" required data-parsley-required-message="Joining date is required.">
                        </div>

                        <div class="form-row">
                            <label for="email">Email Address</label>
                            <input class="field" id="email" type="email" name="email" value="{{ old('email', $formEmployee?->email) }}" data-parsley-type="email" data-parsley-type-message="Enter a valid email address.">
                        </div>

                        <div class="form-row">
                            <label for="phone_number">Phone Number</label>
                            <input class="field" id="phone_number" name="phone_number" value="{{ old('phone_number', $formEmployee?->phone_number) }}" data-parsley-pattern="^[0-9+\-\s()]*$" data-parsley-pattern-message="Enter a valid phone number.">
                        </div>

                        <div class="form-row">
                            <label for="address">Address</label>
                            <textarea class="field" id="address" name="address" placeholder="Address" data-parsley-maxlength="1000" data-parsley-maxlength-message="Address must be 1000 characters or less.">{{ old('address', $formEmployee?->address) }}</textarea>
                        </div>
                    </div>

                    <div class="form-footer">
                        <a class="btn btn-muted" href="{{ route('dashboard') }}">Cancel</a>
                        <button class="btn btn-primary" type="submit">{{ $formEmployee ? 'Update Employee' : 'Save Employee' }}</button>
                    </div>
                </form>
            </section>
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/parsleyjs@2.9.2/dist/parsley.min.js"></script>
    <script>
        window.addEventListener('DOMContentLoaded', function () {
            if (window.jQuery && window.jQuery.fn.parsley) {
                window.jQuery('#employee-form').parsley({
                    errorClass: 'parsley-error',
                    successClass: 'parsley-success',
                    errorsWrapper: '<ul class="parsley-errors-list"></ul>',
                    errorTemplate: '<li></li>',
                    trigger: 'change keyup'
                });
            }
        });
    </script>
</body>
</html>
