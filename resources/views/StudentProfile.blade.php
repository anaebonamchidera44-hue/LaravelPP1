@extends('structure.layout')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-10">

    <div class="mb-5">
        <h1 class="text-xl font-semibold text-slate-800">Student Records</h1>
        <p class="text-sm text-slate-500 mt-1">{{ $stud->count() }} student(s) registered</p>
    </div>

    @section('nav')

        <form class="flex gap-2 items-center justify-center w-full h-full" method="GET" action="/">
            <input name="search" value="{{ old('search') }}" class="h-[50%] w-[50%] px-4 py-2 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:border-slate-800">

            <button type="submit" class=" bg-slate-600 px-4 text-center hover:bg-slate-700 text-white font-medium py-1 rounded-lg transition cursor-pointer">
                Search
            </button>
        </form>


        <a href="/Register" class="text-sm text-center font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg py-1 px-2 transition">
            +Add New Student
        </a>

        <a href="{{ route('welcome') }}" class="text-sm ml-4 text-center font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg py-1 px-2 transition">
            Send Email
        </a>
    @endsection

    <div class="grid grid-cols-1 w-[100%] sm:grid-cols-2 lg:grid-cols-4 gap-6">

        @forelse ($stud as $student)
            <div class="bg-white h-fit w-full rounded-xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">

                {{-- Profile image --}}
                <div class="flex justify-center pt-4 pb-3 bg-slate-50 border-b border-slate-200">
                    <div class="w-50 h-50 rounded-full bg-white border border-slate-300 overflow-hidden flex items-center justify-center">
                        @if ($student->profile)
                           <img src="{{ asset('storage/' . $student->profile) }}" alt="{{ $student->first_name }}" class="w-full h-full object-cover">
                        @else
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                        @endif
                    </div>
                </div>

                {{-- Details --}}
                <div class="px-4 py-3 space-y-2.5 flex-1">
                    <div class="flex justify-between text-sm gap-3">
                        <span class="text-slate-400 shrink-0">Full Name</span>
                        <span class="text-slate-700 font-medium text-right">
                            {{ $student->last_name }} {{ $student->first_name }} @if($student->other_names) {{ $student->other_names }}@endif 
                        </span>
                    </div>
                    <div class="flex justify-between text-sm gap-3">
                        <span class="text-slate-400 shrink-0">Class</span>
                        <span class="text-slate-700 font-medium text-right">{{ $student->class }}</span>
                    </div>
                    <div class="flex justify-between text-sm gap-3">
                        <span class="text-slate-400 shrink-0">Date of Birth</span>
                        <span class="text-slate-700 font-medium text-right">
                          {{ $student->birth->format('d M Y') }}
                        </span>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="border-t border-slate-200 px-6 py-3 flex items-center gap-3">
                    <a href="/edit/{{ $student->id }}"
                        class="flex-1 text-center text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg py-2 transition">
                        Edit
                    </a>

                    <form action="/delete/{{ $student->id }}" method="POST" class="flex-1"
                     
                        @csrf
                    
                        <input type="submit"
                            class="w-full text-center text-sm font-medium text-red-600 bg-red-50 hover:bg-red-100 rounded-lg py-2 transition"
                            value="Delete"
                        >
                    </form>
                </div>

            </div>
        @empty
            <div class="col-span-full text-center py-16 text-slate-400">
                No students registered yet.
            </div>
        @endforelse

    </div>

</div>
@endsection