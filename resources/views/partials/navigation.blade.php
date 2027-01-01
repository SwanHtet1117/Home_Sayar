@php
    $unreadNotificationCount = 0;
    $recentNotifications = collect();

    if (auth()->check()) {
        $notificationUser = auth()->user();
        $unreadNotificationCount = $notificationUser->unreadNotifications()->count();
        $recentNotifications = $notificationUser->notifications()->latest()->limit(8)->get();
    }
@endphp

<nav class="sticky top-0 z-50 border-b border-green-600 bg-white shadow-md backdrop-blur">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-2">
            <img src="{{ asset('images/home_sayar_logo.png') }}" alt="HomeSayar logo" class="h-10 w-auto rounded-lg" />
            <span class="text-lg font-bold text-green-700">HomeSayar</span>
        </a>

        <div class="flex flex-wrap items-center gap-2 text-bold text-gray-900">
            <a href="{{ route('home') }}" class="rounded-full px-3 py-1 transition {{ request()->routeIs('home') ? 'bg-green-500 text-white' : 'hover:bg-green-100 hover:text-green-700' }}">Home</a>
            <a href="{{ route('about.us') }}" class="rounded-full px-3 py-1 transition {{ request()->routeIs('about.us') ? 'bg-green-500 text-white' : 'hover:bg-green-100 hover:text-green-700' }}">About Us</a>
         
            <div class="group relative">
                <button type="button" class="flex items-center rounded-full px-3 py-1 transition {{ request()->routeIs('teacher.profile.submit', 'teachers.faq') ? 'bg-green-500 text-white' : 'hover:bg-green-100 hover:text-green-700' }} focus:outline-none" onclick="this.nextElementSibling.classList.toggle('hidden'); positionDropdown(this, this.nextElementSibling)">
                    Teachers
                    <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 26 26">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="fixed z-50 mt-1 hidden min-w-[400px] rounded-2xl border border-green-200 bg-white p-1 shadow-xl group-hover:block group-focus-within:block">
                    @auth
                        @if (auth()->user()->canApplyForTeacherProfile())
                            <a href="{{ route('teacher.profile.submit') }}" class="block rounded-lg px-2 py-1 text-sm transition {{ request()->routeIs('teacher.profile.submit') ? 'bg-green-100 text-green-700' : 'hover:bg-green-50 hover:text-green-700' }}">Teacher Application Form</a>
                        @else
                            <a href="{{ route('teacher.profile.detail') }}" class="block rounded-lg px-2 py-1 text-sm transition {{ request()->routeIs('teacher.profile.detail') ? 'bg-green-100 text-green-700' : 'hover:bg-green-50 hover:text-green-700' }}">View Application Status</a>
                        @endif
                    @else
                        <a href="{{ route('teacher.profile.submit') }}" class="block rounded-lg px-2 py-1 text-sm transition {{ request()->routeIs('teacher.profile.submit') ? 'bg-green-100 text-green-700' : 'hover:bg-green-50 hover:text-green-700' }}">Teacher Application Form</a>
                    @endauth
                    <a href="{{ route('teachers.faq') }}" class="mt-1 block rounded-lg px-2 py-1 text-sm transition {{ request()->routeIs('teachers.faq') ? 'bg-green-100 text-green-700' : 'hover:bg-green-50 hover:text-green-700' }}">FAQs for Teacher</a>
                    <a href="{{ route('teacher.feedback') }}" class="mt-1 block rounded-lg px-2 py-1 text-sm transition {{ request()->routeIs('teacher.feedback') ? 'bg-green-100 text-green-700' : 'hover:bg-green-50 hover:text-green-700' }}">Feedback Parent</a>
                </div>
            </div>
            <div class="group relative">
                <button type="button" class="flex items-center rounded-full px-3 py-1 transition {{ request()->routeIs('parent.profile.create', 'parent.search_teacher', 'parents.faq') ? 'bg-green-500 text-white' : 'hover:bg-green-100 hover:text-green-700' }} focus:outline-none" onclick="this.nextElementSibling.classList.toggle('hidden'); positionDropdown(this, this.nextElementSibling)">
                    Parents
                    <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 26 26">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="fixed z-50 mt-1 hidden min-w-[400px] rounded-2xl border border-green-200 bg-white p-1 shadow-xl group-hover:block group-focus-within:block">
                    <a href="{{ route('parent.profile.create') }}" class="block rounded-lg px-2 py-1 text-sm transition {{ request()->routeIs('parent.profile.create') ? 'bg-green-100 text-green-700' : 'hover:bg-green-50 hover:text-green-700' }}">Parent Application Form</a>
                    <a href="{{ route('parent.search_teacher') }}" class="mt-1 block rounded-lg px-2 py-1 text-sm transition {{ request()->routeIs('parent.search_teacher') ? 'bg-green-100 text-green-700' : 'hover:bg-green-50 hover:text-green-700' }}">Search Teachers</a>
                    <a href="{{ route('parent.teacher_request') }}" class="mt-1 block rounded-lg px-2 py-1 text-sm transition {{ request()->routeIs('parent.teacher_request') ? 'bg-green-100 text-green-700' : 'hover:bg-green-50 hover:text-green-700' }}">Request Training</a>
                    <a href="{{ route('parents.faq') }}" class="mt-1 block rounded-lg px-2 py-1 text-sm transition {{ request()->routeIs('parents.faq') ? 'bg-green-100 text-green-700' : 'hover:bg-green-50 hover:text-green-700' }}">FAQs for Parents</a>
                    <a href="{{ route('parent.feedback') }}" class="mt-1 block rounded-lg px-2 py-1 text-sm transition {{ request()->routeIs('parent.feedback') ? 'bg-green-100 text-green-700' : 'hover:bg-green-50 hover:text-green-700' }}">Feedback Teacher</a>
                </div>
            </div>
            <a href="{{ route('marketplace') }}" class="rounded-full px-3 py-1 transition {{ request()->routeIs('marketplace') ? 'bg-green-500 text-white' : 'hover:bg-green-100 hover:text-green-700' }}">Marketplace</a>
            <a href="{{ route('events') }}" class="rounded-full px-3 py-1 transition {{ request()->routeIs('events') ? 'bg-green-500 text-white' : 'hover:bg-green-100 hover:text-green-700' }}">Events</a>
            <a href="{{ route('blogs') }}" class="rounded-full px-3 py-1 transition {{ request()->routeIs('blogs') ? 'bg-green-500 text-white' : 'hover:bg-green-100 hover:text-green-700' }}">Blogs</a>
            <a href="{{ route('jobs') }}" class="rounded-full px-3 py-1 transition {{ request()->routeIs('jobs') ? 'bg-green-500 text-white' : 'hover:bg-green-100 hover:text-green-700' }}">Jobs</a>            
            <a href="{{ route('contact.us') }}" class="rounded-full px-3 py-1 transition {{ request()->routeIs('contact.us') ? 'bg-green-500 text-white' : 'hover:bg-green-100 hover:text-green-700' }}">Contact Us</a>
            
            @if (! auth()->check())
                <a href="{{ route('login') }}" class="rounded-full px-3 py-1 transition {{ request()->routeIs('login') ? 'bg-green-500 text-white' : 'hover:bg-green-100 hover:text-green-700' }}">Login</a>
            @else
                <!-- notifications -->
                <div class="group relative">
                    <button type="button" id="notificationButton" data-feed-url="{{ route('notifications.feed') }}" aria-label="Notifications, {{ $unreadNotificationCount }} unread" aria-haspopup="dialog" class="relative flex items-center rounded-full px-3 py-1 transition hover:bg-green-100 hover:text-green-700 focus:outline-none" onclick="openNotificationModal()">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        <span id="notificationUnreadBadge" class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-red-500 px-1 text-xs font-bold text-white {{ $unreadNotificationCount > 0 ? '' : 'hidden' }}">
                            {{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}
                        </span>
                    </button>
                </div>
                <!-- account dropdown -->
                <div class="group relative">
                    <button type="button" aria-label="Open account menu for {{ auth()->user()->name }}" class="flex items-center rounded-full bg-green-500 px-3 py-1 text-white transition hover:bg-green-600 focus:outline-none" onmouseenter="positionDropdown(this, this.nextElementSibling, 'right')" onfocus="positionDropdown(this, this.nextElementSibling, 'right')" onclick="this.nextElementSibling.classList.toggle('hidden'); positionDropdown(this, this.nextElementSibling, 'right')">
                        <span class="mr-2">{{ Str::before(trim(auth()->user()->name), ' ') }}</span>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 26 26">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="fixed z-50 mt-1 hidden w-56 rounded-2xl border border-green-200 bg-white p-1 shadow-xl group-hover:block group-focus-within:block">
                        @if(auth()->user()->canAccessRoleFeature('teacher'))
                            <a href="{{ route('teacher.dashboard') }}" class="flex items-center rounded-lg px-2 py-2 text-sm transition hover:bg-green-50 hover:text-green-700">
                                <svg class="mr-2 h-4 w-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z"></path>
                                </svg>
                                Dashboard
                            </a>
                            <a href="{{ route('teacher.profile.detail') }}" class="mt-1 flex items-center rounded-lg px-2 py-2 text-sm transition hover:bg-green-50 hover:text-green-700">
                                <svg class="mr-2 h-4 w-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Profile
                            </a>
                            <a href="{{ route('teacher.training-fees.index') }}" class="mt-1 flex items-center rounded-lg px-2 py-2 text-sm transition hover:bg-green-50 hover:text-green-700">
                                Manage training fees
                            </a>
                        @elseif(auth()->user()->canAccessRoleFeature('parent'))
                            <a href="{{ route('parent.dashboard') }}" class="flex items-center rounded-lg px-2 py-2 text-sm transition hover:bg-green-50 hover:text-green-700">
                                <svg class="mr-2 h-4 w-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z"></path>
                                </svg>
                                Dashboard
                            </a>
                            <a href="{{ route('parent.profile.settings') }}" class="mt-1 flex items-center rounded-lg px-2 py-2 text-sm transition hover:bg-green-50 hover:text-green-700">
                                <svg class="mr-2 h-4 w-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Profile
                            </a>
                        @elseif(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center rounded-lg px-2 py-2 text-sm transition hover:bg-green-50 hover:text-green-700">
                                <svg class="mr-2 h-4 w-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z"></path>
                                </svg>
                                Dashboard
                            </a>
                            <a href="{{ route('account.profile.edit') }}" class="mt-1 flex items-center rounded-lg px-2 py-2 text-sm transition hover:bg-green-50 hover:text-green-700">
                                <svg class="mr-2 h-4 w-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Profile
                            </a>
                            <a href="{{ route('admin.users') }}" class="mt-1 flex items-center rounded-lg px-2 py-2 text-sm transition hover:bg-green-50 hover:text-green-700">
                                <svg class="mr-2 h-4 w-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                Manage Users
                            </a>
                            <a href="{{ route('admin.training-fees.index') }}" class="mt-1 flex items-center rounded-lg px-2 py-2 text-sm transition hover:bg-green-50 hover:text-green-700">
                                Training fee settings
                            </a>
                        @endif
                            <a href="{{ route('account.password.edit') }}" class="mt-1 flex items-center rounded-lg px-2 py-2 text-sm transition hover:bg-green-50 hover:text-green-700">
                                <svg class="mr-2 h-4 w-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317a1.724 1.724 0 013.35 0 1.724 1.724 0 002.573 1.006 1.724 1.724 0 012.37 2.37 1.724 1.724 0 001.006 2.573 1.724 1.724 0 010 3.35 1.724 1.724 0 00-1.006 2.573 1.724 1.724 0 01-2.37 2.37 1.724 1.724 0 00-2.573 1.006 1.724 1.724 0 01-3.35 0 1.724 1.724 0 00-2.573-1.006 1.724 1.724 0 01-2.37-2.37 1.724 1.724 0 00-1.006-2.573 1.724 1.724 0 010-3.35 1.724 1.724 0 001.006-2.573 1.724 1.724 0 012.37-2.37 1.724 1.724 0 002.573-1.006z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                Settings
                            </a>
                        <hr class="my-1 border-gray-200">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center rounded-lg px-2 py-2 text-left text-sm text-red-600 transition hover:bg-red-50">
                                <svg class="mr-2 h-4 w-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                </svg>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</nav>

@if (session('success') && auth()->check() && !request()->routeIs('parent.dashboard'))
    <div class="border-b border-green-200 bg-green-50 px-4 py-3 text-center text-sm font-medium text-green-800" role="status">
        {{ session('success') }}
    </div>
@endif

<script>
    function positionDropdown(button, dropdown, align = 'left') {
        const buttonRect = button.getBoundingClientRect();
        dropdown.style.top = (buttonRect.bottom + 8) + 'px';

        if (align === 'right') {
            dropdown.style.left = 'auto';
            dropdown.style.right = Math.max(window.innerWidth - buttonRect.right, 12) + 'px';
            return;
        }

        dropdown.style.right = 'auto';
        dropdown.style.left = buttonRect.left + 'px';
    }

    document.addEventListener('click', function(event) {
        const dropdowns = document.querySelectorAll('.group > div.fixed');
        dropdowns.forEach(dropdown => {
            const button = dropdown.previousElementSibling;
            if (!button.contains(event.target) && !dropdown.contains(event.target)) {
                dropdown.classList.add('hidden');
            }
        });
    });

    // Move modal to body immediately to avoid stacking context issues
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('notificationModal');
        if (modal) {
            document.body.appendChild(modal);
        }
    });

    function openNotificationModal() {
        const modal = document.getElementById('notificationModal');
        if (!modal) {
            return;
        }
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        refreshNotificationFeed();
    }

    async function refreshNotificationFeed() {
        const button = document.getElementById('notificationButton');
        if (!button) {
            return;
        }

        try {
            const response = await fetch(button.dataset.feedUrl, {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
            });
            if (!response.ok) {
                throw new Error(`Notification refresh failed with status ${response.status}.`);
            }

            const feed = await response.json();
            if (!Number.isInteger(feed.unreadCount) || typeof feed.html !== 'string') {
                throw new Error('The notification refresh returned an invalid response.');
            }

            const badge = document.getElementById('notificationUnreadBadge');
            const notificationItems = document.getElementById('notificationItems');
            button.setAttribute('aria-label', `Notifications, ${feed.unreadCount} unread`);
            badge.textContent = feed.unreadCount > 99 ? '99+' : String(feed.unreadCount);
            badge.classList.toggle('hidden', feed.unreadCount === 0);
            notificationItems.innerHTML = feed.html;
        } catch (error) {
            console.error('Unable to refresh notifications.', error);
        }
    }

    if (document.getElementById('notificationButton')) {
        window.setInterval(refreshNotificationFeed, 15000);
    }

    function closeNotificationModal() {
        const modal = document.getElementById('notificationModal');
        if (!modal) {
            return;
        }
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    }

    // Close modal with Escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeNotificationModal();
        }
    });
</script>

<!-- Notification Modal -->
@auth
<div id="notificationModal" class="hidden" style="position: fixed; inset: 0; z-index: 2147483647 !important;" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-black bg-opacity-50" onclick="closeNotificationModal()" style="z-index: 2147483646 !important;"></div>
    
    <!-- Modal Content -->
    <div class="fixed inset-0 flex items-center justify-center p-4 pointer-events-none" style="z-index: 2147483647 !important;">
        <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all w-full max-w-lg pointer-events-auto">
            <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xl font-semibold text-gray-900" id="modal-title">Notifications</h3>
                    <button type="button" onclick="closeNotificationModal()" class="rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div id="notificationItems" class="max-h-96 overflow-y-auto" aria-live="polite">
                    @include('partials.notification_items', ['notifications' => $recentNotifications])
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                <button type="button" onclick="closeNotificationModal()" class="inline-flex w-full justify-center rounded-lg bg-green-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-500 sm:ml-3 sm:w-auto">
                    Close
                </button>
                @if ($unreadNotificationCount > 0)
                    <form method="POST" action="{{ route('notifications.read-all') }}">
                        @csrf
                        <button type="submit" class="mt-3 inline-flex w-full justify-center rounded-lg bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">
                            Mark all as read
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endauth
