
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Convertify - Online File Converter</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <!-- Navigation Bar -->
    <header class="navbar">

        <div class="logo">
            <span>✦</span> Convertify
        </div>

        <nav>
            <a href="index.php">Home</a>
            <a href="#tools">All Tools</a>
            <a href="#about">About</a>
            <a href="#contact">Contact</a>
        </nav>

        <button class="nav-btn">Get Started</button>

    </header>


    <!-- Hero Section -->
    <section class="hero">

        <p class="tagline">YOUR ALL-IN-ONE FILE CONVERTER</p>

        <h1>
            Convert Your Files <br>
            <span>Quickly & Easily.</span>
        </h1>

        <p class="hero-description">
            Convert, compress, merge and manage your files
            with our simple and powerful online tools.
        </p>

        <!-- Upload Area -->
        <div class="upload-box">

            <div class="upload-icon">☁</div>

            <h2>Drop your files here</h2>

            <p>or select files from your computer</p>

            <input type="file" id="fileInput" hidden>

            <button class="upload-btn"
                onclick="document.getElementById('fileInput').click()">
                Select Files
            </button>

            <small>Supports PDF, DOCX, XLSX, JPG and PNG</small>

            <!-- Upload Status Area -->
            <div id="uploadStatus" class="upload-status"
                aria-live="polite"></div>

        </div>

    </section>


    <!-- Tools Section -->
    <section class="tools-section" id="tools">

        <h2>Explore Our Tools</h2>

        <p>Everything you need to manage your documents.</p>

        <div class="tools-grid">

            <div class="tool-card">
                <div class="tool-icon">📄</div>
                <h3>PDF to Word</h3>
                <p>Convert PDF documents into editable Word files.</p>
                <a href="tools/pdf-to-word.php">Convert Now →</a>
            </div>

            <div class="tool-card">
                <div class="tool-icon">📝</div>
                <h3>Word to PDF</h3>
                <p>Convert Word documents into PDF format.</p>
                <a href="tools/word-to-pdf.php">Convert Now →</a>
            </div>

            <div class="tool-card">
                <div class="tool-icon">📚</div>
                <h3>Merge PDF</h3>
                <p>Combine multiple PDF files into one document.</p>
                <a href="tools/merge-pdf.php">Merge Now →</a>
            </div>

            <div class="tool-card">
                <div class="tool-icon">🗜️</div>
                <h3>Compress PDF</h3>
                <p>Reduce the size of your PDF documents.</p>
                <a href="tools/compress-pdf.php">Compress Now →</a>
            </div>

            <div class="tool-card">
                <div class="tool-icon">🖼️</div>
                <h3>JPG to PDF</h3>
                <p>Convert your images into PDF documents.</p>
                <a href="tools/jpg-to-pdf.php">Convert Now →</a>
            </div>

            <div class="tool-card">
                <div class="tool-icon">📊</div>
                <h3>PDF to Excel</h3>
                <p>Extract tabular data from PDF documents.</p>
                <a href="tools/pdf-to-excel.php">Convert Now →</a>
            </div>

        </div>

    </section>


    <!-- About Section -->
    <section class="about-section" id="about">

        <h2>Why Choose Convertify?</h2>

        <p>
            A simple and convenient platform to convert
            and manage your documents.
        </p>

    </section>


    <!-- Footer -->
    <footer id="contact">

        <h3>✦ Convertify</h3>

        <p>Your files, converted with ease.</p>

        <p>© 2026 Convertify. All rights reserved.</p>

    </footer>


    <script src="assets/js/script.js"></script>

</body>
</html>
