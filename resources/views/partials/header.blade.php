<header>
    <nav>
        <a href="{{ route('campaigns.index') }}"> <img id="logo" src="{{ asset('images/TogetherWeCan_Logo.svg') }}"
                alt="TogetherWeCan Logo"></a>
        @auth
            <ul class="nav-links">
                <li><a href="{{ route('chats.index') }}"><img id="message_icon" src="{{ asset('icons/message.png') }}" alt="Message Icon"></a></li>
                @if(!Auth::user()->admin()->exists())
                    <li>
                        <button id="notificationBtn"> 
                            @if($notifications->isNotEmpty())
                                <img class="sino" src="{{ asset('images/sino_active.webp') }}" alt="Notification Logo">
                            @else 
                                <img class="sino" src="{{ asset('images/sino_outline.webp') }}" alt="No Notification Logo"> 
                            @endif
                        </button>
                    </li>
                        <li>
                        <div id="notificationMode" style="display: none;">
                            <div class="notification-header">
                                <h2>Notifications:</h2>
                            </div>
                            <div class="notification-body">
                                @forelse($notifications as $notification)
                                    <div class="notification-item">
                                        <span class="notification-type">
                                            {{ $notification['type'] }}
                                        </span>
        
                                        <a class="notification-message"
                                            href="{{ route('campaigns.show', $notification['campaign_id']) }}">
                                            {{ $notification['message'] }}
                                        </a>
        
                                        <span class="notification-date">
                                            {{ \Carbon\Carbon::parse($notification['date'])->diffForHumans() }}
                                        </span>
                                        @if ($notification['type'] == 'comment')
                                            <form method="POST" action = "{{ route('notification-comment-read', $notification['id']) }}" >
                                                @csrf
                                                <button type="submit" class="button-notification">
                                                    Mark as Read
                                                </button>
                                            </form>
                                        @elseif ($notification['type'] == 'donation')
                                            <form method="POST" action="{{ route('notification-donation-read', $notification['id']) }}" >
                                                @csrf
                                                <button type="submit" class="button-notification">
                                                    Mark as Read
                                                </button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('notification-update-read', $notification['id']) }}" >
                                                @csrf
                                                <button type="submit" class="button-notification">
                                                    Mark as Read
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @empty
                                    <p class="notification-empty">No notifications</p>
                                @endforelse
                            </div>                      
                        </div>
                        </li>
                        <li>
                            <a href="{{ route('users.show', Auth::user()) }}">Profile</a></li>
                        </li>
                    @endif
                @if(Auth::user()->admin()->exists())
                    <li><a href="{{ route('admin.index') }}">Admin Panel</a></li>
                @endif
                <li><a class="button" href="{{ url('/logout') }}">Logout</a></li>
            </ul>
        @endauth
        @guest
            <ul class="visitor-nav-links">
                <li><a href="{{ route('login') }}">Log In</a></li>
                <li><a class="button" href="{{ url('/register') }}">Register</a></li>
            </ul>
        @endguest
    </nav>
</header>