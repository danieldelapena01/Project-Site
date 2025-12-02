## Project Site – Theme Overview

This is the **Project Site** classic theme, built as a small marketing site following the spec in `wordpress_classic_theme_site_spec.pdf`.

### 1. Theme & Pages

- **Theme Name**: Project Site  
- **Type**: Classic theme (non–full-site-editing)

Recommended pages to create in WordPress:

- Home
- About
- Services
- Blog
- Contact
- Privacy Policy
- Terms

### 2. Home & Blog configuration (including hero)

In **Settings → Reading**:

1. Set **"Your homepage displays"** to **A static page**.
2. Set:
   - **Homepage** → your **Home** page.
   - **Posts page** → your **Blog** page.

Templates used:

- `front-page.php` – Home, shows:
  - A **hero section** at the top.
  - The page content (intro, services highlights, etc.).
  - "Latest from the Blog" (3 posts).
- `home.php` – Blog index with pagination.

Hero content comes from:

- Custom fields on the Home page (Classic editor → Custom Fields):
  - `_project_site_hero_title` – overrides the hero heading (optional).
  - `_project_site_hero_text` – short hero text (optional).
  - `_project_site_hero_button_label` – call-to-action button text (optional).
  - `_project_site_hero_button_url` – URL for the button (optional).
- If no custom fields are set:
  - The hero title falls back to the page title.
  - The hero text falls back to the page excerpt.

### 3. Menus

In **Appearance → Menus**:

- Create a menu for the header with:
  - Home, About, Services, Blog, Contact
  - Assign it to the **Primary Menu** location.

- (Optional) Create a footer menu with:
  - Privacy Policy, Terms
  - Assign it to the **Footer Menu** location.

### 4. Content editing

- All page content is editable from the **WordPress editor**.
- `page.php` and `template-parts/content-page.php` render page titles and content.
- To logically separate sections on pages like **About**, **Services**, and **Contact**, you can:
  - Use headings (H2/H3) and paragraphs, **or**
  - Wrap sections in simple HTML with helper classes, for example:

  ```html
  <section class="page-section">
    <h2 class="page-section__title">Our Services</h2>
    <p class="page-section__subtitle">What we can help you with</p>
    <ul class="services-list">
      <li>
        <span class="service-title">Service One</span><br />
        Short description of service one.
      </li>
    </ul>
  </section>
  ```

These classes (`page-section`, `services-list`, `team-list`, etc.) are styled lightly in `style.css` to keep things clean.

### 5. Contact form

The **Contact** page is a normal WordPress page that should contain:

- A heading and intro text.
- A **contact form shortcode** from your chosen plugin:
  - For example, with Contact Form 7:
    ```html
    [contact-form-7 id="123" title="Contact form 1"]
    ```
  - Or with WPForms Lite:
    ```html
    [wpforms id="123"]
    ```
- Company contact details (email, phone, address).
- Optionally a simple embedded map iframe.

The theme does not hard-code any form markup; everything is controlled via the page content and the plugin’s shortcode.

### 6. Plugins (recommended)

Per the spec, install these (or similar) from the WordPress admin:

- **Contact form plugin** – e.g. Contact Form 7 or WPForms Lite.
- **SEO plugin** – e.g. Yoast SEO or Rank Math.
- **Caching/performance plugin** – e.g. WP Super Cache or W3 Total Cache.

The theme already supports:

- `title-tag` – letting the SEO plugin control `<title>`.
- Semantic HTML structure for headings and content.

### 7. Where to keep custom plugins

- Any **project-specific custom plugins** should live under:
  - `wp-content/plugins/project-site-plugins/`

Keep each plugin in its own subfolder there (for example, `project-site-plugins/custom-contact-logic`).

### 8. Editing key pages

- **Home**:
  - Use the page editor to create:
    - Hero section (headline, text, call-to-action button).
    - Short company intro.
    - 3–4 key services/highlights (can be simple lists or `page-section` HTML).
  - Latest 3 blog posts come automatically from `front-page.php`.

- **Services**:
  - Add at least 3 services, each with a title + short description.
  - You can use a list with `services-list` class for a structured layout.

- **About**:
  - Company description.
  - 1–2 team members (using `team-list` helper class is optional but supported).

- **Blog**:
  - Uses standard posts. Add posts under **Posts → Add New**.

- **Contact**:
  - Add your content and the contact form shortcode from your chosen plugin.

- **Privacy Policy / Terms**:
  - Simple pages with basic text created via the editor.


