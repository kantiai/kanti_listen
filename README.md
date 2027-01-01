# Your pages can speak. No API key, no monthly fee.

![A Drupal page with the Listen button, and what the visitor hears](preview.png)

Add one block, and a Listen button reads the page aloud in your visitor's browser.

**[Hear the voice first](https://kantiai.com/?utm_source=drupal&utm_medium=listing)**: type any sentence and listen.

## Start

1. Download `kanti_listen-1.0.5.zip` from the [latest release](https://github.com/kantiai/kanti_listen/releases/latest) and unpack it in `web/modules/contrib`.
2. Open **Extend** and turn on **Kanti Listen**, or run `drush en kanti_listen`.
3. Open **Structure, Block layout** and place **Listen button (Kanti)** in the Content region.

## Why this one

- The voice and its engine are one file of 308 KB on your own site. It loads only when somebody presses the button.
- Your server does no work and stores no audio files. Your text goes to nobody.
- Listeners can pause, continue and stop, also with the keyboard. Screen readers are told what happens.
- Menus, forms and code are left out.
- You choose the words on the button and the part of the page that is read.

Drupal 10.3 or newer, 11 and 12. English, one voice.

## How it is tested

Every change is installed in the real Drupal 10, 11 and 12 and pressed in Chromium and Firefox: [test/in_browser.py](test/in_browser.py).

## Licence

The module is GPL-2.0-or-later. Kanti AI also offers the copy of the Kanti Tiny engine and voice in this package under the GPL, version 2 or later, and Apache-2.0 stays valid beside it (`NOTICE`, `LICENSE-VOICE`). `source` has the source of the voice files. The notice of the dictionary is in `CMUDICT-LICENSE`. Made by [Kanti AI](https://kantiai.com/?utm_source=drupal&utm_medium=listing).
