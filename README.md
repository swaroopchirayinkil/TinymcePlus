# TinymcePlus — Advanced TinyMCE Editor for Bludit CMS

> A feature-rich, drop-in replacement for the default Bludit content editor, powered by **TinyMCE 6** with 30+ professional editing plugins enabled out of the box.

---

## ✨ Features at a Glance

| Category | Features |
|---|---|
| **Formatting** | Bold, Italic, Underline, Strikethrough, Subscript, Superscript, Remove Format |
| **Font Control** | 10+ Font Families, 16 Font Sizes, Foreground & Background Colors |
| **Paragraph** | Heading Styles, Alignment, Blockquote, Ordered & Unordered Lists, Outdent/Indent |
| **Media & Links** | Image Insert, Linked Images, Media Embedding (YouTube, Vimeo, etc.), Link/Anchor |
| **Tables** | Full table editor — insert, resize, add/delete rows & columns |
| **Code** | Syntax-highlighted code blocks for 20+ languages |
| **Productivity** | Search & Replace, Word Count, Fullscreen Mode, Auto-Save to browser |
| **Accessibility** | Keyboard navigation, ARIA labels, advanced accessibility options |
| **Visuals** | Emoticons, Special Characters (Charmap), Visual Blocks, Visual Characters |
| **Tools** | Insert Date/Time, Page Break, Non-breaking Space, Template Snippets |
| **Image Editing** | Rotate, Flip, Crop, Resize via ImageTools |
| **Quick Actions** | QuickBars for fast selection-based formatting and media insertion |

---

## 📸 Screenshot

> *Editor in action — 3-row toolbar with all features enabled*

---

## 🚀 Installation

### Method 1 — Upload via Bludit Admin

1. Download or clone this repository.
2. Compress the `TinymcePlus` folder into a `.zip` file.
3. Log in to your **Bludit Admin Panel**.
4. Go to **Plugins** → **Upload Plugin**.
5. Upload the `.zip` file and click **Activate**.

### Method 2 — Manual FTP/SFTP

1. Download or clone this repository.
2. Upload the `TinymcePlus` folder to:
   ```
   /path-to-bludit/bl-plugins/TinymcePlus/
   ```
3. Log in to your Bludit Admin Panel.
4. Go to **Plugins** and activate **TinymcePlus**.

---

## ⚙️ Configuration

After activation, navigate to **Plugins → TinymcePlus → Settings** to customize the editor.

### Toolbar Configuration

The editor uses a **3-row toolbar** for a comprehensive, clutter-free experience:

| Field | Description | Default |
|---|---|---|
| **Toolbar Row 1** | Main formatting — fonts, bold, italic, colors | `undo redo \| formatselect fontselect fontsizeselect \| bold italic ...` |
| **Toolbar Row 2** | Paragraph — alignment, lists, indent, blockquote | `alignleft aligncenter alignright \| bullist numlist ...` |
| **Toolbar Row 3** | Insert & Tools — links, images, tables, code, fullscreen | `link unlink anchor \| image media table charmap ...` |
| **Plugins** | Space-separated list of TinyMCE plugins to enable | *(30+ enabled by default)* |

