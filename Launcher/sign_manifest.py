"""Sign a launcher manifest with the release private key."""

import base64
import sys
from pathlib import Path

from cryptography.hazmat.primitives import hashes, serialization
from cryptography.hazmat.primitives.asymmetric import padding


def main() -> None:
    if len(sys.argv) != 4:
        raise SystemExit("Usage: sign_manifest.py MANIFEST_JSON PRIVATE_KEY_PEM OUTPUT_SIG")
    manifest = Path(sys.argv[1]).read_bytes()
    private_key = serialization.load_pem_private_key(Path(sys.argv[2]).read_bytes(), password=None)
    signature = private_key.sign(manifest, padding.PSS(mgf=padding.MGF1(hashes.SHA256()), salt_length=hashes.SHA256().digest_size), hashes.SHA256())
    Path(sys.argv[3]).write_text(base64.b64encode(signature).decode("ascii"), encoding="ascii")
    print("Manifest signed")


if __name__ == "__main__":
    main()
