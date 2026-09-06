@extends('Structure.layout')

@section('title')
   Register Student
@endsection


@section('content')
<div class="min-h-screen bg-slate-50 flex items-center justify-center p-4">

    <div class="w-full max-w-2xl bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="px-8 py-6 border-b border-slate-200">
            <h1 class="text-xl font-semibold text-slate-800">Student Registration</h1>
            <p class="text-sm text-slate-500 mt-1">Enter the student's details to create a profile</p>
        </div>

        <form action="{{ route('register') }}" method="POST" enctype="multipart/form-data" class="px-8 py-8 space-y-6">
            @csrf

            <div class="flex flex-col items-center gap-3">
                <div class="w-24 h-24 rounded-full bg-slate-100 border border-slate-300 flex items-center justify-center overflow-hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                </div>
                <div class="w-full max-w-xs">
                    <label for="profile" class="block text-sm font-medium text-slate-700 mb-1 text-center">Profile Photo</label>
                    <input type="file" id="profile_image" name="profile"
                        class="w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-slate-100 file:text-slate-700 file:text-sm file:font-medium hover:file:bg-slate-200 border border-slate-300 rounded-lg cursor-pointer" >
                    @error('profile')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="first_name" class="block text-sm font-medium text-slate-700 mb-1">First Name</label>
                    <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}" 
                        placeholder="e.g. John"
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-slate-800">
                    @error('first_name')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="last_name" class="block text-sm font-medium text-slate-700 mb-1">Last Name</label>
                    <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}"
                        placeholder="e.g. Doe"
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-slate-800">
                    @error('last_name')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

          
            </div>

            <div>
                <label for="other_names" class="block text-sm font-medium text-slate-700 mb-1">
                    Other Names <span class="text-slate-400 font-normal">(optional)</span>
                </label>
                <input type="text" id="other_names" name="other_names" value="{{ old('other_names') }}"
                    placeholder="e.g. Michael"
                    class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-slate-800">
                @error('other_names')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            
            <div>
                <label for="other_names" class="block text-sm font-medium text-slate-700 mb-1">
                    Student Reg No.
                </label>
                <input type="text" id="student_id" name="student_id" value="{{ old('student_id') }}"
                    placeholder="e.g. 123456GA"
                    class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-slate-800">
                @error('student_id')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="class" class="block text-sm font-medium text-slate-700 mb-1">Class</label>
                    <select id="class" name="class"
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-slate-800 bg-white">
                        <option selected>Select class</option>
                        @foreach (['JSS1' => 'JSS 1', 'JSS2' => 'JSS 2', 'JSS3' => 'JSS 3', 'SS1' => 'SS 1', 'SS2' => 'SS 2', 'SS3' => 'SS 3'] as $value => $label)
                            <option value="{{ $value }}" {{ old('class') === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('class')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="dob" class="block text-sm font-medium text-slate-700 mb-1">Date of Birth</label>
                    <input type="date" id="dob" name="birth" value="{{ old('birth') }}" 
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-slate-800">
                    @error('birth')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <button type="submit"
                class="w-full bg-slate-800 hover:bg-slate-900 text-white font-medium py-3 rounded-lg transition">
                Create Profile
            </button>

        </form>
    </div>

</div>

@endsection