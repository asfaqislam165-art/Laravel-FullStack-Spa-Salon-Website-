@extends('layouts.admin')

@section('admin-content')
<div class="max-w-3xl mx-auto py-6 space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-white tracking-wide">Add New Staff Member</h1>
        <a href="{{ route('admin.staff.index') }}" class="px-4 py-2 bg-neutral-800 hover:bg-neutral-700 text-neutral-300 rounded-xl text-xs font-medium transition border border-neutral-700 shadow">
            &larr; Back to Staff List
        </a>
    </div>

    @if($errors->any())
        <div class="bg-red-950/80 border border-red-500/50 text-red-200 p-4 rounded-xl text-sm shadow-lg space-y-1">
            <p class="font-semibold">Please fix the following errors:</p>
            <ul class="list-disc list-inside text-xs">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.staff.store') }}" method="POST" enctype="multipart/form-data" class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6 sm:p-8 space-y-6 shadow-2xl">
        @csrf

        <!-- Name Field -->
        <div>
            <label class="block text-xs uppercase tracking-wider text-neutral-400 font-semibold mb-2">Staff Name</label>
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="Enter staff name" class="w-full bg-neutral-800 text-white rounded-xl p-3 border-none text-sm ring-1 ring-neutral-700 focus:ring-2 focus:ring-brand-pink outline-none transition">
            @error('name') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <!-- Specialization Field (এটি অবশ্যই থাকতে হবে) -->
        <div>
            <label class="block text-xs uppercase tracking-wider text-neutral-400 font-semibold mb-2">Specialization</label>
            <input type="text" name="specialization" value="{{ old('specialization') }}" required placeholder="e.g. Senior Hair Stylist & Massage Expert" class="w-full bg-neutral-800 text-white rounded-xl p-3 border-none text-sm ring-1 ring-neutral-700 focus:ring-2 focus:ring-brand-pink outline-none transition">
            @error('specialization') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <!-- Email Field -->
        <div>
            <label class="block text-xs uppercase tracking-wider text-neutral-400 font-semibold mb-2">Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Enter email address" class="w-full bg-neutral-800 text-white rounded-xl p-3 border-none text-sm ring-1 ring-neutral-700 focus:ring-2 focus:ring-brand-pink outline-none transition">
            @error('email') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <!-- Phone Field -->
        <div>
            <label class="block text-xs uppercase tracking-wider text-neutral-400 font-semibold mb-2">Phone Number</label>
            <input type="text" name="phone" value="{{ old('phone') }}" placeholder="Enter phone number" class="w-full bg-neutral-800 text-white rounded-xl p-3 border-none text-sm ring-1 ring-neutral-700 focus:ring-2 focus:ring-brand-pink outline-none transition">
            @error('phone') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <!-- Image Upload Field -->
        <div>
            <label class="block text-xs uppercase tracking-wider text-neutral-400 font-semibold mb-2">Staff Photo</label>
            <input type="file" name="image" class="w-full text-xs text-neutral-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-neutral-800 file:text-white hover:file:bg-neutral-700 file:cursor-pointer cursor-pointer">
            @error('image') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <!-- Submit Button -->
        <div class="pt-4 border-t border-neutral-800 flex justify-end">
            <button type="submit" class="px-6 py-3 bg-brand-pink hover:opacity-90 text-black font-semibold rounded-xl text-sm transition shadow-lg cursor-pointer">
                Save Staff Member
            </button>
        </div>
    </form>
</div>
@endsection