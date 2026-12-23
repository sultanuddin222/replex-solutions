# Replex Solutions website

WordPress theme for [replexsolutions.com](https://replexsolutions.com). The theme is in `wp-content/themes/replex`.

## Deploying

A push to `main` that changes the theme uploads it over FTP (`.github/workflows/deploy.yml`). It uses the repository secrets `FTP_HOST`, `FTP_PORT`, `FTP_USERNAME` and `FTP_PASS`, and changes only the theme's own folder on the server. Edits made to that folder on the server are overwritten.

The connection is encrypted and the server's certificate is checked, so `FTP_HOST` must be a name the certificate covers. The WordPress folder is found automatically. If that fails, set the repository variable `WP_DIR` to its path.

After the first upload, activate **Replex** under Appearance > Themes. That creates the Home, Blogs, PDF Reader, About, Contact and Privacy Policy pages. The policy is at `/pdf-reader/privacy-policy/`, and its text is edited in WordPress.

## Editing content

Appearance > Customize > Replex has the headline, intro, photos, screenshots, app icon, Google Play link and contact email. Text added to the PDF Reader, About or Contact page in the editor appears below the designed sections.

## Blog

Posts written under Posts > Add New appear at `/blogs/`, newest first. Set a featured image to give a post its own picture. Posts without one get an illustration. Comments follow Settings > Discussion.

## SEO

`inc/seo.php` holds a title and description for each page. With Yoast SEO active they are copied once into Yoast's fields, only where a field is empty, and are edited there afterwards. Blog posts without a Yoast description get one from their excerpt or opening text.

## Contact form

Messages go to the email set under Appearance > Customize > Replex (info@replexsolutions.com by default). The captcha is drawn by the theme itself, so it needs no account or keys.

## app-ads.txt

The theme serves its `app-ads.txt` at `https://replexsolutions.com/app-ads.txt` for AdMob. Change the file in the theme folder to update it.

## Image and font credits

- Photos: Vitaly Gariev, Brooke Cagle and Seyi Ariyo on Unsplash (Unsplash License), loaded from Unsplash.
- App icon, screenshots and share image: Replex Solutions store assets.
- Illustrations: Fluent Emoji by Microsoft (MIT). The PDF page mascot is original to this theme.
- Fonts: Fredoka and Nunito (SIL Open Font License), bundled.
