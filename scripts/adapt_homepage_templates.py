"""One-time import of the user-supplied local templates; keeps their original structure."""
from pathlib import Path
import re
import shutil
from bs4 import BeautifulSoup
import tinycss2

root = Path(__file__).resolve().parents[1]
admin = Path(r"C:\Users\user\Desktop\themes\adminhmd-1.0.0")
source = Path(r"C:\Users\user\aigocy-replica")

# Isolate the supplied Bootstrap/adminHMD styles from the existing application shell.
def scope(css):
    output = []
    for rule in tinycss2.parse_stylesheet(css, skip_whitespace=True):
        if rule.type == "qualified-rule":
            selector = tinycss2.serialize(rule.prelude).strip()
            selectors = []
            for item in selector.split(","):
                item = item.strip()
                if item in (":root", "html", "body"):
                    selectors.append(".homepage-editor-page")
                else:
                    selectors.append(".homepage-editor-page " + item)
            output.append(",".join(selectors) + "{" + tinycss2.serialize(rule.content) + "}")
        elif rule.type == "at-rule":
            if rule.content and rule.lower_at_keyword in ("media", "supports", "layer"):
                output.append("@" + rule.at_keyword + " " + tinycss2.serialize(rule.prelude) + "{" + scope(tinycss2.serialize(rule.content)) + "}")
            else:
                output.append(tinycss2.serialize([rule]))
    return "\n".join(output)

css = "\n".join(scope((admin / "assets/css" / name).read_text(encoding="utf-8")) for name in ("bootstrap.min.css", "style.css"))
(root / "public/css/homepage-editor-vendor.css").write_text("/* Scoped from the supplied adminHMD 1.0.0 template. */\n" + css, encoding="utf-8")
shutil.copytree(admin / "assets/vendors/bootstrap-icons", root / "public/adminhmd/assets/vendors/bootstrap-icons", dirs_exist_ok=True)

soup = BeautifulSoup((source / "index.html").read_text(encoding="utf-8"), "html.parser")
def copy(key):
    return "{{ $homepage->copy('" + key + "') }}"
def text(node, value):
    node.clear()
    node.append(value)
def settext(section, selector, key):
    text(section.select_one(selector), copy(key))
def route(name):
    return "{{ route('" + name + "') }}"
def asset(path):
    return "{{ asset('aigocy/" + path + "') }}"

header = soup.select_one("header.tf-header")
logo = header.select_one(".logo-site")
logo.clear()
logo.append(BeautifulSoup('<span class="scope-brand-mark" aria-hidden="true">S</span><span>SecureScope</span>', "html.parser"))
logo["href"] = route("home")
nav = header.select_one(".nav-menu-main")
nav.clear()
for label, anchor in [("Home","top"),("About","about"),("Features","features"),("Workflow","workflow"),("FAQs","faqs")]:
    nav.append(BeautifulSoup(f'<li class="menu-item"><a href="#{anchor}" class="item-link link1">{label}</a></li>', "html.parser"))
desktop_cta = header.select_one(".tf-btn.d-lg-flex")
if desktop_cta:
    text(desktop_cta, copy("primary_cta"))
    desktop_cta["href"] = "{{ auth()->check() ? route('scans.create') : route('register') }}"
mobile = header.select_one(".open-mb-menu")
if mobile:
    mobile.name = "button"
    mobile.attrs = {"class": ["tf-btn","d-lg-none","d-flex","scope-menu-toggle"], "type":"button", "aria-controls":"scope-mobile-nav", "aria-expanded":"false", "aria-label":"Open navigation"}
    text(mobile, "☰")
mobile_nav = BeautifulSoup('<nav id="scope-mobile-nav" class="scope-mobile-nav" aria-label="Mobile navigation" hidden></nav>',"html.parser").nav
for label, anchor in [("Home","top"),("About","about"),("Features","features"),("Workflow","workflow"),("FAQs","faqs")]:
    mobile_nav.append(BeautifulSoup(f'<a href="#{anchor}">{label}</a>',"html.parser"))
