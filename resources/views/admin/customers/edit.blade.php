@extends('layouts.admin')

@section('title', 'Edit Customer: ' . $customer->name)
@section('header', 'Edit Customer Profile')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <div>
        <a href="{{ route('admin.customers.show', $customer) }}" class="text-xs text-espresso/65 hover:text-terracotta-dark flex items-center gap-1 mb-2">
            &larr; Back to Customer Profile
        </a>
        <h2 class="text-2xl font-bold text-espresso-dark tracking-tight">Edit: {{ $customer->name }}</h2>
        <p class="text-xs text-espresso/65 mt-1">
            Update contact details or confidential notes for this client.
        </p>
    </div>

    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1">
            <p class="font-bold">Please correct the following errors:</p>
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.customers.update', $customer) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="p-6 sm:p-8 rounded-2xl bg-white border border-sand/80 space-y-4 shadow-xl">
            <div>
                <label class="block text-2xs font-bold uppercase tracking-wider text-espresso mb-1.5">
                    Customer / Client Name <span class="text-rose-700">*</span>
                </label>
                <input type="text" name="name" value="{{ old('name', $customer->name) }}" required
                       class="w-full px-4 py-2.5 rounded-xl bg-ivory/60 border border-sand text-xs text-espresso-dark placeholder-espresso/45 focus:outline-hidden focus:border-terracotta">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-2xs font-bold uppercase tracking-wider text-espresso mb-1.5">
                        Phone Number <span class="text-rose-700">*</span>
                    </label>
                    <input type="tel" name="phone" value="{{ old('phone', $customer->phone) }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-ivory/60 border border-sand text-xs text-espresso-dark placeholder-espresso/45 focus:outline-hidden focus:border-terracotta">
                </div>

                <div>
                    <label class="block text-2xs font-bold uppercase tracking-wider text-espresso mb-1.5">
                        Email Address <span class="text-espresso/55 font-normal">(Optional)</span>
                    </label>
                    <input type="email" name="email" value="{{ old('email', $customer->email) }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-ivory/60 border border-sand text-xs text-espresso-dark placeholder-espresso/45 focus:outline-hidden focus:border-terracotta">
                </div>
            </div>

            <div>
                <label class="block text-2xs font-bold uppercase tracking-wider text-espresso mb-1.5">
                    Primary Origin / Lead Source <span class="text-rose-700">*</span>
                </label>
                <select name="source" required
                        class="w-full px-4 py-2.5 rounded-xl bg-ivory/60 border border-sand text-xs text-espresso-dark focus:outline-hidden focus:border-terracotta">
                    @foreach (\App\Models\Customer::SOURCES as $code => $label)
                        <option value="{{ $code }}" {{ old('source', $customer->source) === $code ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-2xs font-bold uppercase tracking-wider text-espresso mb-1.5">
                    Internal Client Notes & Profile Preferences
                </label>
                <textarea name="notes" rows="3"
                          class="w-full px-4 py-2.5 rounded-xl bg-ivory/60 border border-sand text-xs text-espresso-dark placeholder-espresso/45 focus:outline-hidden focus:border-terracotta">{{ old('notes', $customer->notes) }}</textarea>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.customers.show', $customer) }}"
               class="px-5 py-2.5 rounded-xl bg-white hover:bg-sand/40 text-espresso font-semibold text-xs border border-sand/80 transition-colors">
                Cancel
            </a>
            <button type="submit"
                    class="px-6 py-2.5 rounded-xl bg-terracotta hover:bg-terracotta-dark text-white font-bold text-xs shadow-lg shadow-terracotta/20 transition-all cursor-pointer">
                Save Changes
            </button>
        </div>
    </form>

</div>
@endsection

