"""Import the exact ONJECASA login styles; the Laravel view uses SecureScope routes/copy."""
from pathlib import Path
from bs4 import BeautifulSoup
import shutil

root = Path(__file__).resolve().parents[1]
source = Path(r"C:\xampp\htdocs\ONJECASA")
target = root / "public/onj-login"
target.mkdir(exist_ok=True)
for name in ("bootstrap.min.css", "style.css"):
    shutil.copyfile(source / "public/assets/adminhmd/css" / name, target / name)
html = (source / "resources/views/auth/login-register.blade.php").read_text(encoding="utf-8")
css = BeautifulSoup(html, "html.parser").style.get_text()
css = css.replace("url('{{ $loginImageUrl }}') ", "")
css = css.replace("{{ $overlayRgb }}", "185,28,28").replace("{{ $loginOverlayAlpha }}", "0.72")
css = css.replace("{{ asset('assets/adminhmd/images/png/dasher-ui-bootstrap-5.jpg') }}", "../images/security-workspace.jpg")
(root / "public/css/login-reference.css").write_text("/* Original ONJECASA auth/login-register.blade.php styles. */\n" + css, encoding="utf-8")
