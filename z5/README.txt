LAB 5 – MyCloud
1. Baza z5: puste tabele users, user_avatars, goscieportalu skopiowane z z4.
2. Wykonać lab5_migracja.sql jednokrotnie w phpMyAdmin.
3. Railway: Z5_DB_HOST, Z5_DB_PORT, Z5_DB_NAME, Z5_DB_USER, Z5_DB_PASSWORD.
4. Volume /var/lib/mycloud; proces www-data musi mieć prawo zapisu. Sesja wymaga HTTPS i ścieżki /z5/.
5. Wejście /z5/index.php. Zarejestruj dwa różne konta.
6. Foldery tylko jeden poziom. Przed usunięciem folderu usuń pliki. Duplikaty nazw nie nadpisują plików.
7. Pliki i awatary poza katalogiem WWW, pobieranie przez PHP z kontrolą sesji. Dowolny format pliku; rozmiar ograniczony konfiguracją serwera (256 MB według Dockerfile) i dostępną przestrzenią. Data na liście to czas modyfikacji, nie gwarantowana data utworzenia.
8. Logi wizyt oraz pomyślnych i błędnych logowań dostępne dla zalogowanych w celach dydaktycznych. Bez zapisywania haseł w logach.
9. Opcjonalne: przełącznik lista/multimedia. Nie zaimplementowano blokady konta, udostępniania, katalogów wielopoziomowych ani aplikacji desktopowej.
10. Test: rejestracja i awatar; PDF upload/download, MP3/MP4/zdjęcie, folder, usuwanie, izolacja kont i historia logowań. Nie używać prywatnych danych.
