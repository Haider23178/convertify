# Convertify

Convertify converts documents locally with LibreOffice and offers optional AI-assisted PDF/Word-to-PowerPoint creation using a hosted, OpenAI-compatible API.

## Manual: run locally with XAMPP

1. Install PHP 8.2+, LibreOffice, and XAMPP.
2. Ensure PHP has `proc_open` and `curl` enabled. In `php.ini`, set `upload_max_filesize` and `post_max_size` to at least `26M`, then restart Apache.
3. Put the project folder under `C:\xampp\htdocs\convertify`.
4. Open `http://localhost/convertify/` in a browser.
5. Choose a tool, select a matching file, and click **Convert & download**. The original upload is not overwritten.

LibreOffice is detected in its standard Windows installation folders. For a custom installation path, set `CONVERTIFY_SOFFICE_PATH` to `soffice.com` or `soffice.exe`.

## Manual: AI PowerPoint creation

AI PDF-to-PowerPoint and Word-to-PowerPoint need a hosted API key configured on the PHP server. In XAMPP, add these lines to Apache's `httpd.conf`, replace the key locally, and restart Apache:

```apache
SetEnv CONVERTIFY_AI_API_KEY "your-server-side-api-key"
SetEnv CONVERTIFY_AI_BASE_URL "https://api.openai.com/v1"
SetEnv CONVERTIFY_AI_MODEL "gpt-4o-mini"
```

`CONVERTIFY_AI_BASE_URL` and `CONVERTIFY_AI_MODEL` are optional for the defaults shown. The provider must support the OpenAI-compatible `/chat/completions` endpoint. Keep the key out of JavaScript, Git, and this README.

Then:

1. Select **Create AI PowerPoint from PDF** or **Create AI PowerPoint from Word**.
2. Upload a PDF or DOCX file (maximum 25 MB).
3. Review the notice: extracted text and table values are sent to the configured AI provider. Source images are kept in the browser.
4. Click **Convert & download**, then review the editable slides and source-image slides before using them.

Word paragraphs and tables are extracted in the browser. Scanned PDFs use English OCR; OCR can misread characters, equations, and table values, so verify them. The generated deck uses editable PowerPoint text and table objects and includes original images for reference. Exact original layout is not guaranteed.

## Other tools and limits

- DOCX, XLSX, XLS, CSV, and PPTX to PDF use LibreOffice on the server. Temporary conversion files are removed after each request.
- PDF to Word keeps each page as an image and adds an editable text transcript on following pages.
- PDF to PowerPoint keeps each page as an image and adds editable transcript slides.
- PDF to Excel is intentionally unavailable because automatic table reconstruction can silently change values.
- JPG to PNG is lossless. PNG to JPG is lossy and fills transparent areas with white.
- Image conversion and PDF text annotation run in the browser.

## Hosting note

The app's backend requires PHP and LibreOffice. Standard Netlify hosting does not run PHP or LibreOffice, so deploying this repository directly to Netlify will not enable its conversion endpoints. Use a PHP-capable host for the full app, or provide a separately hosted PHP/LibreOffice backend before deploying a Netlify frontend.