> You can use any valid [TinyMCE plugin name](https://www.tinymce.com/docs/plugins/) in the Plugins field.

### Font Configuration

| Setting | Description |
|---|---|
| **Font Families** | Comma-separated font stack definitions (e.g., `Arial=arial,helvetica,sans-serif`) |
| **Font Sizes** | Space-separated sizes available in the size picker (e.g., `8pt 12pt 14pt 16pt 24pt`) |

**Default fonts included:** Arial, Times New Roman, Courier New, Georgia, Verdana, Tahoma, Trebuchet MS, Comic Sans MS, Impact, Palatino.

### Code Highlighting

When the `codesample` plugin is active, a **Code Languages** field appears with a pipe-separated list of supported languages.

**Supported languages (20+):** HTML/XML, JavaScript, CSS, PHP, Python, Java, C, C#, C++, Ruby, Go, Rust, TypeScript, JSON, SQL, Bash, Shell, PowerShell, Perl, Swift, Kotlin, Scala, R, YAML, Markdown.

### Color Palette

A custom color palette of **100 curated hex colors** is included. You can add, remove, or replace colors (space-separated hex values, e.g., `#ff0000 #00ff00 #0000ff`).

### Auto-Save

| Setting | Description | Default |
|---|---|---|
| **Auto-save Interval** | Seconds between browser-side auto-saves | `30` seconds |

Auto-save stores a draft in the browser's local storage using a Bludit-specific key prefix. The draft is automatically offered for restore if the editor content is empty on next open.

---

## 🧩 Enabled Plugins (Default)

The following TinyMCE plugins are enabled by default:

```
code          autolink       image          link           pagebreak
advlist       lists          textpattern    table          anchor
charmap       codesample     emoticons      fullscreen     help
hr            insertdatetime media          nonbreaking    preview
print         searchreplace  visualblocks   visualchars    wordcount
autoresize    autosave       directionality imagetools     quickbars
template
```

> All plugins are bundled locally — **no CDN dependency and no internet required** for the editor to function.

---

## 🌐 Internationalization (i18n)

TinymcePlus ships with **12 built-in admin panel translations**:

| Code | Language |
|---|---|
| `en` | English |
| `de_DE` / `de_CH` | German (Germany / Switzerland) |
| `fr_FR` | French |
| `es` | Spanish |
| `it` | Italian |
| `ru_RU` | Russian |
| `nl_NL` | Dutch |
| `tr_TR` | Turkish |
| `fa_IR` | Persian (Farsi) |
| `da` | Danish |
| `ja_JP` | Japanese |

The editor UI language is automatically detected from the active Bludit language. TinyMCE language packs for additional languages can be placed in `tinymce/langs/`.

---

## 🔌 Bludit Integration

The plugin hooks into two key Bludit editor bridge functions:

```javascript
// Called by Bludit's media manager to insert an image at cursor
editorInsertMedia(filename);

// Called by Bludit's linked-image feature
editorInsertLinkedMedia(filename, link);

// Returns the raw HTML content from the editor (used by Bludit on save)
editorGetContent();
```

These functions ensure seamless integration with Bludit's built-in **Media Manager**, image upload workflows, and the page save mechanism.

---

## 🎨 Content Styling

The plugin includes a custom `tinymce_content.css` that styles content *inside* the editor to match typical blog/site output:

- Responsive images (`max-width: 100%`)
- Styled blockquotes with left border
- Striped table rows with hover effects
- Syntax-highlighted code blocks (`<pre>/<code>` elements)
- Correct sub/superscript rendering
- Proper heading hierarchy (H1–H6) with font sizes
- Print-friendly media query (URLs printed after links)

---

## 📋 Requirements

| Component | Requirement |
|---|---|
| **Bludit** | Version 3.14 or later |
| **PHP** | 7.x or 8.x |
| **TinyMCE** | Version 6 (bundled — no CDN required) |
| **Browser** | Any modern browser (Chrome, Firefox, Edge, Safari) |

---

## 📁 Project Structure

```
TinymcePlus/
├── plugin.php              # Main plugin class (init, settings form, editor injection)
├── metadata.json           # Plugin metadata (version, author, license)
├── css/
│   ├── tinymce_content.css # Content area styling inside the editor
│   └── tinymce_toolbar.css # Toolbar/admin UI styling
├── languages/
│   ├── en.json             # English language strings (settings panel labels)
│   ├── de_DE.json          # German
│   ├── fr_FR.json          # French
│   └── ...                 # 12 language files total
└── tinymce/
    ├── tinymce.min.js      # TinyMCE 6 core (bundled, self-hosted)
    ├── plugins/            # TinyMCE plugin JS files
    ├── skins/              # Editor skin (oxide — light theme)
    ├── themes/             # Editor theme files
    ├── langs/              # TinyMCE UI language packs
    └── icons/              # Icon sets
```

---

## 📝 Metadata

| Field | Value |
|---|---|
| **Author** | swaroopchirayinkil |
| **Version** | 6.0.0 |
| **Release Date** | 2026-01-28 |
| **License** | LGPL 2.1 |
| **Bludit Compatible** | 3.14+ |
| **TinyMCE** | [tinymce.com](https://www.tinymce.com) |

---

## 📄 License

This plugin is released under the **GNU Lesser General Public License v2.1 (LGPL-2.1)**.

TinyMCE is also licensed under LGPL-2.1. See [`tinymce/license.txt`](tinymce/license.txt) for the full TinyMCE license.

---

## 🤝 Contributing

Contributions are welcome! To contribute:

1. Fork the repository.
2. Create a feature branch: `git checkout -b feature/my-new-feature`
3. Commit your changes: `git commit -am 'Add some feature'`
4. Push to the branch: `git push origin feature/my-new-feature`
5. Open a Pull Request.

Please ensure changes are tested against Bludit 3.14+ before submitting.

---

## 🐛 Reporting Issues

If you encounter a bug or have a feature request, please [open an issue](../../issues) and include:

- Your Bludit version
- Your PHP version
- Browser name and version
- Steps to reproduce the problem
- Any error messages from the browser console

---

*Built with ❤️ for the [Bludit CMS](https://www.bludit.com) community.*
This line of code is added for demo purpose
