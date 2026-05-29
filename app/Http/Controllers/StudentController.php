<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    /** Class level options for dropdown */
    public static function classLevels(): array
    {
        return ['Form 1', 'Form 2', 'Form 3', 'Form 4', 'Form 5'];
    }

    /** Subject options for dropdown */
    public static function subjects(): array
    {
        return [
            'Mathematics',
            'English',
            'Science',
            'Bahasa Melayu',
            'Physics',
            'Chemistry',
            'Biology',
            'Additional Mathematics',
        ];
    }

    /** Payment status options */
    public static function paymentStatuses(): array
    {
        return ['Paid', 'Pending', 'Unpaid'];
    }

    /** List all students with optional search */
    public function index(Request $request)
    {
        $query = Student::query();

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('ic', 'like', "%{$keyword}%")
                    ->orWhere('subject', 'like', "%{$keyword}%");
            });
        }

        $students = $query->orderBy('name')->get();

        return view('students.index', compact('students'));
    }

    /** Show add student form */
    public function create()
    {
        return view('students.create', [
            'student' => null,
            'classLevels' => self::classLevels(),
            'subjects' => self::subjects(),
            'paymentStatuses' => self::paymentStatuses(),
        ]);
    }

    /** Save new student and payment record */
    public function store(Request $request)
    {
        $validated = $this->validateStudent($request);

        $student = Student::create($validated);

        Payment::create([
            'student_id' => $student->id,
            'amount' => $student->fee,
            'paymentstatus' => $student->paymentstatus,
            'paymentdate' => $student->paymentdate,
        ]);

        return redirect()->route('students.index')
            ->with('success', 'Student added successfully.');
    }

    /** Show edit student form */
    public function edit($id)
    {
        $student = Student::findOrFail($id);

        return view('students.edit', [
            'student' => $student,
            'classLevels' => self::classLevels(),
            'subjects' => self::subjects(),
            'paymentStatuses' => self::paymentStatuses(),
        ]);
    }

    /** Update student information */
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $validated = $this->validateStudent($request, $student->id);

        $student->update($validated);

        // Keep latest payment record in sync
        $payment = $student->payments()->latest()->first();
        if ($payment) {
            $payment->update([
                'amount' => $student->fee,
                'paymentstatus' => $student->paymentstatus,
                'paymentdate' => $student->paymentdate,
            ]);
        }

        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully.');
    }

    /** Delete student record */
    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }

    /** Search students by name, IC, or subject */
    public function search(Request $request)
    {
        return $this->index($request);
    }

    /** Validation rules for add/edit student forms */
    private function validateStudent(Request $request, ?int $studentId = null): array
    {
        $icRule = ['required', 'string', 'max:20', Rule::unique('students', 'ic')];
        if ($studentId) {
            $icRule[3] = Rule::unique('students', 'ic')->ignore($studentId);
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'classlevel' => ['required', 'string'],
            'school' => ['required', 'string', 'max:255'],
            'ic' => $icRule,
            'contact' => ['required', 'string', 'max:20'],
            'subject' => ['required', 'string'],
            'fee' => ['required', 'numeric', 'min:0'],
            'paymentstatus' => ['required', Rule::in(self::paymentStatuses())],
            'paymentdate' => ['nullable', 'date'],
        ], [
            'name.required' => 'Full name is required.',
            'fee.numeric' => 'Total fee must be a number.',
        ]);
    }
}
