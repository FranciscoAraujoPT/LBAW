@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/chat.css') }}">
@endpush


@section('content')
<div class="container mt-4">
    <div class="chat-wrapper">
        <aside class="chat-sidebar">
            <div class="sidebar-header">
                <h5 class="mb-0">Chat</h5>
            </div>
            <div class="chat-list" id="chat-list">
            </div>
        </aside>

        <main class="chat-main">
            <div id="chat-welcome-screen" class="welcome-screen">
                <div class="welcome-content">
                    <img src="{{ asset('images/TogetherWeCan_Logo3.svg') }}" alt="TogetherWeCan Logo">
                    <h1>Together We Can</h1>
                    <p>Connect with your causes and friends. Select a chat to start messaging.</p>
                </div>
            </div>
            <div id="active-chat-container" class="active-chat-hidden">
                <div class="chat-header" id="chat-header-info"></div>
                <div class="messages-container" id="messages-container"></div>
                <div class="chat-footer">
                    <div class="input-group">
                        <input type="hidden" id="current-chat-id" value="">
                        <input type="text" id="msg-input" placeholder="Type your message...">
                        <button class="btn-send-inner" type="button" onclick="sendMessage()">Send</button>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection


@push('scripts')
<script>
    // Apenas passamos os dados do servidor para o cliente
    window.currentUserId = {{ Auth::id() }};
</script>
@endpush