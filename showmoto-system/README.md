# ShowMoTo (PHP + MySQL)

## Installation with XAMPP
1. Extract this folder to `C:\xampp\htdocs\showmoto-system`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/showmoto-system/`.
4. The app creates `showmoto_db` and its tables automatically on the first PHP request.
5. Default administrator login: `admin` / `ChangeMe123!`. Change this password after first login.

## Database
- Database: `showmoto_db`
- Default XAMPP connection: host `127.0.0.1`, user `root`, blank password.
- Edit `config/database.php` if your local MySQL username, password, or host differs.
- Existing databases are preserved. The app applies additive schema updates for production run dates and promo titles.

## Poster and payment image uploads
- Poster image files are stored in `uploads/posters/`; their relative paths are saved in `productions.poster_path`.
- Payment proof images are stored in `uploads/payment-proofs/`; their relative paths are saved in `payments.proof_path`.
- This file-plus-path approach is intentional: MySQL stores the reference while Apache serves the image file.
- Posters accept JPG/PNG up to 2 MB. Payment proofs accept JPG/PNG/WEBP up to 5 MB.
- Ensure the `uploads` folders are writable by Apache/PHP. On a standard local XAMPP Windows installation, they normally are.

## Notes
- All original CSS and JavaScript asset files are retained.
- If an upload is rejected due to PHP limits, check `upload_max_filesize` and `post_max_size` in the active `php.ini`, then restart Apache.
- This package has been syntax-checked, but a live end-to-end test requires your local XAMPP/MySQL environment.
