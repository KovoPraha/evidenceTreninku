"""Compare the two CSS layouts with the exact same KIS-CESTY-02 content."""
import re


def historical_css_pair(historical, current):
    url = b'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css'
    tags = re.findall(rb'<link href="' + re.escape(url) + rb'"[^>]*>', historical)
    if len(tags) != 1 or historical.count(url) != 1 or url in current:
        raise ValueError('Exactly one historical Bootstrap duplicate required')
    if current.count(b'</head>') != 1 or current.count(b'appUiAssets();') != 1:
        raise ValueError('Expected one head and one local asset loader')
    anchors = list(re.finditer(rb'<\?php\s+appUiAssets\(\);', current))
    if len(anchors) != 1:
        raise ValueError('Missing canonical asset insertion point')
    position = anchors[0].start()
    pair = current[:position] + tags[0] + current[position:]
    if pair.count(tags[0]) != 1 or pair.replace(tags[0], b'', 1) != current:
        raise ValueError('Only the original Bootstrap link may differ')
    return pair
