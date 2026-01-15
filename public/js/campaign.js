document.addEventListener("DOMContentLoaded", function () {
    const aboutText = document.getElementById("about-text");
    const readMoreBtn = document.getElementById("read-more-btn");


    // Check if text overflows collapsed box
    if (aboutText && aboutText.scrollHeight > aboutText.clientHeight) {
        readMoreBtn.style.display = "block";
    }

    if (readMoreBtn) {
        // Toggle expand/collapse
        readMoreBtn.addEventListener("click", () => {
            aboutText.classList.toggle("expanded");

            if (aboutText.classList.contains("expanded")) {
                readMoreBtn.textContent = "Read less";
            } else {
                readMoreBtn.textContent = "Read more";
            }
        });
    }

    const editBtn = document.getElementById('edit-btn');
    const cancelBtn = document.getElementById('cancel-btn');
    const saveBtn = document.getElementById('save-btn');

    const titleDisplay = document.getElementById('title-display');
    const titleInput = document.getElementById('title-input');

    const longDescDisplay = document.getElementById('long-desc-display');
    const longDescInput = document.getElementById('long-desc-input');

    const smallDescContainer = document.getElementById('small-desc-container');
    const smallDescInput = document.getElementById('small-desc-input')

    const expiryInput = document.getElementById('expiry-input');
    const goalDisplay = document.getElementById('goal-display');
    const goalInput = document.getElementById('goal-input');

    const original = {
        title: titleInput.value,
        long: longDescInput.value,
        small: smallDescInput.value,
        expiry: expiryInput.value,
        goal: goalInput.value
    };

    const canEditGoal = document.getElementById('can-edit-goal')?.checked;

    if (editBtn) {
        editBtn.addEventListener('click', function () {
            titleDisplay.classList.add('d-none');
            titleInput.classList.remove('d-none');

            longDescDisplay.classList.add('d-none');
            longDescInput.classList.remove('d-none');

            smallDescContainer.classList.remove('d-none');

            if(canEditGoal){
                expiryInput.classList.remove('d-none');
                goalInput.classList.remove('d-none');
                goalDisplay.classList.add('d-none');
            }

            saveBtn.classList.remove('d-none');
            cancelBtn.classList.remove('d-none');
            editBtn.classList.add('d-none');
        });
    }
    if (cancelBtn) {
        cancelBtn.addEventListener('click', function () {
            titleInput.classList.add('d-none');
            titleDisplay.classList.remove('d-none');

            longDescInput.classList.add('d-none');
            longDescDisplay.classList.remove('d-none');

            smallDescContainer.classList.add('d-none');

            titleInput.value = original.title;
            longDescInput.value = original.long;
            smallDescInput.value = original.small;

            if (canEditGoal) {
                expiryInput.classList.add('d-none');
                goalInput.classList.add('d-none');
                goalDisplay.classList.remove('d-none');

                expiryInput.value = original.expiry;
                goalInput.value = original.goal;
            }

            saveBtn.classList.add('d-none');
            cancelBtn.classList.add('d-none');
            editBtn.classList.remove('d-none');
        });

    }


    // saveBtn.addEventListener('click', function () {
    //     editBtn.click();
    // });

    // document.getElementById("save-btn").addEventListener("click", function () {
    //     document.getElementById("form-title").value = document.getElementById("title-input").value;

    //     document.getElementById("form-small-desc").value = document.getElementById("small-desc-input").value;

    //     document.getElementById("form-long-desc").value = document.getElementById("long-desc-input").value;

    //     document.getElementById("form-goal").value = document.getElementById("goal-input").value;

    //     document.getElementById("form-expiry").value = document.getElementById("expiry-input").value;

    //     document.getElementById("update-campaign-form").submit();
    // });
    if (saveBtn) {
        saveBtn.addEventListener("click", function () {
            const campaignId = document.getElementById("campaign-data").dataset.id;
            const csrf = document.querySelector('meta[name="csrf-token"]').content;

            const data = {
                title: titleInput.value,
                small_description: smallDescInput.value,
                long_description: longDescInput.value,
                goal: goalInput.value,
                expiry_date: expiryInput.value,
            };

            fetch(`/campaigns/${campaignId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(data)
            }).then(async (res) => {
                    if (!res.ok) {
                        const err = await res.json();
                        throw err.error;
                    }
                    return res.json();
                }).then(response => {

                    document.title = data.title;

                    titleDisplay.textContent = data.title;
                    titleInput.value = data.title;

                    longDescDisplay.textContent = data.long_description;
                    longDescInput.value = data.long_description;

                    goalDisplay.textContent = "GOAL: €" + Number(data.goal).toLocaleString();
                    goalInput.value = data.goal;

                    const now = new Date();
                    const expiry_date = new Date(data.expiry_date);
                    let diff = Math.ceil((expiry_date - now) / (1000 * 60 * 60 * 24));

                    if (diff < 0){
                        diff = 0;
                    }
                    
                    document.getElementById("expiry-display").textContent = diff + " days left";
                    expiryInput.value = data.expiry_date;

                    smallDescInput.value = data.small_description;

                    original.title = data.title;
                    original.long = data.long_description;
                    original.small = data.small_description;
                    original.expiry = data.expiry_date;
                    original.goal = data.goal;

                    titleInput.classList.add('d-none');
                    titleDisplay.classList.remove('d-none');
                    longDescInput.classList.add('d-none');
                    longDescDisplay.classList.remove('d-none');
                    expiryInput.classList.add('d-none');
                    goalInput.classList.add('d-none');
                    goalDisplay.classList.remove('d-none');
                    smallDescContainer.classList.add('d-none');

                    saveBtn.classList.add('d-none');
                    cancelBtn.classList.add('d-none');
                    editBtn.classList.remove('d-none');

                }).catch(async err => {
                    if (err.errors) {
                        let msg = Object.values(err.errors).flat().join("\n");
                        alert("Validation failed:\n" + msg);
                    } else {
                        alert("Could not update: " + err);
                    }
                });


        });
    }

    const followBtn = document.getElementById("follow-btn")

    if (followBtn) {
        followBtn.addEventListener("click", async function () {
            const btn = this;
            const campaignId = btn.dataset.id;
            const isFollowing = btn.dataset.following === '1';

            const url = isFollowing
                ? `/campaigns/${campaignId}/unfollow`
                : `/campaigns/${campaignId}/follow`;

            btn.disabled = true;


            const csrf = document.querySelector('meta[name="csrf-token"]').content;

            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();

            btn.dataset.following = data.following ? '1' : '0';
            btn.textContent = data.following ? 'Unfollow' : 'Follow';

            const countEl = document.getElementById(`followers-count`);
            if (countEl) {
                countEl.textContent = `${data.followers_count} Followers`;
            }

            btn.disabled = false;

        });
    }

});