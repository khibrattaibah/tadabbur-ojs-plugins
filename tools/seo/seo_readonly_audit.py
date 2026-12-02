#!/usr/bin/env python3
"""Read-only, low-volume OJS SEO diagnostic using Python standard library.

Only GET requests to public URLs, no authentication, no modification of site state.
The tool records HTTP responses and HTML metadata; it does not claim GSC/Scholar indexing.
"""
from __future__ import annotations
import argparse
from datetime import datetime, timezone
from html.parser import HTMLParser
import json
from pathlib import Path
from urllib.parse import urlparse, urljoin
from urllib.request import Request, urlopen
from urllib.error import HTTPError, URLError

DEFAULT_TIMEOUT = 15
UA = "TadabburSEOReadOnlyAudit/1.0 (editorial diagnostic; limited requests)"

class HeadParser(HTMLParser):
    def __init__(self):
        super().__init__(convert_charrefs=True)
        self.in_head = False
        self.in_title = False
        self.in_h1 = False
        self.title_parts = []
        self.h1_parts = []
        self.lang = None
        self.direction = None
        self.meta = []
        self.links = []

    def handle_starttag(self, tag, attrs):
        a = dict(attrs)
        tag = tag.lower()
        if tag == 'html':
            self.lang = a.get('lang')
            self.direction = a.get('dir')
        elif tag == 'head':
            self.in_head = True
        elif tag == 'title' and self.in_head:
            self.in_title = True
        elif tag == 'h1':
            self.in_h1 = True
        elif tag == 'meta' and self.in_head:
            self.meta.append(a)
        elif tag == 'link' and self.in_head:
            self.links.append(a)

    def handle_endtag(self, tag):
        if tag == 'head':
            self.in_head = False
        elif tag == 'title':
            self.in_title = False
        elif tag == 'h1':
            self.in_h1 = False

    def handle_data(self, data):
        if self.in_title:
            self.title_parts.append(data)
        if self.in_h1:
            self.h1_parts.append(data)

    def summary(self, is_article=False):
        metas = {}
        for item in self.meta:
            name = (item.get('name') or item.get('property') or '').lower()
            if name:
                metas.setdefault(name, []).append(item.get('content', ''))
        canonicals = [v.get('href') for v in self.links if 'canonical' in (v.get('rel') or '').lower().split()]
        alternates = [{'hreflang': v.get('hreflang'), 'href': v.get('href')} for v in self.links if v.get('hreflang')]
        title = ' '.join(' '.join(self.title_parts).split())
        h1 = ' '.join(' '.join(self.h1_parts).split())
        result = {
            'lang': self.lang, 'dir': self.direction, 'title': title, 'h1': h1,
            'description': metas.get('description', []), 'robots': metas.get('robots', []),
            'canonical': canonicals, 'hreflang': alternates,
            'og_title': metas.get('og:title', []), 'citation': {
                key: val for key, val in metas.items() if key.startswith('citation_')
            },
        }
        warnings = []
        if not title: warnings.append('missing title')
        if not h1: warnings.append('missing H1 (check semantic heading)')
        if not metas.get('description'): warnings.append('missing meta description')
        if len(metas.get('description', [])) > 1: warnings.append('duplicate meta description')
        if len(canonicals) != 1: warnings.append('canonical count is not exactly one')
        if not self.lang: warnings.append('missing html lang')
        if any('noindex' in (v or '').lower() for v in metas.get('robots', [])):
            warnings.append('meta robots contains noindex')
        if is_article:
            for required in ['citation_title', 'citation_author', 'citation_journal_title']:
                if not metas.get(required): warnings.append('missing ' + required)
            if not (metas.get('citation_pdf_url') or metas.get('dc.identifier')):
                warnings.append('no citation_pdf_url observed (verify whether PDF exists)')
        result['warnings'] = warnings
        return result


