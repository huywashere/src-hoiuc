"""Create the file manifest consumed by the Windows launcher."""

import hashlib
import json
import sys
from pathlib import Path


def main() -> None:
    if len(sys.argv) != 4:
        raise SystemExit("Usage: make_manifest.py GAME_DIR VERSION OUTPUT_JSON")
    game_dir = Path(sys.argv[1]).resolve()
    version = sys.argv[2]
    output = Path(sys.argv[3])
    files = []
    for path in sorted(game_dir.rglob("*")):
        if not path.is_file():
            continue
        digest = hashlib.sha256()
        with path.open("rb") as source:
            for chunk in iter(lambda: source.read(1024 * 1024), b""):
                digest.update(chunk)
        files.append({
            "path": path.relative_to(game_dir).as_posix(),
            "sha256": digest.hexdigest(),
            "size": path.stat().st_size,
        })
    output.parent.mkdir(parents=True, exist_ok=True)
    output.write_text(json.dumps({"version": version, "files": files}, ensure_ascii=False, indent=2), encoding="utf-8")
    print(f"{len(files)} files, {sum(file['size'] for file in files)} bytes")


if __name__ == "__main__":
    main()
