<div class="bg-white rounded-xl border shadow-sm divide-y">
    @forelse ($items as $n)
        <div class="p-4 flex justify-between gap-4 {{ $n['read'] ? '' : 'bg-indigo-50' }}">
            <div>
                <div class="font-medium text-sm">{{ $n['title'] }} @unless ($n['read'])<span class="ml-1 inline-block w-2 h-2 bg-indigo-600 rounded-full"></span>@endunless</div>
                <div class="text-sm text-gray-600">{{ $n['body'] }}</div>
            </div>
            <div class="text-xs text-gray-400 whitespace-nowrap">{{ $n['time'] }}</div>
        </div>
    @empty
        <div class="p-8 text-center text-gray-500">No notifications.</div>
    @endforelse
</div>
