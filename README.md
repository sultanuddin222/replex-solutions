# Replex Solutions website

WordPress theme for [replexsolutions.com](https://replexsolutions.com). There are two looks, and you switch between them under Appearance > Themes:

- **Replex** (`wp-content/themes/replex`): the playful one.
- **Replex Cyber** (`wp-content/themes/replex-cyber`): a sleek red and blue cyberpunk one. It is a child theme, so Replex must stay installed. Pages, contact form, captcha, SEO and app-ads.txt come from Replex, and changes to those there apply to both.

## Deploying

A push to `main` that changes either theme uploads both over FTP (`.github/workflows/deploy.yml`). It uses the repository secrets `FTP_HOST`, `FTP_PORT`, `FTP_USERNAME` and `FTP_PASS`, and changes only the themes' own folders on the server. Edits made to those folders on the server are overwritten.

Each theme is uploaded to a hidden folder first and then swapped in by renaming, so visitors never get a half-uploaded theme.

The connection is encrypted and the server's certificate is checked, so `FTP_HOST` must be a name the certificate covers. The WordPress folder is found automatically. If that fails, set the repository variable `WP_DIR` to its path.

After the first upload, activate **Replex** under Appearance > Themes. That creates the Home, Blogs, PDF Reader, Offline AI, Help, About, Contact, Press Kit, Privacy Policy and Terms of Service pages and six blog posts. Each is created once, so anything you edit or delete in WordPress stays that way.

## Editing content

Appearance > Customize > Replex has the headline, intro, photos, screenshots, app icon, Google Play link and contact email. Text added to the PDF Reader, About or Contact page in the editor appears below the designed sections.

The questions on the Help page, and the text of the Offline AI, Press Kit, Privacy Policy and Terms of Service pages, are edited under Pages. On the Help page, a heading with an HTML anchor (Block > Advanced) gets a link at the top. The files in `inc/content` are only the first version of these texts.

The shared sections (tool list, privacy promises, values, short questions) are in `replex/inc/copy.php`. Replex Cyber rewords their headings in `replex-cyber/inc/copy.php`.

Replex Cyber has the same settings. It uses what was set for Replex until a value is set for Replex Cyber itself, except the headline and intro, which have their own wording. Screenshots added there appear as a row on the PDF Reader page; the pictures in its feature list are part of the theme.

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
- Fonts: Fredoka, Nunito, Chakra Petch and Barlow (SIL Open Font License), bundled.
- Replex Cyber's city scenes are original 3D renders that use the Replex logo and the app's store images.
