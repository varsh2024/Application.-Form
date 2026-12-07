BRIGHTPATH ONLINE APPLICATION / REGISTRATION WEBSITE

PROJECT FILES
1. index.php   - Registration form (HTML + PHP page)
2. submit.php  - Validates submitted data and displays a formatted success page
3. style.css   - Colourful responsive design
4. script.js   - JavaScript + jQuery client-side validation

REQUIREMENTS
- PHP 8 or later
- A local PHP server such as XAMPP, WAMP or Laragon
- Internet connection for Google Fonts and the jQuery CDN

RUN USING XAMPP
1. Install and open XAMPP.
2. Start Apache.
3. Copy the complete Colorful_Online_Registration folder into:
   C:\xampp\htdocs\
4. Open your browser and visit:
   http://localhost/Colorful_Online_Registration/
5. Fill the form and click "Submit application".
6. The PHP page validates the data and displays the formatted application details.

IMPORTANT
- This is a mini-project demonstration. It displays submitted details but does not save them to a database or send email.
- For a real public registration system, use HTTPS, database storage, CSRF protection, privacy notices and server-side validation.

HOST ON A CLOUD PLATFORM (RENDER)
Render's free web services may not provide persistent storage and PHP deployment setup can change. A beginner-friendly PHP hosting option is InfinityFree or a paid PHP host with cPanel:
1. Create an account with a PHP hosting provider.
2. Open File Manager.
3. Upload the files inside this project folder to the website's public_html folder.
4. Make sure index.php is directly inside public_html.
5. Open your domain and test a sample submission.
6. Keep PHP enabled and use HTTPS.

You can also deploy on Render using a Docker-based PHP service, but that requires a Dockerfile and deployment configuration not included in this beginner project.