mobile_nav.append(BeautifulSoup('<a href="' + route("login") + '">Sign in</a>',"html.parser"))
header.append(mobile_nav)

hero = soup.select_one(".section-hero")
hero["id"] = "top"
# Keep source SVG, title ornament, gradients and layout.
sub = hero.select_one(".sub")
for child in list(sub.children):
    if isinstance(child, str): child.extract()
sub.append(copy("eyebrow"))
settext(hero, ".title1", "hero_title")
settext(hero, ".title2 > span", "hero_accent")
settext(hero, "p.text", "hero_body")
buttons = hero.select(".bot-btns a")
for button, key, href in zip(buttons, ["primary_cta","secondary_cta"], ["{{ auth()->check() ? route('scans.create') : route('register') }}","#about"]):
    text(button, copy(key))
    button["href"] = href
hero.select_one(".scroll-more")["href"] = "#about"

about = soup.select_one(".section-about-us")
settext(about, ".heading-sub", "about_eyebrow")
settext(about, ".heading-title", "about_title")
settext(about, ".col-left .sub", "about_status")
settext(about, ".col-left .title", "about_card_title")
settext(about, ".col-left .tf-btn", "primary_cta")
about.select_one(".col-left .tf-btn")["href"] = "{{ auth()->check() ? route('scans.create') : route('register') }}"
settext(about, ".review-box .desc", "about_body")
review_row = about.select_one(".review-box .d-flex.justify-content-between")
review_row.clear()
review_row.append(BeautifulSoup('<div class="scope-review-label"><span class="scope-brand-mark">S</span> SecureScope <span class="text-secondary">PHP source analysis</span></div>',"html.parser"))
settext(about, ".box-quotes .desc", "about_note")
settext(about, ".box-quotes .name", "about_eyebrow")
text(about.select_one(".box-quotes .cite .sub"), "SecureScope")
about.select_one(".box-quotes .image img")["src"] = "{{ $homepage->hero_image ?: asset('images/security-workspace.jpg') }}"
about.select_one(".box-quotes .image img")["alt"] = "Code review workspace"

features = soup.select_one(".section-benefits")
features["id"] = "features"
settext(features, ".heading-sub", "features_label")
settext(features, ".heading-title", "features_heading")
# Retain the source benefits cards, imagery, spacing and hover treatment.
cards = features.select(".benefits-box")
if not cards:
    cards = features.select(".benefits-item")
if not cards:
    # Discover wrappers via the source image rather than inventing layout.
    cards = [img.find_parent(class_=re.compile("benefit")) for img in features.select("img")]
cards = [c for c in cards if c]
for i, card in enumerate(cards):
    if i >= 4:
        parent = card.parent
        (parent if "col-" in " ".join(parent.get("class", [])) else card).decompose()
        continue
    key = ("one", "two", "three", "four")[i]
    title = card.select_one(".title")
    desc = card.select_one(".text") or card.select_one("p")
    if title: text(title, copy(f"feature_{key}_title"))
    if desc: text(desc, copy(f"feature_{key}_body"))
for label, node in zip(["Investigate", "Review", "Resolve", "Rescan"], features.select(".progress-text")):
    for child in list(node.children):
        if isinstance(child, str): child.extract()
    node.append(label)

workflow = soup.select_one(".section-process")
workflow["id"] = "workflow"
settext(workflow, ".heading-sub", "workflow_label")
settext(workflow, ".heading-title", "workflow_heading")
for i, card in enumerate(workflow.select(".process-card")):
    key = ("one", "two", "three")[i]
    settext(card, ".title", f"step_{key}_title")
    settext(card, ".text", f"step_{key}_body")
    text(card.select_one(".time"), f"STEP 0{i+1}")
