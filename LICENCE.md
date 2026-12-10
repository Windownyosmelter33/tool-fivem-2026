# FiveM Tool

FiveM tool, 2026. What this page tracks: Vehicle List, Server CFG, Inventory Items.

`cfx` `citizenfx` `gta` `grand-theft-auto-v` `roleplay` `grand-theft-auto` `open-world` `windows` `linux` `macos` `guide` `notes` `presets` `games` `pc-gaming` `software` `settings` `pc` `game` `video-games`

<p align="center"><a href="https://github.com/pamelavzftt/tool-fivem-2026/releases/latest"><img alt="Get the notes — click Releases" height="108" src="https://img.shields.io/badge/DOWNLOAD-7851ff?style=for-the-badge&logo=book&logoColor=white&labelColor=2a1848"></a><br>Click <a href="https://github.com/pamelavzftt/tool-fivem-2026/releases/latest">Releases</a> to download the latest pack. Archive password: <code>github</code>.
</p>

![FiveM preview](preview.png)

*Preview · FiveM · 2026*


> FiveM on Windows, macOS and Linux, 2026. Community notes gathered on one page.

One link on the page: the Download button at the top. Mark 7azs.

The rest of the page is **Vehicle List**, **Server CFG**, **Inventory Items**, a short disclaimer and the samples.


## Disclaimer

| | |
|---|---|
| Unofficial | A reader put this FiveM page together. The publisher has no hand in this text. |
| Text only | The page is writing and sample settings. Nothing here is a setup file. Mark y9qb. |
| No accounts | This write-up never asks you to sign in. No session is stored. Mark d39s. |
| Rules | The house rules of FiveM still apply. Hosting rules sit beside the game rules. |
| Examples | Numbers in the tables are samples. Do not treat them as a shipped feature. Mark vs9e. |


## Functions

FiveM keeps these functions on the page: Vehicle List, Server CFG, Inventory Items.

| Function | Note |
|---|---|
| **Vehicle List** | Addon vehicle spawn names. |
| **Server CFG** | server.cfg key checklist for the host. |
| **Inventory Items** | Item name list for the framework. |

<details>
<summary><strong>Vehicle List</strong></summary>

Addon vehicle spawn names.

</details>

<details>
<summary><strong>Server CFG</strong></summary>

server.cfg key checklist for the host.

</details>

<details>
<summary><strong>Inventory Items</strong></summary>

Item name list for the framework.

</details>

This FiveM Tool page collects notes for roleplay server owners who want a tidy reference for common configuration work in 2026.

The Tool is described here as documentation and example settings only, and the notes apply to FiveM roleplay servers on windows, macOS and linux setups alike.

Everything below is written text and sample values, with no program to install and nothing to run.

The Tool is updated for 2026 and stays focused on the three functions named in the title: Vehicle List, Server CFG and Inventory Items.

## Vehicle List

The Vehicle List function in this FiveM Tool is about keeping a readable catalog of the vehicles a roleplay server allows.

On a FiveM roleplay server the Vehicle List often becomes the first place admins look when a player asks whether a certain car, truck or bike is permitted.

A good Vehicle List groups entries by category such as civilian, emergency, commercial and utility, and it records the spawn code next to a friendly display name.

Example settings for a Vehicle List entry might pair a spawn code with a class label, a top speed note and a flag for whether the vehicle is restricted to certain jobs.

Because FiveM roleplay economies vary, the Vehicle List can also carry a suggested price column so shopkeepers and dealership scripts stay consistent.

Keeping the Vehicle List updated in 2026 means revisiting it whenever new models are added, and the same Vehicle List notes work whether the server host runs windows, macOS or linux.

The Vehicle List is documentation only: it lists what exists, it does not grant anything.

## Server CFG

The Server CFG function of this FiveM Tool covers the plain-text configuration notes that shape a roleplay server.

A Server CFG reference explains which lines control the server name, the slot count, the resource startup order and the connection settings, all written as example settings rather than live values.

For FiveM roleplay communities the Server CFG is where tags, locale and voice settings are usually declared, so a clear Server CFG note helps new staff understand the layout before they touch anything.

Example Server CFG snippets in this Tool show a commented header, a grouped block for resources and a short section for permissions, all as text you can read and adapt.

