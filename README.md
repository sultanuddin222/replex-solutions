# Replex Solutions website

WordPress theme for [replexsolutions.com](https://replexsolutions.com). The theme is in `wp-content/themes/replex`.

## Deploying

A push to `main` that changes the theme uploads it over FTP (`.github/workflows/deploy.yml`). It uses the repository secrets `FTP_HOST`, `FTP_PORT`, `FTP_USERNAME` and `FTP_PASS`, and changes only the theme's own folder on the server. Edits made to that folder on the server are overwritten.

The connection is encrypted and the server's certificate is checked, so `FTP_HOST` must be a name the certificate covers. The WordPress folder is found automatically. If that fails, set the repository variable `WP_DIR` to its path.

After the first upload, activate **Replex** under Appearance > Themes. That creates the PDF Reader, About and Contact pages.

## Editing content

Appearance > Customize > Replex has the headline, intro, photos, screenshots, app icon, Google Play link and contact email. Text added to the PDF Reader, About or Contact page in the editor appears below the designed sections.

## Image and font credits

- Photos: Vitaly Gariev, Brooke Cagle and Seyi Ariyo on Unsplash (Unsplash License), loaded from Unsplash.
- App icon and screenshots: loaded from the app's Google Play listing.
- Illustrations: Fluent Emoji by Microsoft (MIT). The PDF page mascot is original to this theme.
- Fonts: Fredoka and Nunito (SIL Open Font License), bundled.
