# Merry — Microweber template (v3)

Thin child of the Base template. `mw_default_content.zip` is an empty archive.
Homepage sections and images are left for Frontend. Do not import this zip.

## Install (git-clone into a Microweber site)

```bash
git clone https://github.com/microweber-templates/Merry-v3.git ExtraTemplates/Merry
php artisan microweber:install --template=Merry --default-content=0
```

- Package: `microweber-templates/merry` (type `microweber-template`), a child of **Base**.
- The index view extends `templates.base::layouts.master` with an empty editable container.
