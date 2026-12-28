#!/usr/bin/env python3
"""Checks the converted and new modules and the docs that count them. Run by .github/workflows/check.yml on every pull
request.

Only our own work is checked: converted/ (the modules converted for Resurrection Enhanced), enhanced/ (the new modules
and clean-room rewrites made only for it) and the docs that list them. The originals in classic-lotgd/ and
improbable-island/ are kept as they were published, for an old PHP, and are not checked.

For every PHP file under converted/ and enhanced/:
- the first statement after <?php is the entry guard Resurrection requires;
- the file does not end with a closing ?> (whitespace after it would be output);
- none of the PHP removed in PHP 8 or refused by Resurrection is used: each(), create_function(), ereg*(), split(),
  mysql_*(), and no inline script, event attribute, javascript: link, style attribute, <font> or bgcolor;
- every setting and preference that getmoduleinfo() declares as a plain string has one of the types the game knows
  (see check_declarations()).

For the docs:
- each module folder in converted/ and enhanced/ has its README.md and its <module>.php, and a page in docs/modules/
  (the README.md files that sit directly in converted/ and enhanced/ describe the folder and are not modules);
- a module in enhanced/ has a name that no module in classic-lotgd/, converted/ or improbable-island/ has;
- the legend counts in docs/README.md match the table;
- the count in README.md ("N modules converted for") matches the folders in converted/;
- compatible-modules.json and compatible-modules-2.json are valid JSON, and each entry has the keys of its list's format:
  format 1 has version, commit, min_game and files; format 2 has the same, then "from", and for an enhanced version with
  a zip, "zip" followed by up to four plain-text keys (name 1-80 characters, author 1-80, category 1-60, description
  0-1000, in that order). The second list is the first with those keys added, version for version.

    python3 scripts/check-converted.py     # prints each problem; exit status 1 if there is any
"""
import json
import pathlib
import re
import sys

ROOT = pathlib.Path(__file__).resolve().parent.parent
GUARD = "if (!\\defined('RESURRECTION_ENTRY') && \\PHP_SAPI !== 'cli') { \\http_response_code(404); exit; }"

# (name, pattern) pairs; a match in code is a problem. Comments are not stripped, so keep them free of these too.
FORBIDDEN = [
    ("each()", re.compile(r"(?<![\w$>:])each\s*\(")),
    ("create_function()", re.compile(r"\bcreate_function\s*\(")),
    ("ereg*()", re.compile(r"\beregi?(?:_replace)?\s*\(")),
    ("split()", re.compile(r"(?<![\w$>:])split\s*\(")),
    ("mysql_*()", re.compile(r"\bmysql_\w+\s*\(")),
    ("<script>", re.compile(r"<script\b", re.I)),
    ("on...= event attribute", re.compile(r"<[a-z][^>]*\son[a-z]+\s*=", re.I)),
    ("javascript: link", re.compile(r"javascript:", re.I)),
    ("style attribute", re.compile(r"<[a-z][^>]*\sstyle\s*=", re.I)),
    ("<style>", re.compile(r"<style\b", re.I)),
    ("<font>", re.compile(r"<font\b", re.I)),
    ("bgcolor", re.compile(r"\bbgcolor\s*=", re.I)),
]

problems = []


def problem(where, what):
    problems.append(f"{where}: {what}")


def check_php(path):
    rel = path.relative_to(ROOT).as_posix()
    text = path.read_text(encoding="utf-8", errors="replace").replace("\r\n", "\n")
    lines = text.split("\n")
    first = next((i for i, line in enumerate(lines) if line.strip() != ""), None)
    if first is None or lines[first].strip() != "<?php":
        problem(rel, "does not start with <?php")
    else:
        nxt = next((line.strip() for line in lines[first + 1:] if line.strip() != ""), "")
        if nxt != GUARD:
            problem(rel, "the first statement is not the entry guard")
    if text.rstrip().endswith("?>"):
        problem(rel, "ends with a closing ?>")
    for n, line in enumerate(lines, 1):
        for name, rx in FORBIDDEN:
            if rx.search(line):
                problem(f"{rel}:{n}", f"uses {name}")
    check_declarations(rel, text)


# The types the game's settings form accepts after the label. This mirrors SettingDescriptor::declare() in
# lotgd-resurrection-enhanced (src/Http/SettingDescriptor.php), which splits "label,type,...|default" on every comma:
# a comma inside the label turns the next word into the type and the settings page fails with "Invalid or stale
# settings.". The 'location' type is left out on purpose: the game's form draws it but declare() rejects it.
SETTING_TYPES = {"", "text", "string", "textarea", "bool", "int", "range", "floatrange", "amount", "enum", "enumpretrans",
                 "title", "note", "viewonly", "invisible", "hidden", "bitfield", "locked"}
