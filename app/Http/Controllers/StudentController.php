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
        $validated['have_sibling'] = $request->has('have_sibling') ? 1 : 0;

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
            'message' => "បានបញ្ចូលសិស្សឈ្មោះ " . ($student->name_khmer ?? $student->name_english ?? 'N/A') . " (ID: " . ($student->student_ID ?? 'N/A') . ")",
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
        $validated['have_sibling'] = $request->has('have_sibling') ? 1 : 0;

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
            'message' => "បានកែប្រែព័ត៌មានសិស្ស " . ($student->name_khmer ?? $student->name_english ?? 'N/A') . " (ID: " . ($student->student_ID ?? 'N/A') . ")",
            'type'    => 'updated',
            'is_read' => false,
        ]);

        return redirect()->route('admin.students.index')->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $group = $student->dormGroup;
        $studentName = $student->name_khmer ?? $student->name_english ?? 'N/A';
        $studentId   = $student->student_ID ?? 'N/A';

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
    // BULK IMPORT SECTION (IMPORT EXCEL & PHOTOS - NULLABLE SUPPORT)
    // =========================================================================

    // ១. Import ទិន្នន័យនិស្សិតពី Excel (អាចទទេ/Null បាន)
    public function importExcel(Request $request)
    {
        $rows = $request->input('students', []);

        if (empty($rows)) {
            return response()->json([
                'success' => false,
                'message' => 'មិនមានទិន្នន័យក្នុង Excel ទេ!'
            ], 422);
        }

        $importedCount = 0;
        $affectedGroupIds = [];

        foreach ($rows as $row) {
            // រំលងជួរដែលទទេទាំងស្រុង (គ្មានទាំង ID និងឈ្មោះ)
            if (empty($row['student_ID']) && empty($row['name_khmer']) && empty($row['name_english'])) {
                continue;
            }

            // ស្វែងរក Dorm Group ID តាមឈ្មោះ (បើមិនមាន ឬពេញ ទុក null)
            $dormGroupId = null;
            if (!empty($row['dorm_group_name'])) {
                $group = DormGroup::where('group_name', 'LIKE', trim($row['dorm_group_name']))->first();
                if ($group) {
                    $existingStudent = !empty($row['student_ID'])
                        ? Student::where('student_ID', trim($row['student_ID']))->first()
                        : null;

                    if (!$this->capacityError($group->id, $existingStudent)) {
                        $dormGroupId = $group->id;
                    }
                }
            }

            // បម្លែង Date of Birth ឱ្យត្រឹមត្រូវ (គាំទ្រទាំង Excel Serial Date និង String Date)
            $dob = null;
            if (!empty($row['date_of_birth'])) {
                if (is_numeric($row['date_of_birth'])) {
                    $unixDate = ($row['date_of_birth'] - 25569) * 86400;
                    $dob = gmdate('Y-m-d', (int) $unixDate);
                } else {
                    $timestamp = strtotime($row['date_of_birth']);
                    $dob = $timestamp ? date('Y-m-d', $timestamp) : null;
                }
            }

            $studentIdClean = !empty($row['student_ID']) ? trim($row['student_ID']) : null;

            $data = [
                'student_ID'     => $studentIdClean,
                'dorm_group_id'  => $dormGroupId,
                'name_khmer'     => !empty($row['name_khmer']) ? trim($row['name_khmer']) : null,
                'name_english'   => !empty($row['name_english']) ? trim($row['name_english']) : null,
                'gender'         => !empty($row['gender']) ? strtolower(trim($row['gender'])) : null,
                'date_of_birth'  => $dob,
                'place_of_birth' => !empty($row['place_of_birth']) ? trim($row['place_of_birth']) : null,
                'phone_number'   => !empty($row['phone_number']) ? trim($row['phone_number']) : null,
                'email'          => !empty($row['email']) ? trim($row['email']) : null,
                'family'         => !empty($row['family']) ? trim($row['family']) : null,
                'have_sibling'   => !empty($row['have_sibling']) ? 1 : 0,
                'full_time'      => isset($row['full_time']) ? (int) $row['full_time'] : 0,
                'absent'         => isset($row['absent']) ? (int) $row['absent'] : 0,
                'permission'     => isset($row['permission']) ? (int) $row['permission'] : 0,
                'mother_name'    => !empty($row['mother_name']) ? trim($row['mother_name']) : null,
                'mother_phone'   => !empty($row['mother_phone']) ? trim($row['mother_phone']) : null,
                'mother_job'     => !empty($row['mother_job']) ? trim($row['mother_job']) : null,
                'father_name'    => !empty($row['father_name']) ? trim($row['father_name']) : null,
                'father_phone'   => !empty($row['father_phone']) ? trim($row['father_phone']) : null,
                'father_job'     => !empty($row['father_job']) ? trim($row['father_job']) : null,
            ];

            if ($studentIdClean) {
                $existing = Student::where('student_ID', $studentIdClean)->first();
                if ($existing && $existing->dorm_group_id) {
                    $affectedGroupIds[] = $existing->dorm_group_id;
                }
                $student = Student::updateOrCreate(['student_ID' => $studentIdClean], $data);
            } else {
                $student = Student::create($data);
            }

            if ($student->dorm_group_id) {
                $affectedGroupIds[] = $student->dorm_group_id;
            }

            $importedCount++;
        }

        // ធ្វើបច្ចុប្បន្នភាពចំនួនសិស្សក្នុងក្រុមដែលពាក់ព័ន្ធ
        foreach (array_unique($affectedGroupIds) as $gId) {
            DormGroup::find($gId)?->syncStudentCount();
        }

        // កត់ត្រា Notification
        AdminNotification::create([
            'title'   => 'នាំចូលទិន្នន័យសិស្សតាម Excel',
            'message' => "បាននាំចូលទិន្នន័យសិស្សចំនួន {$importedCount} នាក់ពី Excel",
            'type'    => 'created',
            'is_read' => false,
        ]);

        session()->flash('success', "បាននាំចូលទិន្នន័យនិស្សិតចំនួន {$importedCount} នាក់ដោយជោគជ័យ!");

        return response()->json(['success' => true]);
    }

    // ២. Import រូបថតច្រើនសន្លឹក (ផ្គូផ្គងតាមឈ្មោះ File = Student_ID)
    public function importPhotos(Request $request)
    {
        $request->validate([
            'photos'   => 'required|array',
            'photos.*' => 'image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ]);

        $createIfMissing = $request->boolean('create_if_missing');
        $matchedCount = 0;

        foreach ($request->file('photos') as $file) {
            // ដកយកឈ្មោះ File ដោយគ្មាន Extension (ឧ. WT-001.jpg -> WT-001)
            $studentId = trim(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
            if ($studentId === '') {
                continue;
            }

            $student = Student::where('student_ID', $studentId)->first();

            if ($student || $createIfMissing) {
                if ($student && $student->profile_image) {
                    Storage::disk('public')->delete($student->profile_image);
                }

                // រក្សាទុកក្នុង folder 'profiles' ឱ្យដូចមុខងារ store() និង update()
                $path = $file->store('profiles', 'public');

                if ($student) {
                    $student->update(['profile_image' => $path]);
                } else {
                    Student::create([
                        'student_ID'    => $studentId,
                        'profile_image' => $path,
                    ]);
                }

                $matchedCount++;
            }
        }

        if ($matchedCount > 0) {
            AdminNotification::create([
                'title'   => 'នាំចូលរូបថតសិស្ស',
                'message' => "បានផ្ទុកឡើង និងផ្គូផ្គងរូបថតសិស្សចំនួន {$matchedCount} សន្លឹក",
                'type'    => 'updated',
                'is_read' => false,
            ]);
        }

        return redirect()->route('admin.students.index')
            ->with('success', "បានផ្ទុកឡើង និងផ្គូផ្គងរូបថតនិស្សិតចំនួន {$matchedCount} សន្លឹកដោយជោគជ័យ!");
    }

    // =========================================================================
    // PUBLIC REGISTRATION SECTION (សម្រាប់ Folder register_student ខាងក្រៅ)
    // =========================================================================

    public function publicCreate()
    {
        return view('register_student.create');
    }

    public function publicStore(Request $request)
    {
        $validated = $request->validate($this->rules(null, true));

        $validated['have_sibling'] = $request->has('have_sibling') ? 1 : 0;
        $validated['dorm_group_id'] = null;

        if ($request->hasFile('profile_image')) {
            $validated['profile_image'] = $request->file('profile_image')->store('profiles', 'public');
        }

        $student = Student::create($validated);

        AdminNotification::create([
            'title'   => 'មានសិស្សថ្មីចុះឈ្មោះ',
            'message' => "មានសិស្សថ្មីចុះឈ្មោះ៖ ID: {$student->student_ID} - ឈ្មោះ៖ {$student->name_khmer} ({$student->name_english})",
            'type'    => 'registered',
            'is_read' => false,
        ]);

        return redirect()->route('student.public.success', $student->id)
            ->with('welcome_message', 'Welcome to our World Team Dom');
    }

    public function publicSuccess(Student $student)
    {
        $student->load('dormGroup');

        return view('register_student.success', compact('student'));
    }

    public function publicEdit(Student $student)
    {
        return view('register_student.edit', compact('student'));
    }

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

    // Shared validation rules: Public តម្រូវឱ្យបំពេញពេញលេញ, ឯ Admin អាចទទេ (nullable) បាន
    private function rules(?int $ignoreId = null, bool $isPublic = false): array
    {
        $req = $isPublic ? 'required' : 'nullable';

        $uniqueStudentId = $ignoreId
            ? "unique:students,student_ID,{$ignoreId}"
            : 'unique:students,student_ID';

        $uniqueEmail = $ignoreId
            ? "{$req}|email|unique:students,email,{$ignoreId}"
            : "{$req}|email|unique:students,email";

        return [
            'dorm_group_id'  => 'nullable|exists:dorm_groups,id',
            'student_ID'     => "{$req}|string|max:50|{$uniqueStudentId}",
            'name_khmer'     => "{$req}|string|max:255",
            'name_english'   => "{$req}|string|max:255",
            'gender'         => "{$req}|in:male,female,other",
            'date_of_birth'  => "{$req}|date|before:today",
            'place_of_birth' => 'nullable|string|max:255',
            'phone_number'   => "{$req}|string|regex:/^[0-9+\-\s]{8,20}$/",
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

        if ($currentStudent && $currentStudent->dorm_group_id == $groupId) {
            $count--;
        }

        if ($count >= $group->maximum_capacity) {
            return 'Cannot assign this student to the selected group because the dormitory group is full.';
        }

        return null;
    }
}