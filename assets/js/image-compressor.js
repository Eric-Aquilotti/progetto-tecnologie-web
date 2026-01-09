document.addEventListener('DOMContentLoaded', function () {
    const fileInputs = document.querySelectorAll('input[type="file"][accept*="image"]');

    fileInputs.forEach(input => {
        input.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (!file) return;

            // Only compress images
            if (!file.type.match(/image.*/)) return;

            const reader = new FileReader();
            reader.readAsDataURL(file);

            reader.onload = function (event) {
                const img = new Image();
                img.src = event.target.result;

                img.onload = function () {
                    const canvas = document.createElement('canvas');
                    let width = img.width;
                    let height = img.height;
                    const MAX_WIDTH = 1600;
                    const MAX_HEIGHT = 1600;

                    if (width > height) {
                        if (width > MAX_WIDTH) {
                            height *= MAX_WIDTH / width;
                            width = MAX_WIDTH;
                        }
                    } else {
                        if (height > MAX_HEIGHT) {
                            width *= MAX_HEIGHT / height;
                            height = MAX_HEIGHT;
                        }
                    }

                    canvas.width = width;
                    canvas.height = height;

                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(img, 0, 0, width, height);

                    // Compress to JPEG with 0.7 quality
                    canvas.toBlob(function (blob) {
                        // Create a new file from the blob
                        const compressedFile = new File([blob], file.name, {
                            type: 'image/jpeg',
                            lastModified: Date.now()
                        });

                        // Replace the file in the input
                        const dataTransfer = new DataTransfer();
                        dataTransfer.items.add(compressedFile);
                        input.files = dataTransfer.files;

                        // Visual feedback
                        const helpText = input.nextElementSibling;
                        if (helpText && helpText.classList.contains('form-text')) {
                            const originalText = helpText.getAttribute('data-original-text') || helpText.textContent;
                            if (!helpText.getAttribute('data-original-text')) {
                                helpText.setAttribute('data-original-text', originalText);
                            }
                            helpText.textContent = `${originalText} (Compresso: ${(compressedFile.size / 1024).toFixed(0)}KB)`;
                            helpText.classList.add('text-success');
                        }

                    }, 'image/jpeg', 0.7);
                };
            };
        });
    });
});
