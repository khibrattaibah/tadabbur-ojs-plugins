import sys
from pathlib import Path
import unittest
sys.path.insert(0, str(Path(__file__).resolve().parents[1]))
from seo_readonly_audit import HeadParser, extract_sitemaps, fetch

class SeoReadOnlyTests(unittest.TestCase):
    def test_html_metadata(self):
        p = HeadParser()
        p.feed('''<html lang="ar" dir="rtl"><head><title> عنوان البحث </title>
        <meta name="description" content="وصف"><meta name="citation_title" content="بحث">
        <meta name="citation_author" content="مؤلف"><meta name="citation_journal_title" content="مجلة تدبر">
        <meta name="citation_pdf_url" content="https://example.org/a.pdf">
        <link rel="canonical" href="https://example.org/a">
        <link rel="alternate" hreflang="ar" href="https://example.org/a"></head>
        <body><h1>عنوان البحث</h1></body></html>''')
        result=p.summary(is_article=True)
        self.assertEqual(result['lang'], 'ar')
        self.assertEqual(result['canonical'], ['https://example.org/a'])
        self.assertEqual(result['warnings'], [])

    def test_noindex_and_missing_citation(self):
        p=HeadParser()
        p.feed('<html><head><title>x</title><meta name="robots" content="noindex"></head><body></body></html>')
        self.assertIn('meta robots contains noindex', p.summary()['warnings'])
        self.assertIn('missing citation_author', p.summary(is_article=True)['warnings'])

    def test_sitemap_extraction(self):
        result=extract_sitemaps('User-agent: *\nSitemap: https://example.org/a.xml\nsitemap: /b.xml', 'https://example.org')
        self.assertEqual(result, ['https://example.org/a.xml','https://example.org/b.xml'])

    def test_reject_non_http(self):
        with self.assertRaises(ValueError):
            fetch('file:///etc/passwd')

if __name__ == '__main__':
    unittest.main()
