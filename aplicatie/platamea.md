1. Reminder pentru taxe & documente administrative

Impozit auto / locuință
Declarația unică / ANAF
Rovinietă expirată
RCA / CASCO / ITP / Pașaport


2. Reminder pentru relația cu banca / instituții

Reînnoire card expirat
Creștere dobândă fixă / expirare promoții
Refinanțare / reevaluare dosar credit

3. Reminder casnic / personal

Citire index gaz / electricitate / apă
Verificare centrală termică / aer condiționat
Revizie periodică (auto, electrocasnice, etc.)

4. Reminder pentru viața personală / sănătate

Programare medic / analize
Vaccin copil / rețetă medicală recurentă
Evenimente importante (nuntă, zi de naștere, aniversări)

5. Reminder pentru freelanceri / antreprenori

Emitere factură lunară
Reînnoire domeniu web / hosting
Deadline proiecte
Trimitere documente la contabilitate

6. Reminder pentru documente expirabile

Buletin / permis auto
Asigurări de sănătate / călătorie
Certificat energetic / carte de muncă

Reminder personalizat - unde utilizatorul isi poate personaliza reminder-ul

---

## Arhitectură propusă

1. **Frontend static**
   * `index.html` este pagina de prezentare a aplicației (marketing).
   * `pages/` conțin ecrane pentru utilizator: `login.html`, `reminders.html`, `reminder-add.html`, `settings.html` etc.
   * Interacțiunea cu datele se face prin apeluri AJAX către API-ul backend.

2. **Backend PHP/MySQL**
   * Director `backend/` conține scripturi simple (`db.php`, `reminders.php`, `auth.php` etc.).
   * Schema de date în `backend/schema.sql` creează tabelele `users` și `reminders`.
   * End‑point-uri REST: `/backend/reminders.php` (GET/POST/PUT/DELETE), `/backend/auth.php` pentru autentificare.
   * Utilizatori pot fi `individual` sau `juridical`; câmpuri specifice sunt stocate în tabelul `users`.

3. **Extensii ulterioare**
   * Notificări prin email/SMS sau push.
   * Filtrare după categorie, prioritate și tip utilizator.
   * Interfață de administrare pentru conturi corporate.

---

Acesta este punctul de plecare pentru prototip. Actualizările de HTML/CSS/JS pot fi făcute treptat, iar logica server-side va valida și persista reminderele.