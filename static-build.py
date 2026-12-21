"""closeup-aichi.com を静的サイトとして static/ に書き出す"""
import os, re, sys, json, urllib.request, urllib.parse, posixpath, html

BASE = "https://closeup-aichi.com"
OUT = sys.argv[1]
RAW = sys.argv[2]
os.makedirs(RAW, exist_ok=True)

UA = {"User-Agent": "Mozilla/5.0 (static-export)"}

def fetch(url):
    req = urllib.request.Request(url, headers=UA)
    with urllib.request.urlopen(req, timeout=60) as r:
        return r.read()

def api(path):
    return json.loads(fetch(BASE + path))

# ---- ページ一覧 ----
posts = api("/wp-json/wp/v2/posts?per_page=100&_fields=slug")
pages = api("/wp-json/wp/v2/pages?per_page=100&_fields=slug,link")
slugs = [""] + sorted({p["slug"] for p in posts} | {p["link"].replace(BASE, "").strip("/") for p in pages} - {""})
print("pages:", len(slugs))

def page_out(slug):
    return "index.html" if slug == "" else f"{slug}/index.html"

# ---- アセットのローカルパス対応 ----
THEME = "/wp-content/themes/aichiwp/"
def local_asset(path):
    """本番パス -> static/ 内の相対パス（None はダウンロード対象外）"""
    path = urllib.parse.unquote(path.split("?")[0].split("#")[0])
    if path.startswith(THEME):
        return path[len(THEME):]
    if path.startswith("/wp-content/uploads/"):
        return "uploads/" + path[len("/wp-content/uploads/"):]
    if path == "/wp-includes/js/jquery/jquery.min.js":
        return "js/jquery.min.js"
    return None

assets = {}  # local -> source url

def rel(from_file, to_file):
    r = posixpath.relpath(to_file, posixpath.dirname(from_file) or ".")
    return r

def rewrite_url(url, cur_file):
    u = html.unescape(url)
    if u.startswith("//"):
        u = "https:" + u
    if u.startswith("/") and not u.startswith("//"):
        u = BASE + u
    if not u.startswith(BASE):
        return url
    path = urllib.parse.urlsplit(u).path or "/"
    frag = urllib.parse.urlsplit(u).fragment
    if re.search(r"\.(mp4|mov|webm|m4v)$", path, re.I):
        # 動画は容量が大きいので本番URLを直接読み込む
        return BASE + urllib.parse.quote(urllib.parse.unquote(path))
    loc = local_asset(path)
    if loc:
        assets[loc] = BASE + urllib.parse.quote(urllib.parse.unquote(path))
        return urllib.parse.quote(rel(cur_file, loc))
    slug = path.strip("/")
    if slug in slugs:
        # file:// で直接開いても動くよう index.html まで明示
        return rel(cur_file, page_out(slug)) + (("#" + frag) if frag else "")
    return url

REBRAND = [
    ("クローズアップAICHI30", "クローズアップAICHI"),
    ('content="CLOSE UP AICHI -30-"', 'content="CLOSE UP AICHI"'),
    ('content="CLOSE UP AICHI 30"', 'content="CLOSE UP AICHI"'),
    ("その最前線に迫る30のストーリー", "その最前線に迫るストーリー"),
    ('<span class="cred">30のストーリー</span>', '<span class="cred">ストーリー</span>'),
    ("CLOSE UP AICHI <span>30</span>", "CLOSE UP <span>AICHI</span>"),
    ('<p class="about-wrap__title__30">30</p>', '<p class="about-wrap__title__30">AICHI</p>'),
    ('<p class="top-wrap__right__flag__under">30</p>', ""),
    ("CLOSE UP AICHI 30", "CLOSE UP AICHI"),  # プライバシーポリシー本文など
    # ファビコン・OGP画像（30 の画像 → 新画像）
    ('content="' + BASE + THEME + 'img/logo30.png"', 'content="' + BASE + '/img/og.png"'),
]