def fetch(url, max_bytes=400_000):
    parsed = urlparse(url)
    if parsed.scheme not in ('https', 'http'):
        raise ValueError('Only http(s) URLs are supported')
    req = Request(url, headers={'User-Agent': UA, 'Accept': 'text/html,application/xml,text/plain;q=0.8,*/*;q=0.5'})
    try:
        with urlopen(req, timeout=DEFAULT_TIMEOUT) as response:
            raw = response.read(max_bytes)
            content_type = response.headers.get('Content-Type', '')
            charset = response.headers.get_content_charset() or 'utf-8'
            return {'url': url, 'final_url': response.geturl(), 'status': response.status,
                    'content_type': content_type, 'bytes_read': len(raw),
                    'cache_control': response.headers.get('Cache-Control'),
                    'x_robots_tag': response.headers.get('X-Robots-Tag'),
                    'body': raw.decode(charset, errors='replace')}
    except HTTPError as exc:
        return {'url': url, 'final_url': exc.geturl(), 'status': exc.code,
                'content_type': exc.headers.get('Content-Type', ''),
                'error': str(exc)}
    except (URLError, TimeoutError, OSError, ValueError) as exc:
        return {'url': url, 'status': None, 'error': str(exc)}


def audit_page(url, article=False):
    result = fetch(url)
    content_type = result.get('content_type', '').lower()
    if result.get('status') == 200 and 'html' in content_type:
        parser = HeadParser()
        parser.feed(result.pop('body'))
        result['html'] = parser.summary(is_article=article)
    else:
        result.pop('body', None)
    return result


def extract_sitemaps(robots_body, base):
    values = []
    for line in robots_body.splitlines():
        s = line.strip()
        if s.lower().startswith('sitemap:'):
            candidate = s.split(':', 1)[1].strip()
            if candidate:
                values.append(urljoin(base + '/', candidate))
    return values


def main(argv=None):
    ap = argparse.ArgumentParser(description='Read-only low-volume SEO audit for public OJS pages')
    ap.add_argument('--base', default='https://tadabburmag.sa')
    ap.add_argument('--article', help='One public published article landing page URL')
    ap.add_argument('--sitemap', help='Known validated sitemap URL (optional)')
    ap.add_argument('--output', default='outputs/audit.json')
    args = ap.parse_args(argv)
    base = args.base.rstrip('/')
    if urlparse(base).scheme not in ('https','http') or not urlparse(base).netloc:
        ap.error('--base must be a complete http(s) URL')
    pages = {
        'arabic_home': f'{base}/tadabburmag/ar/index',
        'english_home': f'{base}/tadabburmag/en',
        'archive': f'{base}/tadabburmag/ar/issue/archive'
    }
    if args.article:
        pages['published_article'] = args.article
    results = {
        'timestamp_utc': datetime.now(timezone.utc).isoformat(),
        'notice': 'Public read-only audit. Cannot determine Google index coverage or true Core Web Vitals.',
        'pages': {name: audit_page(url, name == 'published_article') for name,url in pages.items()}
    }
    robots = fetch(base + '/robots.txt', max_bytes=100_000)
    if robots.get('body'):
        sitemaps = extract_sitemaps(robots['body'], base)
        robots['sitemap_urls'] = sitemaps
        robots['body_preview'] = robots.pop('body')[:12_000]
    else:
        sitemaps = []
    results['robots'] = robots
    sitemap_url = args.sitemap or (sitemaps[0] if sitemaps else None)
    if sitemap_url:
        sitemap = fetch(sitemap_url, max_bytes=500_000)
        if 'body' in sitemap:
            body = sitemap.pop('body')
            sitemap['appears_xml'] = ('<urlset' in body or '<sitemapindex' in body)
            sitemap['contains_url'] = '<loc>' in body
            sitemap['body_preview'] = body[:500]
        results['sitemap'] = sitemap
    else:
        results['sitemap'] = {'status':'not_checked', 'reason':'No sitemap URL was confirmed from robots.txt or --sitemap'}
    out = Path(args.output)
    out.parent.mkdir(parents=True, exist_ok=True)
    out.write_text(json.dumps(results, ensure_ascii=False, indent=2), encoding='utf-8')
    print(f'Wrote {out} ({len(results["pages"])} HTML pages + robots + optional sitemap)')
    print('Review warnings and compare results with GSC before authorizing changes.')
    return 0

if __name__ == '__main__':
    raise SystemExit(main())
