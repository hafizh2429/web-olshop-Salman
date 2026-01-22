const http = require('http');
const fs = require('fs');
const path = require('path');
const url = require('url');

const PORT = 3000;
const PROJECT_DIR = __dirname;

const server = http.createServer((req, res) => {
    const parsedUrl = url.parse(req.url, true);
    let pathname = parsedUrl.pathname;

    // Set CORS headers
    res.setHeader('Access-Control-Allow-Origin', '*');
    res.setHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
    res.setHeader('Access-Control-Allow-Headers', 'Content-Type');

    // Handle OPTIONS requests
    if (req.method === 'OPTIONS') {
        res.writeHead(200);
        res.end();
        return;
    }

    // Try to find the file in project root first (includes asset/, public/, etc.)
    let filePath = path.join(PROJECT_DIR, pathname);

    // Security: prevent directory traversal
    if (!filePath.startsWith(PROJECT_DIR)) {
        res.writeHead(403, { 'Content-Type': 'text/plain' });
        res.end('Forbidden');
        return;
    }

    // If it's a directory, try index.html
    if (fs.existsSync(filePath)) {
        const stats = fs.statSync(filePath);
        if (stats.isDirectory()) {
            filePath = path.join(filePath, 'index.html');
        }
    }

    // For routes, serve public/index.html (front controller)
    if (!fs.existsSync(filePath) && (pathname === '/' || pathname.startsWith('/'))) {
        filePath = path.join(PROJECT_DIR, 'public', 'index.html');
    }

    // Try to read and serve the file
    fs.readFile(filePath, (err, data) => {
        if (err) {
            res.writeHead(404, { 'Content-Type': 'text/html' });
            res.end('<h1>404 - Page Not Found</h1><p>File: ' + pathname + '</p>');
            return;
        }

        // Determine content type
        const ext = path.extname(filePath).toLowerCase();
        let contentType = 'application/octet-stream';
        const mimeTypes = {
            '.html': 'text/html; charset=UTF-8',
            '.css': 'text/css',
            '.js': 'application/javascript',
            '.json': 'application/json',
            '.png': 'image/png',
            '.jpg': 'image/jpeg',
            '.jpeg': 'image/jpeg',
            '.gif': 'image/gif',
            '.svg': 'image/svg+xml',
            '.ico': 'image/x-icon',
            '.woff': 'font/woff',
            '.woff2': 'font/woff2',
            '.ttf': 'font/ttf',
            '.eot': 'application/vnd.ms-fontobject'
        };

        contentType = mimeTypes[ext] || contentType;
        res.writeHead(200, { 'Content-Type': contentType });
        res.end(data);
    });
});

server.listen(PORT, () => {
    console.log(`
╔════════════════════════════════════════╗
║  Web Server Running                    ║
╠════════════════════════════════════════╣
║  URL: http://localhost:${PORT}              ║
╚════════════════════════════════════════╝

Serving static files from project root.
Press Ctrl+C to stop the server.

Note: PHP dynamic features require PHP installation.
    `);
});

server.on('error', (err) => {
    console.error('Server error:', err);
});

process.on('SIGINT', () => {
    console.log('\nServer stopped.');
    process.exit(0);
});
