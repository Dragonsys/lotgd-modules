#!/usr/bin/env python3
"""Signs the compatible lists, so a Resurrection Enhanced game can trust a list it downloads from this repo.

There are two lists, one for each generation of game: compatible-modules.json for games before 2.0.0, and
compatible-modules-2.json for 2.0.0 and later. A game that turns on the compatible list update
(lotgd-resurrection-enhanced issue #20) downloads the list it reads and its .sig from master, and uses the list only
when the signature verifies against the public key it ships (PUBLIC_KEY, below). The signature is Ed25519, detached,
over a prefix followed by the list file's exact bytes; the prefix is the repo name, a space, the list's file name and a
line feed, so a signature for one list never verifies for the other. The .sig file holds the signature as standard
base64 (88 characters) and a line feed.

    python3 scripts/sign-compatible-modules.py            # write the .sig of both lists for the current lists
    python3 scripts/sign-compatible-modules.py --verify   # fail unless both .sig files verify (CI runs this)

Signing needs the secret key, which is never in this repo: the file LOTGD_MODULES_SIGNING_KEY names, else
~/.lotgd-modules-signing/compatible-list.secret (base64 of libsodium's 64-byte secret key). Without it the script
fails and writes nothing. scripts/build-compatible-modules.py calls it each time it writes the lists. Both signing and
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
# The lists this script signs, by file name; each has its own .sig beside it.
LISTS = ('compatible-modules.json', 'compatible-modules-2.json')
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


def prefix(name):
    return f'Dragonsys/lotgd-modules {name}\n'.encode()


def verifies(name, signature_text, list_bytes):
    if not SIG_TEXT.match(signature_text):
        return False
    stdin = (signature_text.strip() + '\n' + PUBLIC_KEY + '\n').encode() + base64.b64encode(prefix(name) + list_bytes)
    return php(PHP_VERIFY, stdin).returncode == 0


def key_path():
    named = os.environ.get('LOTGD_MODULES_SIGNING_KEY')
    return Path(named) if named else Path.home() / '.lotgd-modules-signing' / 'compatible-list.secret'


def sign():
    path = key_path()
    if not path.is_file():
        raise SystemExit(f'No signing key at {path} (set LOTGD_MODULES_SIGNING_KEY to its file): '
                         f'the lists are not signed, so do not commit them')
    secret = path.read_text(encoding='ascii').strip().encode()
    for name in LISTS:
        list_bytes = (ROOT / name).read_bytes()
        result = php(PHP_SIGN, secret + b'\n' + base64.b64encode(prefix(name) + list_bytes))
        signature_text = result.stdout.decode('ascii', errors='replace').strip() + '\n'
        if result.returncode != 0 or not verifies(name, signature_text, list_bytes):
            raise SystemExit(f'Signing failed, or the signature does not verify against the public key: {name}.sig '
                             f'not written. ' + result.stderr.decode(errors='replace').strip())
        (ROOT / (name + '.sig')).write_text(signature_text, encoding='ascii', newline='\n')
        print(f'Wrote {name}.sig: verifies against {PUBLIC_KEY}')


def verify():
    for name in LISTS:
        sig = ROOT / (name + '.sig')
        if not sig.is_file():
            raise SystemExit(f'{sig.name} is missing: run scripts/sign-compatible-modules.py')
        if not verifies(name, sig.read_text(encoding='ascii', errors='replace'), (ROOT / name).read_bytes()):
            raise SystemExit(f'{sig.name} does not sign {name} for {PUBLIC_KEY}: run scripts/sign-compatible-modules.py')
        print(f'{sig.name} verifies: {name} is signed')


def main():
    parser = argparse.ArgumentParser(description=__doc__.split('\n\n')[0])
    parser.add_argument('--verify', action='store_true', help='fail unless the .sig verifies against the public key')
    args = parser.parse_args()
    verify() if args.verify else sign()


if __name__ == '__main__':
    sys.exit(main())
