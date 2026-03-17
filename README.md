# 🏆 Platformă Management Ligi Studențești (România)

O aplicație web creată pentru a centraliza și gestiona activitățile, membrii și evenimentele ligilor studențești din România. Proiectul oferă o interfață intuitivă pentru administratori și o experiență fluidă pentru utilizatori.

---

## 🚀 Funcționalități Principale

* **Sistem de Autentificare:** Login/Logout securizat pentru membri și administratori.
* **Gestiune Membri:** Administrarea bazei de date a studenților înscriși.
* **API Integrat:** Endpoint-uri pentru comunicarea între frontend și backend.
* **Bază de Date SQL:** Structură optimizată pentru stocarea ligilor, competițiilor și datelor de contact.
* **Interfață Adaptivă:** Design curat realizat cu CSS și JavaScript pentru o navigare ușoară.

## 📂 Structura Proiectului

| Fișier/Director | Descriere |
| :--- | :--- |
| `/api` | Conține logica pentru cererile externe și procesarea datelor. |
| `/images` | Resurse vizuale și elemente de branding. |
| `connect.php` | Configurarea conexiunii la baza de date MySQL. |
| `functions.php` | Funcții helper reutilizabile în întreaga platformă. |
| `index.php` | Pagina principală a aplicației. |
| `script07.sql` | Schema bazei de date (tabele, relații, date inițiale). |
| `style.css` | Stilurile vizuale ale platformei. |

## 🛠️ Tehnologii Utilizate

* **Backend:** PHP (Core)
* **Frontend:** HTML5, CSS3, JavaScript (Vanilla)
* **Bază de date:** MySQL / MariaDB
* **Arhitectură:** API-driven development

## 🔧 Instalare și Configurare

1.  **Clonează repository-ul:**
    ```bash
    git clone [https://github.com/utilizator/nume-proiect.git](https://github.com/utilizator/nume-proiect.git)
    ```
2.  **Configurarea Bazei de Date:**
    * Importă fișierul `script07.sql` în serverul tău MySQL (ex: phpMyAdmin).
    * Editează `connect.php` cu datele tale de conectare (host, user, password, db_name).
3.  **Rulare:**
    * Mută fișierele într-un server local (XAMPP/WAMP/Laragon) în folderul `htdocs`.
    * Accesează `localhost/nume-proiect` în browser.

---

## 👥 Autor
* **Daria Cojo** - *Dezvoltare și Arhitectură* - [@dariacojo](https://github.com/dariacojo)

---
⭐ *Dacă acest proiect ți se pare util, nu uita să îi dai un Star!*
