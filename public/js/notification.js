document.addEventListener('DOMContentLoaded', function () {
    const notificationBtn = document.getElementById('notificationBtn');

    const notificationMode = document.getElementById('notificationMode');

    notificationBtn.addEventListener('click', function (event) {

        event.stopPropagation();

        if(notificationMode.style.display == 'block'){
            notificationMode.style.display = 'none';
        }
        else{
            notificationMode.style.display = 'block';
        }
    });

    notificationMode.addEventListener('click', function (event) {
        event.stopPropagation();
    });

    document.addEventListener('click', function () {
        notificationMode.style.display = 'none';
    });
    

});