DECLARATION_START = re.compile(r"""["'](?:settings|prefs)[\w-]*["']\s*=>\s*array\s*\(""")
STRING_LITERAL = re.compile(r"""^\s*(?:"((?:[^"\\]|\\.)*)"|'((?:[^'\\]|\\.)*)')\s*$""", re.S)


def array_elements(text, start):
    """The top-level elements of the PHP array whose "(" ends just before start, as source text with comments removed."""
    elements, current, depth, i = [], [], 1, start
    while i < len(text):
        c = text[i]
        if c in "\"'":
            j = i + 1
            while j < len(text) and text[j] != c:
                j += 2 if text[j] == "\\" else 1
            current.append(text[i:j + 1])
            i = j + 1
            continue
        if text.startswith("//", i) or c == "#":
            i = text.find("\n", i)
            i = len(text) if i < 0 else i
            continue
        if text.startswith("/*", i):
            i = text.find("*/", i)
            i = len(text) if i < 0 else i + 2
            continue
        if c in "([":
            depth += 1
        elif c in ")]":
            depth -= 1
            if depth == 0:
                break
        if c == "," and depth == 1:
            elements.append("".join(current))
            current = []
        else:
            current.append(c)
        i += 1
    elements.append("".join(current))
    return [e.strip() for e in elements if e.strip()]


def check_declarations(rel, text):
    """Fails a literal setting or preference declaration whose type (the second comma-separated part before the "|") is
    not one the game knows. Only entries with a name ("name"=>"label,type|default") are declared by the game; titles
    have none. Values built with concatenation or a variable cannot be checked here and are skipped."""
    for m in DECLARATION_START.finditer(text):
        for element in array_elements(text, m.end()):
            pair = re.match(r"""^(?:"[^"\\]*"|'[^'\\]*')\s*=>\s*(.*)$""", element, re.S)
            literal = STRING_LITERAL.match(pair.group(1)) if pair else None
            if not literal:
                continue
            value = literal.group(1) if literal.group(1) is not None else literal.group(2)
            if "$" in value:
                continue
            parts = [p.strip() for p in value.split("|", 1)[0].split(",")]
            kind = parts[1] if len(parts) > 1 else ""
            if kind not in SETTING_TYPES:
                line = text.count("\n", 0, max(text.find(element[:60], m.end()), 0)) + 1
                problem(f"{rel}:{line}", f"setting \"{element.split('=>')[0].strip(chr(34) + chr(39) + ' ')}\" has the type "
                        f"'{kind}', which the game does not know (a comma in the label counts as the start of the type)")


def module_folders(folder):
    """The module folders in converted/ or enhanced/; a README.md or any other file beside them is not a module."""
    base = ROOT / folder
    return sorted(p.name for p in base.iterdir() if p.is_dir()) if base.is_dir() else []


def taken_names():
    """Lower-cased names of the modules in classic-lotgd/, improbable-island/ and converted/."""
    names = set()
    for folder in ("classic-lotgd", "improbable-island/modules"):
        base = ROOT / folder
        if base.is_dir():
            names.update(p.stem.lower() for p in base.iterdir() if p.suffix == ".php" or p.is_dir())
    names.update(m.lower() for m in module_folders("converted"))
    return names


def check_folder(folder):
    base = ROOT / folder
    folders = module_folders(folder)
    for m in folders:
        if not (base / m / "README.md").is_file():
            problem(f"{folder}/{m}", "has no README.md")
        if not (base / m / f"{m}.php").is_file():
            problem(f"{folder}/{m}", f"has no {m}.php")
        if not (ROOT / "docs" / "modules" / f"{m}.md").is_file():
            problem(f"{folder}/{m}", f"has no docs/modules/{m}.md")
    return folders