def build_hero(src):
    """トップのヒーローを丸ごと作り直す（流れる英字＋“CLOSE UP”レンズ）"""
    rows = [
        ["LEADERS", "AICHI", "PASSION"],
        ["FUTURE", "CHALLENGE", "STORIES"],
        ["INNOVATION", "NAGOYA", "DREAM"],
        ["CRAFT", "HOPE", "PROFESSIONALS"],
        ["AICHI", "CLOSE UP", "NEXT"],
        ["PASSION", "VISION", "LOCAL"],
        ["TOMORROW", "SPIRIT", "CREATIVE"],
    ]
    # 流れる文字の間に企業ロゴ（カラーのまま、白いタイルとして）を混ぜる
    logos = []
    for u in re.findall(r'slider-wrap__img"[^>]*>\s*<img src="([^"]+)"', src):
        if u not in logos:
            logos.append(u)
    # 峰商店だけ元画像が黄色い正方形なので、ロゴ部分を横長に切り出した版（static/uploads/2025/10/mine-shoten-wide.png）に差し替え
    MINE_SQUARE = ("名称未設定のデザイン-2-300x300.png", "%E5%90%8D%E7%A7%B0%E6%9C%AA%E8%A8%AD%E5%AE%9A%E3%81%AE%E3%83%87%E3%82%B6%E3%82%A4%E3%83%B3-2-300x300.png")
    logos = [u.rsplit("/", 1)[0] + "/mine-shoten-wide.png" if u.endswith(MINE_SQUARE) else u for u in logos]
    def logo_html(n):
        if not logos:
            return ""
        return f'<i class="hero__logo"><img src="{logos[n % len(logos)]}" alt="" decoding="async"></i><b>✦</b>'
    def row_html(i, words):
        seq = "".join(f'<span>{w}</span><b>✦</b>' + logo_html(i * len(words) + j) for j, w in enumerate(words))
        return f'<div class="hero__row{" hero__row--rev" if i % 2 else ""}" style="--dur:{38 + i * 7}s"><div class="hero__row-track">{seq * 4}</div></div>'
    rows_html = "".join(row_html(i, w) for i, w in enumerate(rows))
    return f'''<section class="hero" id="top">
  <div class="hero__type" aria-hidden="true">
    <div class="hero__rows hero__rows--base">{rows_html}</div>
    <div class="hero__shade"></div>
    <div class="hero__lensclip"><div class="hero__rows hero__rows--lens">{rows_html}</div></div>
    <div class="hero__lens"><span class="en">CLOSE UP</span></div>
  </div>
  <div class="hero__body">
    <div class="hero__head">
      <h1 class="hero__title en" aria-label="CLOSE UP AICHI">
        <span class="hero__line"><span>CLOSE UP</span></span>
        <span class="hero__line"><span>AICHI</span></span>
      </h1>
      <p class="hero__tag"><span>愛知の夢と希望を</span><strong>育む<em>未来</em>のカギ</strong></p>
    </div>
    <p class="hero__en en">DRIVING THE FUTURE WITH AICHI'S PASSION</p>
    <a class="hero__cta en" href="{BASE}/#voice"><span>VIEW STORIES</span><i aria-hidden="true"></i></a>
  </div>
  <div class="hero__scroll en" aria-hidden="true"><span>SCROLL</span></div>
</section>'''

PAGE_CSS = {  # ページ別に残す自前CSS
    "contact": ["contact.css"],
    "privacy": ["privacy.css"],
}

