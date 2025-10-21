<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = Employee::latest()->paginate(15);
        return view('Backend.Employee.index', compact('employees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Backend.Employee.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email',
            'phone' => 'nullable|string|max:20',
            'position' => 'required|string|max:255',
            'salary' => 'nullable|numeric|min:0',
            'hire_date' => 'required|date',
            'status' => 'required|in:active,inactive',
            'address' => 'nullable|string'
        ]);

        // Generate unique employee ID
        $employeeId = 'EMP' . str_pad(Employee::count() + 1, 4, '0', STR_PAD_LEFT);

        $data = $request->all();
        $data['employee_id'] = $employeeId;

        $employee = Employee::create($data);

        // Generate ID card PDF
        $this->generateIdCard($employee);

        return redirect()->route('employees.index')->with('success', 'Employee added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $employee = Employee::findOrFail($id);
        return view('Backend.Employee.show', compact('employee'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $employee = Employee::findOrFail($id);
        return view('Backend.Employee.edit', compact('employee'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $employee = Employee::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email,' . $employee->id,
            'phone' => 'nullable|string|max:20',
            'position' => 'required|string|max:255',
            'salary' => 'nullable|numeric|min:0',
            'hire_date' => 'required|date',
            'status' => 'required|in:active,inactive',
            'address' => 'nullable|string'
        ]);

        $employee->update($request->all());

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $employee = Employee::findOrFail($id);

        // Delete the ID card PDF if it exists
        $pdfPath = 'employee_id_cards/' . $employee->employee_id . '.pdf';
        if (Storage::exists($pdfPath)) {
            Storage::delete($pdfPath);
        }

        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully.');
    }

    /**
     * Generate and download employee ID card PDF.
     */
    public function downloadIdCard(string $id)
    {
        $employee = Employee::findOrFail($id);

        $pdfPath = 'employee_id_cards/' . $employee->employee_id . '.pdf';

        if (!Storage::exists($pdfPath)) {
            // Generate the PDF if it doesn't exist
            $this->generateIdCard($employee);
        }

        return Storage::download($pdfPath, $employee->employee_id . '_id_card.pdf');
    }

    /**
     * Generate employee ID card PDF.
     */
    private function generateIdCard(Employee $employee)
    {
        $pdf = Pdf::loadView('Backend.Employee.id_card', compact('employee'));
        $pdfPath = 'employee_id_cards/' . $employee->employee_id . '.pdf';
        Storage::put($pdfPath, $pdf->output());
    }
}