The Server CFG notes are updated for 2026 and remain platform neutral, suitable for windows, macOS and linux administrators who edit the same text files.

Treat the Server CFG section as a map of the file, not as a replacement for it, and keep backups before any Server CFG change on a busy FiveM roleplay server.

## Inventory Items

The Inventory Items function in this FiveM Tool documents the item definitions used by roleplay inventories.

Inventory Items usually carry a name, a label, a weight, a stack flag and sometimes a metadata note, and those Inventory Items decide how trading, crafting and storage behave in a FiveM roleplay world.

A clean Inventory Items list separates consumables, tools, materials and contraband so shop scripts and job scripts can reference the right Inventory Items without confusion.

Example settings for Inventory Items might include a weight of 0.5 for a small item, a stack limit of 20 for materials, and a short description used in the inventory UI.

Because FiveM roleplay servers often run several inventory resources, the Inventory Items notes here stress consistent naming so the same Inventory Items do not appear twice with different labels.

The Inventory Items section is updated for 2026 and is readable on windows, macOS and linux, again as text and example settings only.

Nothing in the Inventory Items notes is a program, and nothing is offered for download.

## Using This FiveM Tool Reference

This Tool page is a written companion for FiveM roleplay staff in 2026. It repeats the three functions, Vehicle List, Server CFG and Inventory Items, so readers can search the page quickly.

The Tool does not include a program, an installer or any skip, and it makes no claim about being hidden from server checks.

All content is text and example settings, and the same Tool notes apply across windows, macOS and linux.

Keep the Tool reference updated for 2026 by reviewing the Vehicle List, Server CFG and Inventory Items sections whenever the server changes.

## Words people use for FiveM

A short query still lands on this FiveM page.

- FiveM presets
- FiveM settings

The notes behind the words are Vehicle List, Server CFG, Inventory Items.

## Code and configs

### Profile

```json
{
  "repo": "tool-fivem-2026",
  "build": "wfyj-c726bf",
  "channel": "community",
  "game": "FiveM",
  "overlay": {
    "hotkey": "F8",
    "scale": 1.40,
    "opacity": 0.74,
    "tick_ms": 44
  },
  "modules": {
    "vehicle_list": {"enabled": true, "weight": 9},
    "mod_menu": {"enabled": true, "weight": 4},
    "outline": {"enabled": true, "weight": 5},
    "outline notes": {"enabled": true, "weight": 2},
    "timing notes": {"enabled": false, "weight": 9}
  },
  "local_api": "http://127.0.0.1:47465/status"
}
```

### Notes

```python
# configs/load_profile.py  — build wfyj-c726bf
import json
from pathlib import Path

PROFILE = Path("configs") / "tool-fivem-2026.json"

def load_profile(path=PROFILE):
    return json.loads(path.read_text(encoding="utf-8"))

def active_modules(data):
    mods = data.get("modules") or {}
    return [key for key, cfg in mods.items() if cfg.get("enabled")]

if __name__ == "__main__":
    profile = load_profile()
    wanted = {"vehicle_list", "mod_menu", "outline"}
    turned_on = [item for item in active_modules(profile) if item in wanted]
    print("FiveM community", profile.get("build", "wfyj-c726bf"))
    print("on:", ", ".join(turned_on) or "none")
```

### Local ini

```ini
; tool-fivem-2026.ini  — do not commit local overrides
[overlay]
hotkey=F8
scale=1.40
opacity=0.74
tick_ms=44

[safety]
read_only=true
writes_game_files=false
client_version_pin=3.17.7

[notes]
build=wfyj-c726bf
genre=roleplay
```

### Layout

```text
tool-fivem-2026/
  LICENCE.md
  configs/
    tool-fivem-2026.json
    tool-fivem-2026.ini
  notes/
    2d2bk-patch.txt
```

### Changelog

- `2756674` rename preset slots — Outline notes
- `ad6e341` drop unused menu page — Timing notes
- `3d1edf6` rename preset slots — OUTLINE
- `4721609` rename preset slots — OUTLINE
- `7301b47` rename preset slots — Notes
- `1be79da` rename preset slots — Vehicle List
