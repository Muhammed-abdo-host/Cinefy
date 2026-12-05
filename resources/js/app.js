//
import Cropper from 'cropperjs';
import 'cropperjs/dist/cropper.css';

const fileInput = document.querySelector('#profile-image-input');
const form = document.querySelector('#profile-form');
const cropperWrap = document.querySelector('#cropper-wrap');
const image = document.querySelector('#cropper-image');

if (fileInput && form && cropperWrap && image) {
    let cropper = null;
    let imageUrl = null;
    let cropCompleted = false;

    fileInput.addEventListener('change', () => {
        const file = fileInput.files?.[0];

        if (!file) return;

        if (cropper) cropper.destroy();
        if (imageUrl) URL.revokeObjectURL(imageUrl);

        imageUrl = URL.createObjectURL(file);
        cropperWrap.hidden = false;

        image.onload = () => {
            cropper = new Cropper(image, {
                aspectRatio: 1,
                viewMode: 1,
                dragMode: 'move',
                autoCropArea: 0.8,
                background: false,
            });
        };

        image.src = imageUrl;
    });

    form.addEventListener('submit', (event) => {
        if (!cropper || cropCompleted) return;

        event.preventDefault();

        cropper.getCroppedCanvas({
            width: 512,
            height: 512,
            imageSmoothingQuality: 'high',
        }).toBlob((blob) => {
            if (!blob) {
                alert('Could not crop the image. Please try again.');
                return;
            }

            const croppedFile = new File([blob], 'profile-image.jpg', {
                type: 'image/jpeg',
            });

            const transfer = new DataTransfer();
            transfer.items.add(croppedFile);
            fileInput.files = transfer.files;

            cropCompleted = true;
            form.requestSubmit();
        }, 'image/jpeg', 0.9);
    });
}
