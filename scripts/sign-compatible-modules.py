#!/usr/bin/env python3
"""Signs compatible-modules.json, so a Resurrection Enhanced game can trust a list it downloads from this repo.

A game that turns on the compatible list update (lotgd-resurrection-enhanced issue #20) downloads
compatible-modules.json and compatible-modules.json.sig from master, and uses the list only when the signature
verifies against the public key it ships (PUBLIC_KEY, below). The signature is Ed25519, detached, over PREFIX followed
by the list file's exact bytes; the .sig file holds it as standard base64 (88 characters) and a line feed.

    python3 scripts/sign-compatible-modules.py            # write compatible-modules.json.sig for the current list
    python3 scripts/sign-compatible-modules.py --verify   # fail unless the .sig verifies (CI runs this)

Signing needs the secret key, which is never in this repo: the file LOTGD_MODULES_SIGNING_KEY names, else
~/.lotgd-modules-signing/compatible-list.secret (base64 of libsodium's 64-byte secret key). Without it the script
fails and writes nothing. scripts/build-compatible-modules.py calls it each time it writes the list. Both signing and
verifying use PHP's sodium extension (`php` on the PATH); the key reaches PHP on its standard input, never on a
command line.
"""
import argparse
import base64
import os
from pathlib import Path
import re
import subprocess
import sys

ROOT = Path(__file__).resolve().parents[1]
LIST = ROOT / 'compatible-modules.json'
SIG = ROOT / 'compatible-modules.json.sig'
PREFIX = b'Dragonsys/lotgd-modules compatible-modules.json\n'
PUBLIC_KEY = 'DoBES9JqGFXLzCeWy717wZ7RvxsMXtD/zhgr/qccupY='
SIG_TEXT = re.compile(r'\A[A-Za-z0-9+/]{86}==\n?\Z')

# Reads "<secret key base64>\n<message base64>" on stdin, prints the signature in base64.
PHP_SIGN = r'''
[$key, $message] = explode("\n", stream_get_contents(STDIN), 2);
$key = base64_decode(trim($key), true);
if ($key === false || strlen($key) !== SODIUM_CRYPTO_SIGN_SECRETKEYBYTES) { fwrite(STDERR, "not a 64-byte secret key\n"); exit(1); }
echo base64_encode(sodium_crypto_sign_detached(base64_decode(trim($message), true), $key));
'''
# Reads "<signature base64>\n<public key base64>\n<message base64>" on stdin; exits 0 when it verifies.
PHP_VERIFY = r'''
[$sig, $public, $message] = explode("\n", stream_get_contents(STDIN), 3);
exit(sodium_crypto_sign_verify_detached(base64_decode(trim($sig), true), base64_decode(trim($message), true),
    base64_decode(trim($public), true)) ? 0 : 1);
'''


def php(code, stdin):
    try:
        return subprocess.run(['php', '-r', code], input=stdin, capture_output=True, check=False)
    except FileNotFoundError:
        raise SystemExit('php is not on the PATH: signing and verifying need PHP with the sodium extension')


def verifies(signature_text, list_bytes):
    if not SIG_TEXT.match(signature_text):
        return False
    stdin = (signature_text.strip() + '\n' + PUBLIC_KEY + '\n').encode() + base64.b64encode(PREFIX + list_bytes)
    return php(PHP_VERIFY, stdin).returncode == 0


def key_path():
    named = os.environ.get('LOTGD_MODULES_SIGNING_KEY')
    return Path(named) if named else Path.home() / '.lotgd-modules-signing' / 'compatible-list.secret'


def sign():
    path = key_path()
    if not path.is_file():
        raise SystemExit(f'No signing key at {path} (set LOTGD_MODULES_SIGNING_KEY to its file): '
                         f'{LIST.name} is not signed, so do not commit it')
    list_bytes = LIST.read_bytes()
    result = php(PHP_SIGN, path.read_text(encoding='ascii').strip().encode() + b'\n'
                 + base64.b64encode(PREFIX + list_bytes))
    signature_text = result.stdout.decode('ascii', errors='replace').strip() + '\n'
    if result.returncode != 0 or not verifies(signature_text, list_bytes):
        raise SystemExit(f'Signing failed, or the signature does not verify against the public key: {SIG.name} '
                         f'not written. ' + result.stderr.decode(errors='replace').strip())
    SIG.write_text(signature_text, encoding='ascii', newline='\n')
    print(f'Wrote {SIG.name}: verifies against {PUBLIC_KEY}')


def verify():
    if not SIG.is_file():
        raise SystemExit(f'{SIG.name} is missing: run scripts/sign-compatible-modules.py')
    if not verifies(SIG.read_text(encoding='ascii', errors='replace'), LIST.read_bytes()):
        raise SystemExit(f'{SIG.name} does not sign {LIST.name} for {PUBLIC_KEY}: run scripts/sign-compatible-modules.py')
    print(f'{SIG.name} verifies: {LIST.name} is signed')


def main():
    parser = argparse.ArgumentParser(description=__doc__.split('\n\n')[0])
    parser.add_argument('--verify', action='store_true', help='fail unless the .sig verifies against the public key')
    args = parser.parse_args()
    verify() if args.verify else sign()


if __name__ == '__main__':
    sys.exit(main())
