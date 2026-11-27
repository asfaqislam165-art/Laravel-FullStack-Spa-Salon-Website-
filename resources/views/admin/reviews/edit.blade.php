@extends('layouts.admin')

@section('admin-content')
<div class="max-w-3xl mx-auto py-6 space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-white tracking-wide">Edit Client Review</h1>
        <a href="{{ route('admin.reviews.index') }}" class="px-4 py-2 bg-neutral-800 hover:bg-neutral-700 text-neutral-300 rounded-xl text-xs font-medium transition border border-neutral-700">
            &larr; Back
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

    <form action="{{ route('admin.reviews.update', $review->id) }}" method="POST" enctype="multipart/form-data" class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6 sm:p-8 space-y-6 shadow-2xl">
        @csrf
        @method('PUT')

        <!-- Client Name -->
        <div>
            <label class="block text-xs uppercase tracking-wider text-neutral-400 font-semibold mb-2">Client Name</label>
            <input type="text" name="name" value="{{ old('name', $review->name) }}" required placeholder="e.g. Sarah Johnson" class="w-full bg-neutral-800 text-white rounded-xl p-3 border-none text-sm ring-1 ring-neutral-700 focus:ring-2 focus:ring-brand-pink outline-none transition">
        </div>

        <!-- Rating -->
        <div>
            <label class="block text-xs uppercase tracking-wider text-neutral-400 font-semibold mb-2">Rating (1 to 5)</label>
            <select name="rating" class="w-full bg-neutral-800 text-white rounded-xl p-3 border-none text-sm ring-1 ring-neutral-700 focus:ring-2 focus:ring-brand-pink outline-none transition">
                <option value="5" {{ $review->rating == 5 ? 'selected' : '' }}>5 Stars - Excellent</option>
                <option value="4" {{ $review->rating == 4 ? 'selected' : '' }}>4 Stars - Very Good</option>
                <option value="3" {{ $review->rating == 3 ? 'selected' : '' }}>3 Stars - Good</option>
                <option value="2" {{ $review->rating == 2 ? 'selected' : '' }}>2 Stars - Fair</option>
                <option value="1" {{ $review->rating == 1 ? 'selected' : '' }}>1 Star - Poor</option>
            </select>
        </div>

        <!-- Comment -->
        <div>
            <label class="block text-xs uppercase tracking-wider text-neutral-400 font-semibold mb-2">Review Comment</label>
            <textarea name="comment" rows="4" required placeholder="Write the review message here..." class="w-full bg-neutral-800 text-white rounded-xl p-3 border-none text-sm ring-1 ring-neutral-700 focus:ring-2 focus:ring-brand-pink outline-none transition">{{ old('comment', $review->comment) }}</textarea>
        </div>

        <!-- Current & New Client Photo -->
        <div class="space-y-3">
            <label class="block text-xs uppercase tracking-wider text-neutral-400 font-semibold">Client Photo</label>
            
            @if($review->image)
                <div class="flex items-center gap-4">
                    <img src="{{ asset('storage/' . $review->image) }}" alt="Current Photo" class="w-16 h-16 rounded-full object-cover border border-neutral-700 shadow-md">
                    <span class="text-xs text-neutral-400">Current Photo (Upload new below to replace)</span>
                </div>
            @endif

            <input type="file" name="image" class="w-full text-xs text-neutral-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-neutral-800 file:text-white hover:file:bg-neutral-700 file:cursor-pointer cursor-pointer pt-2">
        </div>

        <!-- Submit Button -->
        <div class="pt-4 border-t border-neutral-800 flex justify-end">
            <button type="submit" class="px-6 py-3 bg-brand-pink hover:opacity-90 text-black font-semibold rounded-xl text-sm transition shadow-lg cursor-pointer">
                Update Review
            </button>
        </div>
    </form>
</div>
@endsection