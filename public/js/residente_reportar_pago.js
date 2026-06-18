document.addEventListener("DOMContentLoaded", function () {
    const dropzone = document.getElementById("dropzoneContainer");
    const fileInput = document.getElementById("fileComprobante");
    const dropzoneText = document.getElementById("dropzoneText");

    if (dropzone && fileInput) {
        dropzone.addEventListener("click", () => fileInput.click());

        fileInput.addEventListener("change", function () {
            if (this.files.length > 0) {
                const nombreArchivo = this.files[0].name;
                dropzoneText.innerHTML = `<i class="bi bi-file-earmark-check-fill text-success me-1"></i> Archivo listo: <strong>${nombreArchivo}</strong>`;
                dropzone.style.borderColor = "#46CC71"; 
            }
        });
    }
});