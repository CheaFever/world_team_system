<?php

namespace App\Http\Controllers;

use App\Models\AdminNotification;
use App\Models\DormGroup;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    // =========================================================================
    // ADMIN SECTION (គ្រប់គ្រងសិស្សក្នុងផ្ទាំង Admin)
    // =========================================================================

    // List students (with dorm group)
    public function index(Request $request)
    {
        $query = Student::with('dormGroup')->latest();

        // --- Search by student ID, Khmer name, English name, phone, email ---
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('student_ID', 'like', "%{$search}%")
                    ->orWhere('name_khmer', 'like', "%{$search}%")
                    ->orWhere('name_english', 'like', "%{$search}%")
                    ->orWhere('phone_number', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // --- Filter by gender / dorm group ---
        if ($gender = $request->input('gender')) {
            $query->where('gender', $gender);
        }
        if ($groupId = $request->input('dorm_group_id')) {
            $query->where('dorm_group_id', $groupId);
        }

        $students = $query->get();
        $groups = DormGroup::all();

        return view('admin.students.index', compact('students', 'groups'));
    }

    public function create()
    {
        $groups = DormGroup::all();

        return view('admin.students.create', compact('groups'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        // Capacity check before assigning the group
        if ($error = $this->capacityError($validated['dorm_group_id'] ?? null, null)) {
            return back()->withErrors(['dorm_group_id' => $error])->withInput();
        }

        // Upload profile image (validated: jpg/png/jpeg/gif/webp, max 2MB)
        if ($request->hasFile('profile_image')) {
            $validated['profile_image'] = $request->file('profile_image')->store('profiles', 'public');
        }

        $student = Student::create($validated);

        // Keep the group's student counter in sync
        if ($student->dormGroup) {
            $student->dormGroup->syncStudentCount();
        }

        // កត់ត្រា Notification ពេល Admin បញ្ចូលសិស្សថ្មី
        AdminNotification::create([
            'title'   => 'សិស្សថ្មីត្រូវបានបញ្ចូល',
            'message' => "បានបញ្ចូលសិស្សឈ្មោះ {$student->name_khmer} (ID: {$student->student_ID})",
            'type'    => 'created',
            'is_read' => false,
        ]);

        return redirect()->route('admin.students.index')->with('success', 'Student registered successfully.');
    }

    public function show(Student $student)
    {
        $student->load('dormGroup');

        return view('admin.students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $groups = DormGroup::all();

        return view('admin.students.edit', compact('student', 'groups'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate($this->rules($student->id));

        // Capacity check when changing (or keeping) a group
        if ($error = $this->capacityError($validated['dorm_group_id'] ?? null, $student)) {
            return back()->withErrors(['dorm_group_id' => $error])->withInput();
        }

        $oldGroupId = $student->dorm_group_id;

        if ($request->hasFile('profile_image')) {
            if ($student->profile_image) {
                Storage::disk('public')->delete($student->profile_image);
            }
            $validated['profile_image'] = $request->file('profile_image')->store('profiles', 'public');
        }

        $student->update($validated);

        // Recalculate counters for the old and the new group
        if ($oldGroupId && $oldGroupId != $student->dorm_group_id) {
            DormGroup::find($oldGroupId)?->syncStudentCount();
        }
        if ($student->dormGroup) {
            $student->dormGroup->syncStudentCount();
        }

        // កត់ត្រា Notification ពេលកែសម្រួលព័ត៌មានសិស្ស
        AdminNotification::create([
            'title'   => 'ទិន្នន័យសិស្សត្រូវបានកែប្រែ',
            'message' => "បានកែប្រែព័ត៌មានសិស្ស {$student->name_khmer} (ID: {$student->student_ID})",
            'type'    => 'updated',
            'is_read' => false,
        ]);

        return redirect()->route('admin.students.index')->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $group = $student->dormGroup;
        $studentName = $student->name_khmer;
        $studentId   = $student->student_ID;

        if ($student->profile_image) {
            Storage::disk('public')->delete($student->profile_image);
        }

        $student->delete();

        // Keep the old group's counter in sync
        $group?->syncStudentCount();

        // កត់ត្រា Notification ពេលលុបសិស្ស
        AdminNotification::create([
            'title'   => 'សិស្សត្រូវបានលុប',
            'message' => "បានលុបសិស្សឈ្មោះ {$studentName} (ID: {$studentId}) ចេញពីប្រព័ន្ធ",
            'type'    => 'deleted',
            'is_read' => false,
        ]);

        return redirect()->route('admin.students.index')->with('success', 'Student deleted successfully.');
    }

    // =========================================================================
    // PUBLIC REGISTRATION SECTION (សម្រាប់ Folder register_student ខាងក្រៅ)
    // =========================================================================

    // ១. បង្ហាញ Form ចុះឈ្មោះខាងក្រៅ (មិនបាច់ទាញ DormGroup ទេ)
    public function publicCreate()
    {
        return view('register_student.create');
    }

    // ២. រក្សាទុកទិន្នន័យពេលសិស្សចុច Register
    public function publicStore(Request $request)
    {
        $validated = $request->validate($this->rules(null, true));

        // កំណត់តម្លៃ have_sibling ជា boolean (0 ឬ 1) និងទុក dorm_group_id ឱ្យទទេ (null)
        $validated['have_sibling'] = $request->has('have_sibling') ? 1 : 0;
        $validated['dorm_group_id'] = null;

        // Upload រូបភាព
        if ($request->hasFile('profile_image')) {
            $validated['profile_image'] = $request->file('profile_image')->store('profiles', 'public');
        }

        $student = Student::create($validated);

        // កត់ត្រា Notification ពេលសិស្សចុះឈ្មោះដោយខ្លួនឯង (កើនលេខ Notification លើកណ្តឹង Admin)
        AdminNotification::create([
            'title'   => 'មានសិស្សថ្មីចុះឈ្មោះ',
            'message' => "មានសិស្សថ្មីចុះឈ្មោះ៖ ID: {$student->student_ID} - ឈ្មោះ៖ {$student->name_khmer} ({$student->name_english})",
            'type'    => 'registered',
            'is_read' => false,
        ]);

        // បញ្ជូនទៅកាន់ទំព័រ success ក្នុង Folder register_student
        return redirect()->route('student.public.success', $student->id)
            ->with('welcome_message', 'Welcome to our World Team Dom');
    }

    // ៣. បង្ហាញព័ត៌មានសិស្ស និងសារ Welcome to our World Team Dom
    public function publicSuccess(Student $student)
    {
        $student->load('dormGroup');

        return view('register_student.success', compact('student'));
    }

    // ៤. បង្ហាញ Form កែប្រែព័ត៌មានចុះឈ្មោះ
    public function publicEdit(Student $student)
    {
        return view('register_student.edit', compact('student'));
    }

    // ៥. រក្សាទុកទិន្នន័យដែលសិស្សបានកែប្រែ
    public function publicUpdate(Request $request, Student $student)
    {
        $validated = $request->validate($this->rules($student->id, true));

        $validated['have_sibling'] = $request->has('have_sibling') ? 1 : 0;

        if ($request->hasFile('profile_image')) {
            if ($student->profile_image) {
                Storage::disk('public')->delete($student->profile_image);
            }
            $validated['profile_image'] = $request->file('profile_image')->store('profiles', 'public');
        }

        $student->update($validated);

        // កត់ត្រា Notification ប្រាប់ Admin ថាសិស្សបានកែប្រែព័ត៌មាន
        AdminNotification::create([
            'title'   => 'សិស្សបានកែប្រែព័ត៌មានចុះឈ្មោះ',
            'message' => "សិស្ស ID: {$student->student_ID} - ឈ្មោះ៖ {$student->name_khmer} ({$student->name_english}) បានកែប្រែព័ត៌មាន",
            'type'    => 'updated',
            'is_read' => false,
        ]);

        return redirect()->route('student.public.success', $student->id)
            ->with('welcome_message', 'ព័ត៌មានរបស់អ្នកត្រូវបានកែប្រែដោយជោគជ័យ!');
    }

    // =========================================================================
    // HELPER & VALIDATION METHODS (មុខងារជំនួយ និងផ្ទៀងផ្ទាត់ទិន្នន័យ)
    // =========================================================================

    // Shared validation rules
    private function rules(?int $ignoreId = null, bool $isPublic = false): array
    {
        $uniqueStudentId = $ignoreId ? "unique:students,student_ID,{$ignoreId}" : 'unique:students,student_ID';
        $uniqueEmail = $ignoreId ? "required|email|unique:students,email,{$ignoreId}" : 'required|email|unique:students,email';

        return [
            'dorm_group_id'  => $isPublic ? 'nullable' : 'required|exists:dorm_groups,id',
            'student_ID'     => "required|string|max:50|{$uniqueStudentId}",
            'name_khmer'     => 'required|string|max:255',
            'name_english'   => 'required|string|max:255',
            'gender'         => 'required|in:male,female,other',
            'date_of_birth'  => 'required|date|before:today',
            'place_of_birth' => 'nullable|string|max:255',
            'phone_number'   => 'required|string|regex:/^[0-9+\-\s]{8,20}$/',
            'full_time'      => 'nullable|integer|min:0',
            'absent'         => 'nullable|integer|min:0',
            'permission'     => 'nullable|integer|min:0',
            'email'          => $uniqueEmail,
            'family'         => 'nullable|string|max:255',
            'have_sibling'   => 'nullable|boolean',
            'mother_name'    => 'nullable|string|max:255',
            'mother_phone'   => 'nullable|string|max:20',
            'mother_job'     => 'nullable|string|max:255',
            'father_name'    => 'nullable|string|max:255',
            'father_phone'   => 'nullable|string|max:20',
            'father_job'     => 'nullable|string|max:255',
            'profile_image'  => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ];
    }

    // Capacity protection: block assignment when the group is full (e.g. 35/35)
    private function capacityError(?int $groupId, ?Student $currentStudent): ?string
    {
        if (! $groupId) {
            return null;
        }

        $group = DormGroup::find($groupId);
        if (! $group) {
            return 'Selected dorm group does not exist.';
        }

        $count = $group->students()->count();

        // If we are updating and the student is already in this group, don't count them twice
        if ($currentStudent && $currentStudent->dorm_group_id == $groupId) {
            $count--;
        }

        if ($count >= $group->maximum_capacity) {
            return 'Cannot assign this student to the selected group because the dormitory group is full.';
        }

        return null;
    }
}