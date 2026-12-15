# Nabillah Indah Tsuraya — Editorial Portfolio (PHP Laravel · Vercel Ready)

An editorial portfolio website built with **PHP Laravel 12** and configured for **Vercel** deployment, inspired by classic Swiss editorial typography and tailored across three disciplines: **Data Science**, **Photography**, and **Graphic Design**.

## Key Features
- **Unfolding Green Paper Hero (`#71CB90`)**: Interactive 3D hinged 3-panel unfolding broadside with silky matte shading, archival masking tape, fold/unfold toggle, and slide navigation (`01 / 04`).
- **Home (`/`)**: Asymmetric editorial hero, staggered 4-column *Capabilities* showcase, *The Approach* manifesto with horizontal contact-sheet strip, and full-bleed black editorial footer.
- **Profile (`/profile`)**: Complete academic & project background (Universitas Darma Persada, Dicoding Data Scientist Independent Study, MindBalance Capstone, HIMIFDA, PERMIKOMNAS, UPC), 3-column CV grid, 8 verified Dicoding certificate links, green masking-tape portrait card, and bottom-ruled *Project Inquiry* form.
- **Works (`/works` & `/works/{slug}`)**: Filterable `3:4` sharp-edged project grid, sticky metadata column, high-resolution SVG & photography gallery plates, full-screen `#FFFFFF` editorial lightbox (`Esc`, `←`, `→`), and interactive 12-slide Canva presentation embed.
- **Easy Asset Updates**: Modular content repository in `app/Data/PortfolioData.php` with a reserved `05` Graphic Design slot ready for forthcoming visuals.

## Local Development
```bash
php artisan serve
```
Open `http://127.0.0.1:8000` in your browser.

## Adding Profile Photo & Graphic Design Works
1. **Profile Portrait**: Place your portrait image at `public/images/profile.jpg` — `/profile` will automatically display it inside the tilted green-taped frame.
2. **Graphic Design Works**: Add your HD design images under `public/images/projects/` and update the `graphic-design-archive` entry in `app/Data/PortfolioData.php`.

## Deploying to Vercel
Configured with `vercel.json` (`vercel-php@0.7.4`), `api/index.php`, `.vercelignore`, and `/tmp/storage` handling in `bootstrap/app.php`.
1. Push this repository to GitHub and import it into **Vercel**.
2. In **Vercel Project Settings → Environment Variables**, set `APP_KEY` using the output of `php artisan key:generate --show`.
3. Deploy — Vercel installs Composer dependencies and serves static assets directly from `public/`.
