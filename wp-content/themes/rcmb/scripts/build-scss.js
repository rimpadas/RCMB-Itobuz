const fs = require('fs');
const path = require('path');
const fg = require('fast-glob');
const sass = require('sass');
const baseDir = path.resolve(__dirname, '..');

function parseArgs() {
  const args = process.argv.slice(2);
  const out = { watch: false, src: null, outFile: null };
  args.forEach(a => {
    if (a === '--watch') out.watch = true;
    else if (a.startsWith('--src=')) out.src = a.split('=')[1];
    else if (a.startsWith('--out=')) out.outFile = a.split('=')[1];
  });
  return out;
}

function build(srcGlob, outFile) {
  const files = fg.sync(srcGlob, { dot: false, onlyFiles: true, unique: true });
  if (!files || files.length === 0) {
    console.warn('No SCSS files found for pattern:', srcGlob);
    return;
  }

  files.sort();

  // Remove @use, @forward, @import directives since we're combining all files
  const directiveRe = /^\s*@(?:use|forward|import)\s+[^;]+;?\s*$/gim;

  let combined = '';
  files.forEach(f => {
    const src = fs.readFileSync(f, 'utf8');
    // Strip import directives and clean up
    const cleaned = src.replace(directiveRe, '').trim();
    const rel = path.relative(baseDir, f);
    if (cleaned) {
      combined += `/* ${rel} */\n` + cleaned + '\n\n';
    }
  });

  const result = sass.renderSync({ 
    data: combined, 
    includePaths: [baseDir], 
    outputStyle: 'compressed',
    sourceMap: true,
    outFile: outFile,
    sourceMapContents: true
  });
  
  fs.mkdirSync(path.dirname(outFile), { recursive: true });
  fs.writeFileSync(outFile, result.css);
  
  const mapFile = outFile + '.map';
  fs.writeFileSync(mapFile, result.map);
  
  console.log(`Built ${outFile} (${files.length} files) with source map`);
}

function startWatch(srcGlob, outFile) {
  let chokidar;
  try { chokidar = require('chokidar'); } catch (e) {
    console.error('Please install "chokidar" to use --watch (npm install --save-dev chokidar)');
    process.exit(1);
  }
  const watcher = chokidar.watch(srcGlob, { ignoreInitial: true });
  const run = () => { try { build(srcGlob, outFile); } catch (e) { console.error(e); } };
  watcher.on('add', run).on('change', run).on('unlink', run);
  console.log('Watching', srcGlob, '->', outFile);
  run();
}

function main() {
  const args = parseArgs();
  const defaultSrc = path.join(baseDir, '**/*.scss');
  const defaultOut = path.join(baseDir, 'rcmb.min.css');
  const src = args.src || defaultSrc;
  const outFile = args.outFile || defaultOut;

  const resolvedSrc = path.isAbsolute(src) ? src : path.join(baseDir, src);
  const resolvedOut = path.isAbsolute(outFile) ? outFile : path.join(baseDir, outFile);

  if (args.watch) startWatch(resolvedSrc, resolvedOut);
  else build(resolvedSrc, resolvedOut);
}

main();
