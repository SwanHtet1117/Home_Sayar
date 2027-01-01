@forelse ($notifications as $notification)
    @php($notificationData = $notification->data)
    <div class="border-b border-gray-100 px-4 py-3 {{ $notification->read_at ? 'bg-white' : 'bg-green-50/60' }}">
        <div class="flex items-start">
            <span class="mr-3 mt-2 h-2.5 w-2.5 flex-shrink-0 rounded-full {{ $notification->read_at ? 'bg-gray-300' : 'bg-green-600' }}" aria-hidden="true"></span>
            <div class="min-w-0 flex-1">
                @if (! empty($notificationData['url']))
                    <a href="{{ $notificationData['url'] }}" class="text-sm font-semibold text-gray-900 hover:text-green-700">
                        {{ $notificationData['title'] ?? 'Notification' }}
                    </a>
                @else
                    <p class="text-sm font-semibold text-gray-900">{{ $notificationData['title'] ?? 'Notification' }}</p>
                @endif
                <p class="mt-1 text-sm text-gray-600">{{ $notificationData['message'] ?? 'You have a new notification.' }}</p>
                <div class="mt-2 flex items-center justify-between gap-3">
                    <p class="text-xs text-gray-400">{{ $notification->created_at?->diffForHumans() ?? '—' }}</p>
                    @unless ($notification->read_at)
                        <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                            @csrf
                            <button type="submit" class="text-xs font-semibold text-green-700 hover:text-green-900">
                                Mark as read
                            </button>
                        </form>
                    @endunless
                </div>
            </div>
        </div>
    </div>
@empty
    <p class="px-4 py-8 text-center text-sm text-gray-500">You have no notifications.</p>
@endforelse
