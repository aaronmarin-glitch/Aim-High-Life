#!/usr/bin/env bash
set -e
mkdir -p vercel-static && cp -R public/. vercel-static/ && find vercel-static -type f ! -iname '*.css' ! -iname '*.js' ! -iname '*.png' ! -iname '*.jpg' ! -iname '*.jpeg' ! -iname '*.webp' ! -iname '*.avif' ! -iname '*.svg' ! -iname '*.ico' ! -iname '*.woff2' ! -name 'robots.txt' -delete
