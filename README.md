# WhatsApp Button — wtyczka WordPress

Plugin do CMS **WordPress**, który wyświetla w prawym dolnym rogu strony ikonkę WhatsApp do kontaktu przez wiadomość WhatsApp.

[![WordPress](https://img.shields.io/badge/WordPress-6.0%2B-blue.svg)](https://wordpress.org)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-green.svg)](https://php.net)
[![License](https://img.shields.io/badge/License-GPL--3.0--or--later-yellow.svg)](LICENSE)

## Opis

Lekka, w pełni konfigurowalna wtyczka dodaje pływający przycisk WhatsApp na froncie witryny. Po kliknięciu otwiera czat w aplikacji lub w przeglądarce (`wa.me`) z opcjonalnie wstępnie wypełnioną wiadomością.

Konfiguracja odbywa się w Kokpicie WordPressa: **Ustawienia → Przycisk WhatsApp**.

## Funkcje

- Pływający przycisk w prawym dolnym rogu (responsywny: desktop i mobile)
- Panel administracyjny z polami: status, numer telefonu, domyślna wiadomość
- Dostosowanie wyglądu: rozmiar, kolory, offsety, z-index
- Wykluczanie wybranych stron po ID
- Bezpieczne kodowanie treści wiadomości (`rawurlencode`)
- Zero zależności JavaScript na froncie (czysty CSS + SVG)
- Tłumaczenie polskie (i18n)

## Wymagania

- WordPress 6.0+
- PHP 7.4+

## Instalacja

### Opcja 1: Ręczna (zalecana na start)

1. Pobierz lub sklonuj to repozytorium.
2. Skopiuj folder `wordpress/whatsapp-button` do:

```text
wp-content/plugins/whatsapp-button
```

3. W Kokpicie przejdź do **Wtyczki** i aktywuj **WhatsApp Button**.
4. Otwórz **Ustawienia → Przycisk WhatsApp** i uzupełnij numer telefonu.

### Opcja 2: ZIP

1. Użyj gotowego archiwum `wordpress/whatsapp-button.zip` albo spakuj katalog `wordpress/whatsapp-button`.
2. W Kokpicie: **Wtyczki → Dodaj nową → Wyślij wtyczkę**.
3. Zainstaluj i aktywuj.

### Opcja 3: Git (środowisko deweloperskie)

```bash
cd wp-content/plugins
git clone https://github.com/<twoj-user>/wordpress-plugin-whatsapp.git whatsapp-button-repo
ln -s "$(pwd)/whatsapp-button-repo/wordpress/whatsapp-button" whatsapp-button
```

## Konfiguracja

| Pole | Opis |
| --- | --- |
| Status wtyczki | Włącza / wyłącza przycisk na froncie |
| Numer telefonu | Cyfry z kierunkowym kraju, bez `+` (np. `48123456789`) |
| Domyślna wiadomość | Tekst wstępnie wpisywany w WhatsApp |
| Rozmiar / kolory | Wygląd przycisku i ikony |
| Offset od dołu / prawej | Pozycja względem rogu ekranu (osobno desktop i mobile) |
| Wykluczone ID stron | Lista ID stron/wpisów, na których przycisk jest ukryty |

Jeśli przycisk nachodzi na „scroll to top” motywu (ciemny kwadrat ze strzałką w górę), zwiększ **offset od dołu** (np. `80–100`).

## Struktura repozytorium

```text
wordpress-plugin-whatsapp/
├── README.md
├── LICENSE
├── wordpress/
│   ├── whatsapp-button.zip          # paczka do instalacji w WP
│   └── whatsapp-button/             # kod wtyczki
│       ├── whatsapp-button.php
│       ├── uninstall.php
│       ├── includes/
│       ├── admin/
│       ├── public/
│       ├── assets/
│       └── languages/
└── ...
```

## Autor

**PB MEDIA Studio**

- Strona: [https://pbmediaonline.pl](https://pbmediaonline.pl)
- E-mail: biuro@pbmediaonline.pl

## Licencja

Ten projekt (całe repozytorium **wordpress-plugin-whatsapp** oraz wtyczka) jest udostępniany na licencji **GPL-3.0-or-later** (GNU General Public License v3 lub nowsza). Szczegóły w pliku [LICENSE](LICENSE).
