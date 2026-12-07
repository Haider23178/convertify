
const fileInput = document.getElementById("fileInput");
const uploadBox = document.querySelector(".upload-box");
const uploadStatus = document.getElementById("uploadStatus");

// Allowed file types
const allowedTypes = [
    "application/pdf",
    "application/msword",
    "application/vnd.openxmlformats-officedocument.wordprocessingml.document",
    "application/vnd.ms-excel",
    "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
    "image/jpeg",
    "image/png"
];

// Maximum file size: 10 MB
const maxFileSize = 10 * 1024 * 1024;


// Display upload messages
function showStatus(message, type) {
    uploadStatus.textContent = message;
    uploadStatus.className = "upload-status " + type;
}


// Select files
fileInput.addEventListener("change", function () {
    handleFiles(this.files);
});


// Drag over
uploadBox.addEventListener("dragover", function (e) {
    e.preventDefault();
    uploadBox.classList.add("drag-active");
});


// Drag leave
uploadBox.addEventListener("dragleave", function () {
    uploadBox.classList.remove("drag-active");
});


// Drop files
uploadBox.addEventListener("drop", function (e) {
    e.preventDefault();

    uploadBox.classList.remove("drag-active");

    handleFiles(e.dataTransfer.files);
});


// Handle and upload files
async function handleFiles(files) {

    if (files.length === 0) return;

    for (let file of files) {

        // Validate file type
        if (!allowedTypes.includes(file.type)) {
            showStatus("Invalid file type: " + file.name, "error");
            continue;
        }

        // Validate file size
        if (file.size > maxFileSize) {
            showStatus("File exceeds the 10 MB limit: " + file.name, "error");
            continue;
        }

        const fileSize = (file.size / 1024 / 1024).toFixed(2);

        const formData = new FormData();
        formData.append("file", file);

        try {

            showStatus(
                "Uploading " + file.name + "...",
                "loading"
            );

            const response = await fetch("includes/upload.php", {
                method: "POST",
                body: formData
            });

            const result = await response.json();

            if (response.ok && result.success) {

                showStatus(
                    "✓ Upload Successful!\n" +
                    "File: " + file.name + "\n" +
                    "Size: " + fileSize + " MB",
                    "success"
                );

            } else {

                showStatus(
                    "Upload Error: " + result.message,
                    "error"
                );

            }

        } catch (error) {

            console.error("Upload Error:", error);

            showStatus(
                "Something went wrong while uploading.",
                "error"
            );

        }
    }

    // Allow selecting the same file again
    fileInput.value = "";
}
