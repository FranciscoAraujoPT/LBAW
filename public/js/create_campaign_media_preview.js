document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('media-input');
    const preview = document.getElementById('media-preview');
    const csrf = document.querySelector('meta[name="csrf-token"]').content;

    // let filesArray = [];

    const MAX_SIZE_KB = 2048;
    const MAX_SIZE_BYTES = MAX_SIZE_KB * 1024; 

    // input.addEventListener('change', () => {
    //     for (let file of input.files) {
    //         if (file.size > MAX_SIZE_BYTES) {
    //             alert(`File "${file.name}" is too large! Maximum allowed size is ${MAX_SIZE_KB} KB.`);
    //             continue;
    //         }

    //         // filesArray.push(file);
    //     }

    //     preview.innerHTML = "";

    //     filesArray.forEach((file, index) => {
    //         const url = URL.createObjectURL(file);

    //         const wrapper = document.createElement('section');
    //         wrapper.classList.add('preview-item');

    //         const img = document.createElement('img');
    //         img.src = url;
    //         img.width = 100;
    //         img.height = 100;
    //         img.classList.add('preview-image');

    //         const removeBtn = document.createElement('button');
    //         removeBtn.classList.add('preview-remove-btn');
    //         removeBtn.textContent = "X";

    //         removeBtn.addEventListener('click', () => {
    //             filesArray.splice(index, 1);
    //             wrapper.remove();
    //         });

    //         wrapper.appendChild(img);
    //         wrapper.appendChild(removeBtn);
    //         preview.appendChild(wrapper);
    //     });

    //     input.value = "";
    // });

    // const form = document.getElementById('create-campaign-form');
    // form.addEventListener("submit", () => {
    //     const dt = new DataTransfer();
    //     filesArray.forEach(file => dt.items.add(file));
    //     input.files = dt.files;
    // });


    input.addEventListener('change', async () => {
        for (let file of input.files){

            if (file.size > MAX_SIZE_BYTES) {
                alert(`File "${file.name}" is too large! Maximum allowed size is ${MAX_SIZE_KB} KB.`);
                continue;
            }

            const formData = new FormData();
            formData.append('file', file);

            let response;
            try {
                response = await fetch('/media/temp-upload', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                    },
                    body: formData
                });
            } catch (e) {
                alert(`Failed to upload "${file.name}".`);
                continue;
            }

            if (!response.ok) {
                alert(`Failed to upload "${file.name}".`);
                continue;
            }

            const data = await response.json();

            const wrapper = document.createElement('section');
            wrapper.classList.add('preview-item');

            let mediaElement;
            if (file.type.startsWith('video/')) {
                mediaElement = document.createElement('video');
                mediaElement.width = 100;
                mediaElement.height = 100;
                mediaElement.controls = true;

                const source = document.createElement('source');
                source.src = URL.createObjectURL(file);
                source.type = file.type;
                mediaElement.appendChild(source);

            } else {
                mediaElement = document.createElement('img');
                mediaElement.src = URL.createObjectURL(file);
                mediaElement.width = 100;
                mediaElement.height = 100;
                mediaElement.classList.add('preview-image');
            }

            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'temp_media[]';
            hidden.value = data.id;

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.classList.add('preview-remove-btn');
            removeBtn.textContent = 'X';

            attachRemoveHandler(removeBtn, hidden, wrapper);

            wrapper.appendChild(mediaElement);
            wrapper.appendChild(removeBtn);
            preview.appendChild(wrapper);
        }

        input.value = '';
    });

    document.querySelectorAll('.preview-remove-btn').forEach(btn => attachRemoveHandler(btn));

    function attachRemoveHandler(button, hiddenInput = null, wrapper = null) {
        button.addEventListener('click', async () => {
            wrapper = wrapper || button.closest('.preview-item');
            hiddenInput = hiddenInput || wrapper.querySelector('input[type="hidden"]');

            const mediaId = hiddenInput?.value;

            if (mediaId) {
                try {
                    await fetch(`/media/temp-delete/${mediaId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrf,
                        },
                    });
                } catch (e) {
                    console.error(`Failed to delete temp media ${mediaId}`, e);
                }
            }

            wrapper.remove();

            if (hiddenInput) {
                hiddenInput.remove();
            }

        });
    }

});
