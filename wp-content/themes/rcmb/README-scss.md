SCSS build helper

Usage

- Install dev dependencies:

```bash
npm install
```

- Build once:

```bash
npm run build:css
```

- Watch for changes and rebuild automatically:

```bash
npm run watch:css
```

Options

- `--src="<glob>"` — change input glob pattern
- `--out="<path>"` — change output CSS path
- `--watch` — rebuild on file changes

Examples

```bash
node scripts/build-scss.js --src="rcmb/wp-content/themes/rcmb/**/*.scss" --out="rcmb/wp-content/themes/rcmb/combined.min.css"
```