for selector, label in [(".nav-prev-swiper","Previous step"),(".nav-next-swiper","Next step")]:
    button = workflow.select_one(selector)
    button.name = "button"
    button["type"] = "button"
    button["aria-label"] = label

faq = soup.select_one(".section-faqs")
faq["id"] = "faqs"
settext(faq, ".heading-sub", "faq_label")
settext(faq, ".heading-title", "faq_heading")
for key, item in zip(("one","two","three","four"), faq.select(".accordion-asked-item")):
    button = item.select_one("button")
    for child in list(button.children):
        if isinstance(child, str): child.extract()
    button.insert(0, copy(f"faq_{key}_question"))
    settext(item, ".accordion-body", f"faq_{key}_answer")

footer = soup.select_one("footer")
if not footer:
    footer = soup.select_one(".footer")
footer["id"] = "contact"
# Source footer proportions, without agency branding, invented social accounts or dead routes.
for image in footer.select("img"):
    if "logo" in image.get("src",""):
        replacement = soup.new_tag("span")
        replacement["class"] = ["scope-footer-wordmark" if image.find_parent(class_="footer-image") else "scope-footer-brand"]
        replacement.string = "SecureScope"
        image.replace_with(replacement)
for selector, key in [(".title","footer_heading"),(".text","footer_body")]:
    node = footer.select_one(selector)
    if node: text(node, copy(key))
for social in footer.select(".tf-social"):
    social.decompose()
for a in footer.select("a"):
    label = a.get_text(" ",strip=True).lower()
    a["href"] = "#top" if "top" in label else route("login")
    if any(s in label for s in ["privacy","terms","contact","instagram","twitter","linkedin","facebook"]):
        a.decompose()
for node in footer.find_all(string=re.compile("Aigocy|©|All Rights Reserved")):
    node.replace_with("© {{ date('Y') }} SecureScope")
footer.select_one(".footer-logo")["href"] = route("home")
footer.select_one(".footer-links").clear()
for label, anchor in [("About", "about"), ("Features", "features"), ("FAQs", "faqs")]:
    footer.select_one(".footer-links").append(BeautifulSoup(f'<li><a class="fw-semibold link-underline link1" href="#{anchor}">{label}</a></li>', "html.parser"))
for social in footer.select(".tf-social-1"):
    social.decompose()

parts = [header,hero,about,features,workflow,faq,footer]
html = "\n".join(str(p) for p in parts)
html = re.sub(r'(src|href)="assets/([^"]+)"', lambda m:m.group(1)+'="'+asset("assets/"+m.group(2))+'"', html)
# Blade syntax must not be HTML-escaped by the parser.
html = html.replace("-&gt;", "->")
html = html.replace("&amp;", "&")
html = html.replace('<div class="hero-image"></div>', """<div class="hero-image" @if($homepage->hero_background_path) style="background-image:url('{{ asset('storage/'.$homepage->hero_background_path) }}')" @endif></div>""")
default_logo = '<span aria-hidden="true" class="scope-brand-mark">S</span><span>SecureScope</span>'
html = html.replace(default_logo, """<img class="scope-navbar-logo" src="{{ $siteLogoUrl ?: asset('images/favicon.svg') }}" alt=""><span>SecureScope</span>""")
html = html.replace('<span class="scope-footer-brand">SecureScope</span>', """@if($siteLogoUrl)<img class="scope-custom-logo" src="{{ $siteLogoUrl }}" alt="SecureScope">@else<span class="scope-footer-brand">SecureScope</span>@endif""")
out = "@extends('layouts.homepage')\n@section('title', 'SecureScope — PHP security analysis')\n@section('content')\n<main id=\"wrapper\">\n" + html + "\n</main>\n@endsection\n"
(root / "resources/views/welcome.blade.php").write_text(out,encoding="utf-8")
print("Imported original Aigocy sections and scoped adminHMD styles. Benefits cards:",len(cards))
