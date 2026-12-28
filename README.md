# IP-Symcon PopUp

Kleines IP-Symcon-Modul zur Verwaltung der Popup-Namen und Aktiv-Status für Matthias, Samuel und Bianca.

## Automatisch angelegte Variablen

| Person | String | Bool |
|---|---|---|
| Matthias | `Matthias_PushUpName` | `Matthias_PushUpAktiv` |
| Samuel | `Samuel_PushUpName` | `Samuel_PushUpAktiv` |
| Bianca | `Bianca_PushUpName` | `Bianca_PushUpAktiv` |

## Funktion

- Sobald eine String-Variable einen nicht-leeren Text enthält, wird die zugehörige Bool-Variable auf `true` gesetzt.
- Wird der String geleert oder enthält er nur Leerzeichen, wird die Bool-Variable auf `false` gesetzt.
- Die Aktualisierung erfolgt automatisch bei jeder Änderung des String-Wertes.
- Beim Übernehmen der Instanz werden die Bool-Werte direkt mit den vorhandenen Strings synchronisiert.

## Installation

1. Dieses Repository als Modulbibliothek in IP-Symcon hinzufügen.
2. Modulbibliothek aktualisieren.
3. Eine Instanz des Moduls **PopUp** anlegen.
4. Die sechs Variablen werden automatisch angelegt.

Autor: **Malle**
