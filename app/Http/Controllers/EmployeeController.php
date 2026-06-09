<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeRequest;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Manager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(Request $request): View
    {
        $employees = Employee::query()
            ->with(['department', 'manager'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('full_name', 'like', '%' . $request->string('search') . '%');
            })
            ->when($request->filled('department_id'), function ($query) use ($request) {
                $query->where('department_id', $request->integer('department_id'));
            })
            ->when($request->filled('manager_id'), function ($query) use ($request) {
                $query->where('manager_id', $request->integer('manager_id'));
            })
            ->when($request->filled('from_date'), function ($query) use ($request) {
                $query->whereDate('joining_date', '>=', $request->date('from_date'));
            })
            ->when($request->filled('to_date'), function ($query) use ($request) {
                $query->whereDate('joining_date', '<=', $request->date('to_date'));
            })
            ->orderBy('employee_code')
            ->paginate(8)
            ->withQueryString();

        $editingEmployee = $request->filled('edit')
            ? Employee::find($request->integer('edit'))
            : null;

        return view('dashboard', [
            'departments' => Department::orderBy('department_name')->get(),
            'employees' => $employees,
            'editingEmployee' => $editingEmployee,
            'managers' => Manager::orderBy('manager_name')->get(),
        ]);
    }

    public function store(EmployeeRequest $request): RedirectResponse
    {
        Employee::create($request->validated());

        return redirect()
            ->route('dashboard')
            ->with('status', 'Employee added successfully.');
    }

    public function update(EmployeeRequest $request, Employee $employee): RedirectResponse
    {
        $employee->update($request->validated());

        return redirect()
            ->route('dashboard', ['edit' => $employee->id])
            ->with('status', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        $employee->delete();

        return redirect()
            ->route('dashboard')
            ->with('status', 'Employee deleted successfully.');
    }
}