def clean(src, slug):
    s = src
    # 1) header.php の二重出力を解消（2つ目の <!DOCTYPE 〜 </header> を削除）
    # 最後の </head> までを1つの head に統合し、途中に混ざった <body>〜</header> を除去
    head_end = s.rfind("</head>")
    head, body = s[:head_end], s[head_end:]
    html_open = re.search(r"<html[^>]*>", head).group(0)
    head = re.sub(r"<body[^>]*>.*?</header>", "", head, flags=re.S)
    head = re.sub(r"<!DOCTYPE[^>]*>|<html[^>]*>|</?head>", "", head)
    seen, lines = set(), []
    for line in head.split("\n"):
        key = line.strip()
        if key and key in seen and not key.startswith(("}", "{", "</", "<!--")):
            continue
        seen.add(key)
        lines.append(line)
    head = "<!DOCTYPE html>\n" + html_open + "\n<head>\n" + "\n".join(lines)

    # 2) head の不要物削除
    head = re.sub(r"<!-- All in One SEO.*?<!-- All in One SEO -->\s*", "", head, flags=re.S)
    head = re.sub(r"<link rel='dns-prefetch'[^>]*>\s*", "", head)
    head = re.sub(r'<link rel="alternate"[^>]*>\s*', "", head)
    head = re.sub(r'<link rel="https://api.w.org/"[^>]*>\s*', "", head)
    head = re.sub(r'<link rel="EditURI"[^>]*>\s*', "", head)
    head = re.sub(r"<link rel='shortlink'[^>]*>\s*", "", head)
    head = re.sub(r'<link rel="(icon|apple-touch-icon)" href="[^"]*/uploads/[^>]*>\s*', "", head)
    head = re.sub(r'<meta name="msapplication-TileImage"[^>]*>\s*', "", head)
    head = re.sub(r'<style id="(wp-img-auto-sizes-contain|wp-block-library|classic-theme-styles|global-styles)-inline-css">.*?</style>\s*', "", head, flags=re.S)
    head = re.sub(r"<link rel='stylesheet' id='contact-form-7-css'[^>]*>\s*", "", head)
    head = re.sub(r"<link rel='stylesheet' id='debug-privacy-css'[^>]*>\s*", "", head)
    head = re.sub(r'<script id="jquery-migrate-js"[^>]*></script>\s*', "", head)
    head = re.sub(r'<script[^>]*speculationrules.*?</script>\s*', "", head, flags=re.S)
    # GA4: mu-plugin の init.js をインライン化
    head = re.sub(
        r'<script id="nb-ga4-init-js"[^>]*></script>\s*(<script id="nb-ga4-gtag-js"[^>]*></script>)',
        lambda m: "<script>/* 本番ドメインのときだけ計測（プレビューのアクセスを数えない） */if(/(^|\\.)closeup-aichi\\.com$/.test(location.hostname)){var s=document.createElement('script');s.async=true;s.src='https://www.googletagmanager.com/gtag/js?id=G-H0D8MXJ85W';document.head.appendChild(s);window.dataLayer=window.dataLayer||[];window.gtag=function(){dataLayer.push(arguments);};gtag('js',new Date());gtag('config','G-H0D8MXJ85W');}</script>\n",
        head, flags=re.S)
    if slug == "privacy":
        head = head.replace("</title>", "</title>", 1)
    head = re.sub(r"[ \t]*<!--.*?-->[ \t]*\n?", "", head, flags=re.S)
    head = re.sub(r"\n\s*\n+", "\n", head)

    # 3) body の不要物削除
    body = re.sub(r'<script type="application/ld\+json".*?</script>\s*', "", body, flags=re.S)
    body = re.sub(r'<script type="speculationrules">.*?</script>\s*', "", body, flags=re.S)
    body = re.sub(r'<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>\s*', "", body)
    for sid in ["wp-hooks-js", "wp-i18n-js", "wp-i18n-js-after", "swv-js", "contact-form-7-js-translations",
                "contact-form-7-js-before", "contact-form-7-js", "google-recaptcha-js", "wp-polyfill-js",
                "wpcf7-recaptcha-js-before", "wpcf7-recaptcha-js", "theme-top-js-extra"]:
        body = re.sub(r'<script id="%s"[^>]*>.*?</script>\s*' % re.escape(sid), "", body, flags=re.S)
    if slug != "":
        # slick / top.js はトップのスライダー用。下層では不要
        body = re.sub(r'<script id="slick-js-js"[^>]*></script>\s*', "", body)
        head = re.sub(r"<link rel='stylesheet' id='slick-css-css'[^>]*>\s*", "", head)
        # top.js の .sound（動画音声）処理もトップのみ
        body = re.sub(r'<script id="theme-top-js"[^>]*></script>\s*', "", body)
    # 余分な </footer>
    body = re.sub(r"(</footer>)(\s*)</footer>", r"\1", body)
    # srcset/sizes は削除（src の1枚だけで表示）
    body = re.sub(r'\s(srcset|sizes)="[^"]*"', "", body)

    # 4) ページ別CSSの追加（privacy.css は全ページ読み込み→プライバシーのみに）
    for css in PAGE_CSS.get(slug, []):
        tag = f"<link rel='stylesheet' href='{BASE}{THEME}css/{css}' media='all' />\n"
        if css not in head:
            head = head.replace("</title>", "</title>\n" + tag, 1) if "</title>" in head else head + tag

    # 5) お問い合わせ：Contact Form 7 依存部分を外し、静的フォーム（送信停止）に
    if slug == "contact":
        body = re.sub(r'<fieldset class="hidden-fields-container">.*?</fieldset>', "", body, flags=re.S)
        body = re.sub(r'<p style="display: none !important;" class="akismet-fields-container".*?</p>', "", body, flags=re.S)
        body = re.sub(r'<div class="screen-reader-response">.*?</div>', "", body, flags=re.S)
        body = re.sub(r'<form action="[^"]*"', '<!-- TODO: 静的版のため送信先未設定（CF7 から差し替え要） -->\n<form action="#"', body)
        body = body.replace('<div class="wpcf7-response-output" aria-hidden="true"></div>', "")

    # 5.5) トップのヒーローを丸ごと差し替え
    if slug == "":
        body = re.sub(r'<section class="top" id="top">.*?</section>', lambda m: build_hero(body), body, count=1, flags=re.S)
        head += f"<link rel='stylesheet' href='{BASE}{THEME}css/hero.css' media='all' />\n"
        # ロゴスライダーは廃止（ロゴはヒーローの流れる文字に混ぜた）。slick と top.js も不要
        body = re.sub(r'\s*<section id="slider" class="slider">.*?</section>', "", body, count=1, flags=re.S)
        body = re.sub(r'<script id="(?:slick-js|theme-top)-js"[^>]*></script>\n?', "", body)
        head = re.sub(r"<link rel='stylesheet' id='slick-css-css'[^>]*>\n?", "", head)

    # 5.6) Heart FM の周波数ブロックは使わない
    if slug == "":
        # ダイヤルは不要になったので、周波数ブロックごと取り除く
        body = re.sub(r'\s*<div class="heart-wrap__fre">.*?</a>\s*</div>', "", body, count=1, flags=re.S)

    # 5.7) フッター差し替え
    FOOT = f'''<footer class="site-foot" id="footer">
  <div class="site-foot__inner">
    <a class="site-foot__logo" href="{BASE}/">
      <span class="site-foot__tag">愛知の夢と希望を育む未来のカギ</span>
      <span class="site-foot__name en">CLOSE UP <span>AICHI</span></span>
    </a>
    <a class="site-foot__heart" href="https://heartfm.jp/" target="_blank" rel="noopener"><img src="{BASE}{THEME}img/logo.png" alt="Heart FM 公式サイト"></a>
    <p class="site-foot__copy">Copyright © Heart FM. All Rights Reserved.</p>
  </div>
</footer>'''
    body = re.sub(r'<footer class="footer" id="footer">.*?</footer>', lambda m: FOOT, body, count=1, flags=re.S)

    # 6) ハンバーガーメニュー差し替え（チェックボックス式 → ボタン＋全画面メニュー）
    NAV = f'''<button class="gnav-btn" type="button" aria-expanded="false" aria-controls="gnav" aria-label="メニューを開く">
        <span class="gnav-btn__lines"><i></i><i></i></span>
        <span class="gnav-btn__label"><span>MENU</span><span>CLOSE</span></span>
      </button>
      <nav class="gnav" id="gnav" aria-hidden="true">
        <div class="gnav__bg" aria-hidden="true"><span class="gnav__bg-num en">AICHI</span></div>
        <div class="gnav__inner">
          <p class="gnav__tag">愛知の夢と希望を育む未来のカギ</p>
          <ul class="gnav__list">
            <li><a href="{BASE}/"><span class="gnav__num">01</span><span class="gnav__en en">TOP</span><span class="gnav__ja">トップ</span></a></li>
            <li><a href="{BASE}/#voice"><span class="gnav__num">02</span><span class="gnav__en en">STORIES</span><span class="gnav__ja">インタビュー</span></a></li>
            <li><a href="{BASE}/#heart"><span class="gnav__num">03</span><span class="gnav__en en">ABOUT HEART FM</span><span class="gnav__ja">ハートFMについて</span></a></li>
            <li><a href="{BASE}/contact/"><span class="gnav__num">04</span><span class="gnav__en en">CONTACT</span><span class="gnav__ja">お問い合わせ</span></a></li>
            <li><a href="{BASE}/privacy/"><span class="gnav__num">05</span><span class="gnav__en en">PRIVACY POLICY</span><span class="gnav__ja">プライバシーポリシー</span></a></li>
          </ul>
          <div class="gnav__foot">
            <a class="gnav__heart" href="https://heartfm.jp/" target="_blank" rel="noopener"><img src="{BASE}{THEME}img/logo.png" alt="Heart FM 公式サイト"></a>
          </div>
        </div>
        <div class="gnav__marquee en" aria-hidden="true"><div><span>CLOSE UP AICHI ✦ DRIVING THE FUTURE WITH AICHI'S PASSION ✦ CLOSE UP AICHI ✦ DRIVING THE FUTURE WITH AICHI'S PASSION ✦ CLOSE UP AICHI ✦ DRIVING THE FUTURE WITH AICHI'S PASSION ✦ CLOSE UP AICHI ✦ DRIVING THE FUTURE WITH AICHI'S PASSION ✦ </span><span>CLOSE UP AICHI ✦ DRIVING THE FUTURE WITH AICHI'S PASSION ✦ CLOSE UP AICHI ✦ DRIVING THE FUTURE WITH AICHI'S PASSION ✦ CLOSE UP AICHI ✦ DRIVING THE FUTURE WITH AICHI'S PASSION ✦ CLOSE UP AICHI ✦ DRIVING THE FUTURE WITH AICHI'S PASSION ✦ </span></div></div>
      </nav>'''
    body = re.sub(r'<input id="toggle".*?</nav>', lambda m: NAV, body, count=1, flags=re.S)

    # 7) 動きの追加（全ページ共通）
    head += f"<link rel='stylesheet' href='{BASE}{THEME}css/motion.css' media='all' />\n"
    head += f"<link rel='stylesheet' href='{BASE}{THEME}css/theme.css' media='all' />\n"
    head += ("<script>(function(d){d.classList.add('js-m');try{var r=matchMedia('(prefers-reduced-motion: reduce)').matches;"
             + ("if(!r&&!sessionStorage.getItem('m-opened'))d.classList.add('is-opening');" if slug == "" else "")
             + "if(!r&&sessionStorage.getItem('m-pt'))d.classList.add('is-pt');}catch(e){}})(document.documentElement);</script>\n")
    body = body.replace("</body>", f'<script src="{BASE}{THEME}js/motion.js"></script>\n</body>')

    # ファビコン差し替え（30 の画像 → 新アイコン）
    head = head.replace('<link rel="icon" href="' + BASE + THEME + 'img/logo30.png">',
                        '<link rel="icon" href="' + BASE + THEME + 'img/favicon.png" type="image/png">\n'
                        '<link rel="apple-touch-icon" href="' + BASE + THEME + 'img/apple-touch-icon.png">')
    # 整理：WP テーマ名だけの style.css、WP 用 body クラス、開発用コメントを除去
    head = re.sub(r"<link rel='stylesheet' id='theme-style-css'[^>]*>\s*", "", head)
    body = re.sub(r'<body class="[^"]*"', '<body', body, count=1)
    body = re.sub(r"<!--(?!\s*TODO).*?-->", "", body, flags=re.S)
    body = re.sub(r"\n[ \t]*\n(\s*\n)+", "\n\n", body)
    s = head + body
    s = re.sub(r'<script id="jquery-core-js"', '<script', s)
    # 6) URL 書き換え
    cur = page_out(slug)
    s = re.sub(r'((?:href|src|content|poster)=)(["\'])([^"\']+)\2',
               lambda m: m.group(1) + m.group(2) + (rewrite_url(m.group(3), cur) if m.group(1) != "content=" else m.group(3)) + m.group(2), s)
    s = re.sub(r"url\((['\"]?)(https?://closeup-aichi\.com[^)'\"]+)\1\)",
               lambda m: "url(" + m.group(1) + rewrite_url(m.group(2), cur) + m.group(1) + ")", s)
    # 8) 「30」の撤去（名称から30を外す）
    for a, b in REBRAND:
        s = s.replace(a, b)
    # 9) 軽量化（テーマと同じ）：使っていないフォントを外す・地図を JPEG に・動画は圧縮版を画面に入ってから読む
    s = s.replace("family=Bebas+Neue&family=Hina+Mincho&family=Noto+Sans+JP:wght@100..900&family=PT+Sans:ital,wght@0,400;0,700;1,400;1,700&display=swap",
                  "family=Bebas+Neue&family=Noto+Sans+JP:wght@100..900&display=swap")
    s = s.replace('img/logoarea.png" alt="heartfm">', 'img/logoarea.jpg" alt="heartfm" loading="lazy" decoding="async">')
    s = re.sub(r'<video autoplay loop muted playsinline id="bg-video">\s*<source src="[^"]*topmovie\.mp4" type="video/mp4" ?>',
               '<video loop muted playsinline preload="none" poster="img/topmovie.jpg" id="bg-video">\n                <source src="img/topmovie.mp4" type="video/mp4">', s)
    return s

