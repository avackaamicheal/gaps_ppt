@extends('layouts.admin')

@section('title', 'Administrative Activity Logs & Audit Trail')
@section('header', 'Audit Trail & Activity Logs')

@section('content')
<div class="space-y-6">

    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-espresso-dark tracking-tight">Administrative Activity Logs</h2>
            <p class="text-xs text-espresso/70 mt-1">
                Security audit trail of property updates, lead management changes, inspection schedules, and settings modifications.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-2xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                Immutable Event Logging
            </span>
        </div>
    </div>

    <!-- Filters Bar -->
    <div class="p-4 rounded-2xl bg-white border border-sand/80 shadow-xs">
        <form method="GET" action="{{ route('admin.activity-logs.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-center">

            <!-- Action Filter -->
            <div>
                <select name="action"
                        class="w-full px-3.5 py-2 rounded-xl bg-ivory/50 border border-sand text-xs text-espresso-dark focus:outline-hidden focus:ring-2 focus:ring-terracotta/25 focus:border-terracotta transition-colors">
                    <option value="">All Event Types</option>
                    @foreach ($actions as $act)
                        <option value="{{ $act }}" {{ $currentAction === $act ? 'selected' : '' }}>
                            {{ $act }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Search Filter -->
            <div>
                <input type="text" name="search" value="{{ $search }}"
                       placeholder="Search event description, IP, or action..."
                       class="w-full px-3.5 py-2 rounded-xl bg-ivory/50 border border-sand text-xs text-espresso-dark placeholder-espresso/45 focus:outline-hidden focus:ring-2 focus:ring-terracotta/25 focus:border-terracotta transition-colors">
            </div>

            <!-- Buttons -->
            <div class="flex items-center gap-2">
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-terracotta hover:bg-terracotta-dark text-white text-xs font-bold transition-colors cursor-pointer">
                    Apply Filter
                </button>
                @if ($currentAction || $search)
                    <a href="{{ route('admin.activity-logs.index') }}"
                       class="px-3 py-2 rounded-xl text-xs text-espresso/70 hover:text-espresso-dark transition-colors">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Activity Log Table -->
    <div class="bg-white border border-sand/80 rounded-2xl overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-espresso">
                <thead class="bg-ivory/75 text-3xs uppercase tracking-wider text-espresso/70 border-b border-sand/70">
                    <tr>
                        <th class="py-3.5 px-4 font-bold">Timestamp</th>
                        <th class="py-3.5 px-4 font-bold">Admin Actor</th>
                        <th class="py-3.5 px-4 font-bold">Action Event</th>
                        <th class="py-3.5 px-4 font-bold">Event Summary</th>
                        <th class="py-3.5 px-4 font-bold">IP Address</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sand/50 font-medium">
                    @forelse ($logs as $log)
                        <tr class="hover:bg-ivory/60 transition-colors">
                            <!-- Timestamp -->
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="font-mono text-espresso-dark text-xs">{{ $log->created_at->format('M j, Y • H:i') }}</span>
                                <span class="block text-3xs text-espresso/55">{{ $log->created_at->diffForHumans() }}</span>
                            </td>

                            <!-- Actor -->
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if ($log->user)
                                    <div class="flex items-center gap-2">
                                        <div class="w-6 h-6 rounded-md bg-terracotta/15 text-terracotta-dark flex items-center justify-center font-bold text-3xs">
                                            {{ strtoupper(substr($log->user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="font-semibold text-espresso-dark text-xs">{{ $log->user->name }}</p>
                                            <p class="text-3xs text-espresso/55">{{ $log->user->email }}</p>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-2xs text-espresso/55 italic">System / Automated</span>
                                @endif
                            </td>

                            <!-- Action Badge -->
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @php
                                    $badgeColor = match(explode('.', $log->action)[0] ?? '') {
                                        'property' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'lead' => 'bg-sky-50 text-sky-700 border-sky-200',
                                        'inspection' => 'bg-amber-50 text-amber-800 border-amber-200',
                                        'testimonial' => 'bg-purple-50 text-purple-700 border-purple-200',
                                        'settings' => 'bg-sand/60 text-espresso-dark border-sand',
                                        default => 'bg-ivory text-espresso border-sand/70',
                                    };
                                @endphp
                                <span class="px-2.5 py-1 rounded-md text-3xs font-mono font-bold border {{ $badgeColor }}">
                                    {{ $log->action }}
                                </span>
                            </td>

                            <!-- Summary -->
                            <td class="py-3.5 px-4">
                                <p class="text-espresso-dark text-xs">{{ $log->description }}</p>
                                @if (!empty($log->properties))
                                    <div class="mt-1 text-3xs font-mono text-espresso/65 flex flex-wrap gap-2">
                                        @foreach ($log->properties as $k => $v)
                                            <span class="px-1.5 py-0.5 rounded bg-ivory border border-sand/70">
                                                {{ $k }}: {{ is_array($v) ? json_encode($v) : $v }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </td>

                            <!-- IP Address -->
                            <td class="py-3.5 px-4 whitespace-nowrap font-mono text-2xs text-espresso/65">
                                {{ $log->ip_address ?: '127.0.0.1' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-espresso/60">
                                <div class="max-w-sm mx-auto space-y-2">
                                    <p class="font-bold text-espresso-dark text-sm">No activity events found</p>
                                    <p class="text-xs text-espresso/65">Administrative actions will automatically generate audit logs here.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($logs->hasPages())
            <div class="p-4 border-t border-sand/70 bg-ivory/50">
                {{ $logs->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