def check_docs():
    folders = check_folder("converted")
    taken = taken_names()
    for m in check_folder("enhanced"):
        if m.lower() in taken:
            problem(f"enhanced/{m}", "has the name of a module in classic-lotgd/, converted/ or improbable-island/")

    index = (ROOT / "docs" / "README.md").read_text(encoding="utf-8").replace("\r\n", "\n")
    for icon, label in [("📦", "Resurrection Enhanced"), ("✅", "Converted"), ("✨", "New or Rewritten"),
                        ("🚧", "Converted - Not Tested"),
                        ("➖", "Not Started"),
                        ("📋", "Planned"), ("❌", "Not Planned")]:
        rows = len(re.findall(r"^\| [^|]* \| [^|]* \| " + re.escape(icon) + r" \| \[", index, re.M))
        m = re.search(r"^- " + re.escape(icon) + r" \*\*" + re.escape(label) + r"\*\* \((\d+)\)$", index, re.M)
        if not m:
            problem("docs/README.md", f"has no legend line for {label}")
        elif int(m.group(1)) != rows:
            problem("docs/README.md", f"legend says {m.group(1)} {label}, the table has {rows}")

    readme = (ROOT / "README.md").read_text(encoding="utf-8")
    m = re.search(r"\| (\d+) modules converted for", readme)
    if not m:
        problem("README.md", "has no \"N modules converted for\" count")
    elif int(m.group(1)) != len(folders):
        problem("README.md", f"says {m.group(1)} modules converted, converted/ has {len(folders)} folders")

    lists = {}
    for name, fmt in (("compatible-modules.json", 1), ("compatible-modules-2.json", 2)):
        try:
            lists[fmt] = json.loads((ROOT / name).read_text(encoding="utf-8"))
        except (OSError, ValueError) as error:
            problem(name, f"is not valid JSON ({error})")
            continue
        check_list(name, fmt, lists[fmt])
    if len(lists) == 2:
        check_lists_agree(lists[1], lists[2])


BASE_KEYS = ["version", "commit", "min_game", "files"]
# The plain-text keys a version with a zip may carry in the second list, in order: (shortest, longest).
INFO_LIMITS = {"name": (1, 80), "author": (1, 80), "category": (1, 60), "description": (0, 1000)}


def check_list(name, fmt, data):
    """Checks the keys of every entry in a compatible list against the layout of its format."""
    if not isinstance(data, dict) or data.get("format") != fmt or not isinstance(data.get("modules"), dict):
        problem(name, f"is not a format {fmt} list")
        return
    for module, entries in data["modules"].items():
        for e in entries:
            where = f"{name} {module} {e.get('version')}"
            keys = list(e)
            if fmt == 1:
                if keys != BASE_KEYS:
                    problem(where, f"has the keys {keys}, format 1 has {BASE_KEYS}")
                continue
            if keys[:5] != BASE_KEYS + ["from"]:
                problem(where, f"has the keys {keys}, format 2 starts with {BASE_KEYS + ['from']}")
                continue
            rest = keys[5:]
            if rest[:1] == ["zip"]:
                rest = rest[1:]
                if e["from"] != "enhanced":
                    problem(where, "has a zip but does not come from enhanced")
            elif rest:
                problem(where, f"has {rest} without a zip")
                continue
            if rest != [k for k in INFO_LIMITS if k in rest]:
                problem(where, f"has the module info keys {rest}, which must be some of {list(INFO_LIMITS)} in that order")
                continue
            for key in rest:
                low, high = INFO_LIMITS[key]
                value = e[key]
                if not isinstance(value, str) or not low <= len(value) <= high:
                    problem(where, f'"{key}" must be a string of {low} to {high} characters')
                elif value != " ".join(value.split()) or "`" in value or re.search(r"<[^>]*>|[\x00-\x1f\x7f]", value):
                    problem(where, f'"{key}" is not plain text (colour code, HTML tag, control character or extra space)')


def check_lists_agree(first, second):
    """The second list names the same modules and versions as the first, with the same four base values."""
    one, two = first.get("modules", {}), second.get("modules", {})
    if set(one) != set(two):
        problem("compatible-modules-2.json", "does not list the same modules as compatible-modules.json")
    for module in sorted(set(one) & set(two)):
        left = [{k: e.get(k) for k in BASE_KEYS} for e in one[module]]
        right = [{k: e.get(k) for k in BASE_KEYS} for e in two[module]]
        if left != right:
            problem(f"compatible-modules-2.json {module}", "does not have the versions and files of compatible-modules.json")


def main():
    files = sorted(path for folder in ("converted", "enhanced") if (ROOT / folder).is_dir()
                   for path in (ROOT / folder).rglob("*.php"))
    for path in files:
        check_php(path)
    check_docs()
    for line in problems:
        print(line)
    print(f"{len(files)} converted and enhanced PHP files checked, {len(problems)} problem(s)")
    return 1 if problems else 0


if __name__ == "__main__":
    sys.exit(main())
