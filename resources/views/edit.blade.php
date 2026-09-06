@extends('Structure.layout')

@section('title')
   Edit Student
@endsection


@section('content')
<div class="min-h-screen bg-slate-50 flex items-center justify-center p-4">

    <div class="w-full max-w-2xl bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="px-8 py-6 border-b border-slate-200">
            <h1 class="text-xl font-semibold text-slate-800">Update Profile</h1>
            <p class="text-sm text-slate-500 mt-1">Update your Profile information</p>
        </div>

        <form action="/update/{{ $edit->id }}" method="POST" enctype="multipart/form-data" class="px-8 py-8 space-y-6">
            @csrf

            <div class="flex flex-col items-center gap-3">
           
                <div class="w-full max-w-xs">
                    
                    @if ($edit->profile)
                        <div class="mb-3 rounded-full overflow-hidden border border-slate-300 w-28 h-28 mx-auto">
                            <img src="{{ asset('storage/' . $edit->profile) }}" alt="Current profile" class="w-full h-full object-cover">
                        </div>
                    @endif
                    <label for="profile" class="block text-sm font-medium text-slate-700 mb-1 text-center">Profile Photo</label>
                    <input type="file" id="profile_image" name="profile"
                        class="w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-slate-100 file:text-slate-700 file:text-sm file:font-medium hover:file:bg-slate-200 border border-slate-300 rounded-lg cursor-pointer">
                    @error('profile')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="first_name" class="block text-sm font-medium text-slate-700 mb-1">First Name</label>
                    <input type="text" id="first_name" name="first_name" value="{{ $edit->first_name }}" 
                        placeholder="e.g. John"
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-slate-800">
                    @error('first_name')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="last_name" class="block text-sm font-medium text-slate-700 mb-1">Last Name</label>
                    <input type="text" id="last_name" name="last_name" value="{{ $edit->last_name }}"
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
                <input type="text" id="other_names" name="other_names" value="{{ $edit->other_names }}"
                    placeholder="e.g. Michael"
                    class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-slate-800">
                @error('other_names')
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
                            <option value="{{ $value }}" {{ old('class', $edit->class) === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('class')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="dob" class="block text-sm font-medium text-slate-700 mb-1">Date of Birth</label>
                    <input type="date" id="dob" name="birth" value="{{ $edit->birth->format('Y-m-d') }}" 
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-slate-800">
                    @error('birth')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <button type="submit"
                class="w-full bg-slate-800 hover:bg-slate-900 text-white font-medium py-3 rounded-lg transition">
                Update Profile
            </button>

        </form>
    </div>

</div>

@endsection