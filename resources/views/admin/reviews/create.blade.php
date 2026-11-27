@extends('layouts.admin')

@section('admin-content')
<div class="max-w-3xl mx-auto py-6 space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-white tracking-wide">Add Client Review</h1>
        <a href="{{ route('admin.reviews.index') }}" class="px-4 py-2 bg-neutral-800 hover:bg-neutral-700 text-neutral-300 rounded-xl text-xs font-medium transition border border-neutral-700">
            &larr; Back
        </a>
    </div>

    <form action="{{ route('admin.reviews.store') }}" method="POST" enctype="multipart/form-data" class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6 sm:p-8 space-y-6 shadow-2xl">
        @csrf

        <div>
            <label class="block text-xs uppercase tracking-wider text-neutral-400 font-semibold mb-2">Client Name</label>
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Sarah Johnson" class="w-full bg-neutral-800 text-white rounded-xl p-3 border-none text-sm ring-1 ring-neutral-700 focus:ring-2 focus:ring-brand-pink outline-none transition">
        </div>

        <div>
            <label class="block text-xs uppercase tracking-wider text-neutral-400 font-semibold mb-2">Rating (1 to 5)</label>
            <select name="rating" class="w-full bg-neutral-800 text-white rounded-xl p-3 border-none text-sm ring-1 ring-neutral-700 focus:ring-2 focus:ring-brand-pink outline-none transition">
                <option value="5">5 Stars - Excellent</option>
                <option value="4">4 Stars - Very Good</option>
                <option value="3">3 Stars - Good</option>
                <option value="2">2 Stars - Fair</option>
                <option value="1">1 Star - Poor</option>
            </select>
        </div>

        <div>
            <label class="block text-xs uppercase tracking-wider text-neutral-400 font-semibold mb-2">Review Comment</label>
            <textarea name="comment" rows="4" required placeholder="Write the review message here..." class="w-full bg-neutral-800 text-white rounded-xl p-3 border-none text-sm ring-1 ring-neutral-700 focus:ring-2 focus:ring-brand-pink outline-none transition">{{ old('comment') }}</textarea>
        </div>

        <div>
            <label class="block text-xs uppercase tracking-wider text-neutral-400 font-semibold mb-2">Client Photo (Optional)</label>
            <input type="file" name="image" class="w-full text-xs text-neutral-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-neutral-800 file:text-white hover:file:bg-neutral-700 file:cursor-pointer cursor-pointer">
        </div>

        <div class="pt-4 border-t border-neutral-800 flex justify-end">
            <button type="submit" class="px-6 py-3 bg-brand-pink hover:opacity-90 text-black font-semibold rounded-xl text-sm transition shadow-lg cursor-pointer">
                Save Review
            </button>
        </div>
    </form>
</div>
@endsection