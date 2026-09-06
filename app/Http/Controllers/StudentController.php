<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    function stud(Request $request)
    {
        $searchTerm = $request->query('search');
        $stud = Student::query()
        ->where('first_name', 'LIKE', '%' . $searchTerm . '%')
        ->orWhere('last_name', 'LIKE', '%' . $searchTerm . '%')
        ->orWhere('other_names', 'LIKE', '%' . $searchTerm . '%')
        ->orderBy('created_at', 'DESC')
        ->get();
        

        return view('StudentProfile', compact('stud'));
    }

    function createStud(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|min:3',
            'last_name' => 'required|min:3',
            'other_names' => 'nullable|min:3',
            'class' => 'required|in:JSS1,JSS2,JSS3,SS1,SS2,SS3',
            'birth' => 'required',
            'profile' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'student_id' => 'required|unique:students|min:10'
        ], [
            'first_name.required' => 'First Name should not be empty',
            'first_name.min' => 'First Name should not be less than 3 characters',
            'last_name.required' => 'Last Name should not be empty',
            'last_name.min' => 'Last Name should not be less than 3 characters',
            'other_names.min' => 'Name should not be less than 3 characters',
            'class.required' => 'Name of your class should not be empty',
            'birth.required' => 'Date of Birth should not be empty',
            'profile.required' => 'Profile picture should not be empty',
            'profile.image' => 'Profile picture must be an image',
            'profile.mimes' => 'Profile picture must be a jpg, jpeg, or png file',
            'profile.max' => 'Profile picture must not exceed 2MB',
            'student_id.required' => 'Student Id should not be empty',
            'student_id.unique' => 'Student already exists',
            'student_id.min' => 'Student Id should not be less than 10 characters',
        ]);

        $validated['profile'] = $request->file('profile')->store('Student_Profilepic', 'public');

        Student::create($validated);

        return redirect()->route('pro');
    }


    function show(int $id)
    {
        $edit = Student::find($id);

        return view('edit', compact('edit'));
    }

    function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'first_name' => 'required|min:3',
            'last_name' => 'required|min:3',
            'other_names' => 'nullable|min:3',
            'class' => 'required|in:JSS1,JSS2,JSS3,SS1,SS2,SS3',
            'birth' => 'required',
            'profile' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

        ], [
            'first_name.required' => 'First Name should not be empty',
            'first_name.min' => 'First Name should not be less than 3 characters',
            'last_name.required' => 'Last Name should not be empty',
            'last_name.min' => 'Last Name should not be less than 3 characters',
            'other_names.min' => 'Name should not be less than 3 characters',
            'class.required' => 'Name of your class should not be empty',
            'birth.required' => 'Date of Birth should not be empty',
            'profile.image' => 'Profile picture must be an image',
            'profile.mimes' => 'Profile picture must be a jpg, jpeg, or png file',
            'profile.max' => 'Profile picture must not exceed 2MB',
        ]);

        $student = Student::findOrFail($id);

        if ($request->hasFile('profile')) {
            $validated['profile'] = $request->file('profile')->store('Student_Profilepic', 'public');
        } else {
            unset($validated['profile']);
        }

        $student->update($validated);

        return redirect()->route('pro');
    }

    function delete(int $id)
    {
        $student = Student::find($id);
        $student->delete();

        return redirect()->route('pro');
    }



}
