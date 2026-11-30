LAB 4 – Monitorowanie usług w sieciach IP
1. Rozpakuj paczkę do istniejącego z4. Nie usuwaj uploads ani pozostałych plików.
2. W phpMyAdmin w bazie z4 wykonaj raz lab4_migracja.sql. Następnie git add z4, git commit, git push.
3. Zaloguj się. Monitoring: dodaj host i port własnej/autoryzowanej usługi; example.invalid:80 do błędu DNS. Możesz użyć test.php (example.com:443). Nie testuj hostów instytucji państwowych i usług bez zgody.
4. Zwykłe konto widzi i usuwa tylko własne usługi; historia wizyt nadal jest dostępna po zalogowaniu.
5. Admin: zarejestruj konto admin z własnym bezpiecznym hasłem. SELECT id FROM users WHERE username='admin'; ustaw w Railway w aplikacji Z4_ADMIN_ID na uzyskany numer i wdroż. Nie używaj admin/admin na publicznym Railway. Widok wszystkich usług jest w admin.php. Administrator dodaje i usuwa swoje usługi tak samo jak zwykły użytkownik.
6. Pracownik: zarejestruj drugie konto i wykonaj UPDATE users SET worker=1 WHERE username='nazwa_pracownika'; w staff.php administrator wybiera login pracownika (brak pola nazwisko w istniejącej bazie). Usługa trafia do jego puli.
7. Status TCP jest odświeżany co 10 sekund (AJAX; bez JS meta refresh). Sprawdzane są tylko usługi na aktualnie otwartej stronie. Licznik łącznego czasu to przybliżenie (total_errors*10). Awaria >20 s pulsuje, >40 s odtwarza MP3; przeglądarka może wymagać kliknięcia aktywacji audio.
8. IPv4 publiczne, maks. 10 usług na konto; prywatne adresy i hosty gov/mil są blokowane. Porty 1–65535. Monitoring nie jest usługą w tle. Status OK nie oznacza poprawnej strony HTTP.
9. Punkt 15d: jeśli masz własną subdomenę, wykonaj ręcznie eksperyment z index.html według instrukcji. Samo usunięcie pliku zwykle nie zamyka portu TCP.
