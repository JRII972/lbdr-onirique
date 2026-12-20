from pathlib import Path
import hashlib
import io
import re
import shutil
import subprocess
import tempfile
import urllib.request
from zipfile import ZIP_DEFLATED, ZipFile

theme = Path(__file__).resolve().parent.parent
destination = theme / "dist" / "lbdr-onirique.zip"
destination.parent.mkdir(exist_ok=True)
version = re.search(r"^Version:\s*(\d+\.\d+\.\d+)\s*$", (theme / "style.css").read_text(), re.M).group(1)
release = destination.with_name(f"lbdr-onirique-{version}.zip")

# Même version de Plugin Update Checker que CROM Link, avec ses dépendances.
puc_commit = "a2db6871deec989a74e1f90fafc6d58ae526a879"
puc_sha256 = "65b3604b1ac859dd97fb311d1ee91139bab37abcae8d26c790fb1cc2c5d34241"
with urllib.request.urlopen(f"https://codeload.github.com/YahnisElsts/plugin-update-checker/zip/{puc_commit}", timeout=30) as response:
    puc_data = response.read()
if hashlib.sha256(puc_data).hexdigest() != puc_sha256:
    raise RuntimeError("Empreinte de Plugin Update Checker incorrecte")

runtime = [theme / name for name in ("style.css", "theme.json", "functions.php", "screenshot.png")]
runtime += [path for folder in ("templates", "parts", "patterns", "inc", "assets/media")
            for path in (theme / folder).glob("*") if path.is_file()]
runtime += [theme / "assets" / "fonts" / (name + suffix)
            for name in ("jost", "marcellus") for suffix in (".woff2", ".LICENSE")]
runtime += [theme / "assets" / name for name in ("theme.css", "navigation.js", "edition.js", "edition.css")]

with tempfile.TemporaryDirectory(prefix="lbdr-onirique-release-") as workspace:
    workspace = Path(workspace)
    package = workspace / release.name
    with ZipFile(package, "w", compression=ZIP_DEFLATED) as archive, ZipFile(io.BytesIO(puc_data)) as puc:
        for path in sorted(runtime):
            archive.write(path, "lbdr-onirique/" + path.relative_to(theme).as_posix())
        for entry in puc.infolist():
            relative = entry.filename.split("/", 1)[-1]
            if not entry.is_dir() and (relative.split("/", 1)[0] in ("Puc", "css", "js", "languages", "vendor")
                                        or relative in ("plugin-update-checker.php", "load-v5p6.php", "license.txt", "README.md")):
                archive.writestr("lbdr-onirique/plugin-update-checker/" + relative, puc.read(entry))
    with ZipFile(package) as archive:
        if archive.testzip() is not None:
            raise RuntimeError("Archive ZIP corrompue")
        archive.extractall(workspace / "verified")
    subprocess.run(["php", str(theme / "tools/update-checker-test.php"), str(workspace / "verified/lbdr-onirique")], check=True)
    shutil.copyfile(package, release)
    shutil.copyfile(package, destination)

print(release)
print(destination)
