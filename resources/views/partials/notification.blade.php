<script>
    window.user_id = {{ auth()->user()->id }};
</script>

<section id="notification" class="notification">
    <div class="notification-header">
        <h4 id="notificationTitle">Notification</h4>
        <button id="closeButton" class="close-button">&times;</button>
    </div>
    <p id="notificationText"></p>
</section>
