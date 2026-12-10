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

## Current free demo: Netlify + XAMPP tunnel

The public demo is available at [Convertify on Netlify](https://convertify-haidernaeem10-demo-2026121.netlify.app). Netlify hosts the frontend; PHP and LibreOffice run on the Windows PC through a Cloudflare Quick Tunnel.

This is a temporary demo setup, not production hosting. The PC, PHP server, and tunnel must remain running. Quick Tunnel URLs are temporary and have no uptime guarantee. The API is public and has no authentication or rate limiting; CORS only controls browser origins and is not access control. Do not use this setup for sensitive documents or expose the project directory, uploads, or phpMyAdmin.

### Start or restart the demo backend

Requirements: XAMPP PHP 8.2+, LibreOffice, and `cloudflared`. Ensure PHP has `proc_open` and `curl` enabled. Open PowerShell and copy only the API files into a separate document root so the rest of the project is not exposed:

```powershell
$projectRoot = 'C:\xampp\htdocs\convertify'
$apiRoot = Join-Path $env:TEMP 'convertify-api-netlify-demo'
New-Item -ItemType Directory -Force -Path (Join-Path $apiRoot 'includes') | Out-Null
Copy-Item (Join-Path $projectRoot 'includes\cors.php') (Join-Path $apiRoot 'includes\cors.php') -Force
Copy-Item (Join-Path $projectRoot 'includes\convert.php') (Join-Path $apiRoot 'includes\convert.php') -Force
Copy-Item (Join-Path $projectRoot 'includes\ai-presentation.php') (Join-Path $apiRoot 'includes\ai-presentation.php') -Force
$env:CONVERTIFY_ALLOWED_ORIGIN = 'https://convertify-haidernaeem10-demo-2026121.netlify.app'
$env:CONVERTIFY_SOFFICE_PATH = 'C:\Program Files\LibreOffice\program\soffice.com'
# Optional: set this locally before starting PHP; never commit the real key.
# $env:CONVERTIFY_AI_API_KEY = 'your-server-side-api-key'
& 'C:\xampp\php\php.exe' -S 127.0.0.1:8766 -t $apiRoot
```

Leave that PowerShell window open. In a second PowerShell window, start the tunnel:

```powershell
cloudflared tunnel --url http://127.0.0.1:8766
```

Copy the `https://...trycloudflare.com` origin printed by `cloudflared`. In the Netlify site settings, set `CONVERTIFY_API_BASE_URL` to that origin only (no path or trailing slash), then trigger a new deploy. The variable is a public API address, not a secret. The Netlify build injects it into the frontend. The backend's `CONVERTIFY_ALLOWED_ORIGIN` must remain set to the exact Netlify site origin above.

When the PC or tunnel restarts, repeat these steps; Quick Tunnels usually receive a new URL. Update `CONVERTIFY_API_BASE_URL` and redeploy Netlify each time it changes. Press **Ctrl+C** in both PowerShell windows to stop the local server and tunnel.

For AI PowerPoint on this setup, configure `CONVERTIFY_AI_API_KEY` in the same PowerShell window before starting PHP. The AI key must stay server-side; never put it in Netlify frontend variables, JavaScript, or Git. See the AI section above for provider settings.

## Stable deployment: PHP backend container + Netlify frontend

Netlify serves the static frontend; a separate container runs PHP and LibreOffice for Office-to-PDF conversions and the optional AI proxy. The Netlify build creates `dist/index.html` from the shared page template and configures the browser to call the backend directly. Do not deploy the PHP endpoints as static files.

### Deploy the backend

1. Connect the pushed GitHub repository to Render and create a Blueprint from `render.yaml`.
2. Select a compute plan that can handle LibreOffice conversions; the service listens on port `10000`.
3. Configure `CONVERTIFY_ALLOWED_ORIGIN` in the Render dashboard to the exact HTTPS origin of the Netlify site (for example, `https://convertify.netlify.app`). Do not use `*`.
4. Configure `CONVERTIFY_AI_API_KEY` on Render if AI PowerPoint tools are needed. `CONVERTIFY_AI_BASE_URL` and `CONVERTIFY_AI_MODEL` are optional; their defaults are documented above. Never put the AI key in Netlify or browser code.
5. Confirm the backend's public origin uses HTTPS and reaches the container. Keep the backend origin handy for the Netlify setting below.

The image includes PHP 8.2, cURL, LibreOffice Writer/Calc/Impress, and upload/execution limits for 25 MB files. LibreOffice conversion files are created in a private temporary directory and removed after each request. You can also build locally with `docker build -t convertify-backend .` and run it with `docker run --rm -p 8080:10000 convertify-backend`.

### Deploy the frontend

1. Connect the GitHub repository to Netlify after the latest commit has been pushed.
2. In Netlify environment variables, set `CONVERTIFY_API_BASE_URL` to the backend origin only, for example `https://convertify-api.example.com` (no path or trailing slash).
3. Deploy. `netlify.toml` runs the static build and publishes `dist/`; it writes the backend origin into the frontend configuration.

The Netlify build intentionally fails if `CONVERTIFY_API_BASE_URL` is missing or is not an HTTPS origin, so the published frontend cannot silently point to broken local PHP routes. Rebuild after changing that URL. The backend must allow the Netlify origin through `CONVERTIFY_ALLOWED_ORIGIN`.


Deployed on netlify
`https://convertify-haidernaeem10-demo-2026121.netlify.app/`