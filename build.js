// Build JS and CSS using esbuild and Lightning CSS
import { promises as fs } from 'node:fs';
import path from 'node:path';
import browserslist from 'browserslist';
import esbuild from 'esbuild';
import * as lightningcss from 'lightningcss';

// Packages to build but exclude from bundle
const externalPackages = [
	'chart.js/auto',
	'alpinejs/dist/cdn.min.js',
	'@alpinejs/collapse/dist/cdn.min.js',
	'@xterm/xterm',
	'@xterm/addon-webgl',
];

// Build main bundle
async function buildJS() {
	const inputPath = './web/views/js/src/index.js';
	try {
		await esbuild.build({
			entryPoints: [inputPath],
			outfile: './web/views/js/dist/main.min.js',
			bundle: true,
			minify: true,
			sourcemap: true,
			external: externalPackages,
		});
		console.log(`[JS]  Compilado: ./web/views/js/dist/main.min.js (desde ${inputPath})`);
	} catch (error) {
		console.error('[ERROR] Error al compilar JavaScript:', error);
		process.exit(1);
	}
}

// Build external packages
async function buildExternalJS() {
	try {
		const buildPromises = externalPackages.map(async (pkg) => {
			const outputPath = getOutputPath(pkg);
			await esbuild.build({
				entryPoints: [pkg],
				outfile: outputPath,
				bundle: true,
				minify: true,
				format: 'esm',
				mainFields: ['main'],
			});
			console.log(`[JS]  Dependencia compilada: ${pkg} -> ${outputPath}`);
		});

		await Promise.all(buildPromises);
	} catch (error) {
		console.error('[ERROR] Error al compilar dependencias externas:', error);
		process.exit(1);
	}
}

function getOutputPath(pkg) {
	let pkgName;

	if (pkg.startsWith('alpinejs')) {
		pkgName = 'alpinejs';
	} else if (pkg.startsWith('@alpinejs/collapse')) {
		pkgName = 'alpinejs-collapse';
	} else if (pkg === '@xterm/xterm') {
		pkgName = 'xterm';
	} else if (pkg.startsWith('@xterm/')) {
		pkgName = pkg.replace('@xterm/', 'xterm-');
	} else {
		pkgName = pkg.replace(/\//g, '-');
	}

	return `./web/views/js/dist/${pkgName}.min.js`;
}

// Process a CSS file
async function processCSS(inputFile, outputFile) {
	try {
		await ensureDir(path.dirname(outputFile));
		const css = await fs.readFile(inputFile);
		const bundle = await lightningcss.bundleAsync({
			filename: inputFile,
			sourceMap: true,
			code: Buffer.from(css),
			minify: true,
			targets: lightningcss.browserslistToTargets(browserslist()),
			drafts: { customMedia: true, nesting: true },
			visitor: {
				Url: (node) => {
					// Fix relative paths for webfonts
					if (node.url.startsWith('../webfonts/')) {
						return {
							url: node.url.replace('../webfonts/', '/webfonts/'),
							loc: node.loc,
						};
					}
					if (node.url.includes('bootstrap-icons.')) {
						const fontFile = node.url.split('/').pop().split('?')[0];
						return {
							url: `/webfonts/${fontFile}`,
							loc: node.loc,
						};
					}
					if (node.url.startsWith('./files/') && node.url.endsWith('.woff2')) {
						const fontFile = node.url.split('/').pop().split('?')[0];
						return {
							url: `/webfonts/${fontFile}`,
							loc: node.loc,
						};
					}
					return node;
				},
			},
			resolver: {
				resolve(specifier, from) {
					if (!specifier.endsWith('.css')) {
						specifier += '.css';
					}
					if (specifier.startsWith('node:')) {
						return `node_modules/${specifier.replace('node:', '')}`;
					}
					return `${path.dirname(from)}/${specifier}`;
				},
			},
		});
		await fs.writeFile(outputFile, bundle.code);
		await fs.writeFile(`${outputFile}.map`, bundle.map);
		console.log(`[CSS] Compilado: ${outputFile} (desde ${inputFile})`);
	} catch (error) {
		console.error(`[ERROR] Error al procesar CSS para ${inputFile}:`, error);
		process.exit(1);
	}
}

// Copy Bootstrap Icons and Fontsource webfonts
async function copyWebfonts() {
	const fontDirs = [
		'./node_modules/bootstrap-icons/font/fonts/',
		'./node_modules/@fontsource-variable/manrope/files/',
		'./node_modules/@fontsource-variable/fira-code/files/',
	];
	await ensureDir('./web/views/webfonts');
	for (const dir of fontDirs) {
		try {
			const files = await fs.readdir(dir);
			for (const file of files) {
				if (file.endsWith('.woff') || file.endsWith('.woff2')) {
					await fs.copyFile(path.join(dir, file), path.join('./web/views/webfonts', file));
				}
			}
		} catch {
			// Ignore if package directory is not present
		}
	}
}

// Build CSS
async function buildCSS() {
	await copyWebfonts();
	const themesSourcePath = './web/views/css/src/themes/';
	const cssEntries = await fs.readdir(themesSourcePath);

	const cssBuildPromises = cssEntries
		.filter((entry) => path.extname(entry) === '.css')
		.map(async (entry) => {
			const entryName = entry.replace('.css', '.min.css');
			const inputPath = path.join(themesSourcePath, entry);
			const outputPath = `./web/views/css/themes/${entryName}`;
			await processCSS(inputPath, outputPath);
		});

	await Promise.all(cssBuildPromises);
}

// Ensure a directory exists
async function ensureDir(dir) {
	try {
		await fs.mkdir(dir, { recursive: true });
	} catch (error) {
		if (error.code !== 'EEXIST') {
			throw error;
		}
	}
}

// Build all assets
async function build() {
	console.log('[PirulugCP] Iniciando compilacion de assets JS, CSS y fuentes...');
	await buildJS();
	await buildExternalJS();
	await buildCSS();
	console.log('[OK]  Compilacion de assets de PirulugCP finalizada.');
}

// Execute build
build();
