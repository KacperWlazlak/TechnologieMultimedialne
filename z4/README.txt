LAB 4 – Monitorowanie usług w sieciach IP (etap przygotowania)
Baza: z4, tabele users, user_avatars, goscieportalu, domeny.
Railway: Z4_DB_HOST, Z4_DB_PORT, Z4_DB_NAME, Z4_DB_USER, Z4_DB_PASSWORD.
Z4_ADMIN_ID: identyfikator zaufanego konta administratora, ustawiany ręcznie.
Bez tej zmiennej diagnostyka serwera jest niedostępna. Historia wizyt jest dostępna dla wszystkich zalogowanych użytkowników w ramach demonstracji laboratoryjnej.
Sesje wymagają HTTPS i ścieżki /z4/.
Katalog uploads musi istnieć i być zapisywalny przez PHP, z blokadą wykonywania skryptów.
Pliki awatarów mogą zniknąć po wdrożeniu bez trwałego wolumenu.
Historia wizyt zapisuje IP i parametry przeglądarki; w razie publicznego wdrożenia ustal zasady prywatności i retencji.
Monitoring usług zostanie dodany w następnym etapie.