for slug in slugs:
    url = BASE + "/" + (slug + "/" if slug else "")
    raw_path = os.path.join(RAW, (slug or "_top") + ".html")
    data = fetch(url).decode("utf-8")
    open(raw_path, "w").write(data)
    out = clean(data, slug)
    dst = os.path.join(OUT, page_out(slug))
    os.makedirs(os.path.dirname(dst), exist_ok=True)
    open(dst, "w").write(out)
    print("page", slug or "/")

# ---- CSS 内の url() を辿る ----
done = set()
while True:
    todo = [k for k in assets if k not in done]
    if not todo:
        break
    for loc in todo:
        done.add(loc)
        dst = os.path.join(OUT, loc)
        os.makedirs(os.path.dirname(dst), exist_ok=True)
        # CSS/JS/画像は static/ 側が正。既にあるファイルは取り直さない（手で整えた内容を守る）
        if os.path.exists(dst) and os.path.getsize(dst) > 0:
            continue
        try:
            data = fetch(assets[loc])
        except Exception as e:
            print("FAIL", assets[loc], e)
            continue
        if loc.endswith(".css"):
            css = data.decode("utf-8")
            def fix(m):
                u = m.group(2)
                if u.startswith("data:") or u.startswith("http") and not u.startswith(BASE):
                    return m.group(0)
                absu = urllib.parse.urljoin(assets[loc], u)
                return "url(" + m.group(1) + rewrite_url(absu, loc) + m.group(1) + ")"
            css = re.sub(r"url\((['\"]?)([^)'\"]+)\1\)", fix, css)
            data = css.encode("utf-8")
        open(dst, "wb").write(data)
        print("asset", loc, len(data))
print("assets:", len(assets))
