<?php
session_start();
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="UTF-8">
  <title>Pagina Principală</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <h1 class="header-title">Asociații Studentesti</h1>
    <nav>
      <div class="top-buttons-container">
        <button class="dropbtn" onclick="showSection('dashboard')">Acasă</button>

        <?php if ($role === 'admin' || $role === 'voluntar'): ?>
          <div class="dropdown">
            <button class="dropbtn">Asociații</button>
            <div class="dropdown-content">
              <button onclick="showSection('etti')">ETTI UNSTPB</button>
              <button onclick="showSection('acs')">ACS UNSTPB</button>
              <button onclick="showSection('economie')">Economie OVIDIUS</button>
              <button onclick="showSection('umfcd')">UMFCD București</button>
              <button onclick="showSection('hrmp')">HRMP UTC</button>
              <button onclick="showSection('psihologie')">Psihologie UTBV</button>
              <button onclick="showSection('litere')">Litere și Arte ULBS</button>
              <button onclick="showSection('chimie')">Chimie UB</button>
            </div>
          </div>
          <button class="dropbtn" onclick="showSection('events')">Evenimente</button>
        <?php endif; ?>
      </div>

      <div class="logout-container" style="display: flex; flex-direction: column; align-items: flex-end;">
        <form method="POST" action="logout.php">
          <button class="logout-btn" type="submit">Deconectează-te</button>
        </form>
        <?php
        if (isset($_SESSION['role'])) {
          echo '<span style="margin-left: 10px; font-weight: 600; color:rgb(255, 255, 255);">Cont: ' . htmlspecialchars($_SESSION['role']) . '</span>';
        }
        ?>
      </div>
    </nav>
  </header>
  <main>
    <section id="dashboard" class="active">
      <div class="home-content">
        <!-- Volunteering Section -->
        <div class="home-card">
          <h2>Voluntariat Studentesc</h2>
          <div class="volunteering-content">
            <h3>You can do it too!</h3>
            <img src="images/voluntari.jpg" />
            <p class="quote">Do what makes you happy, but don't forget to help others!</p>
          </div>
        </div>
        <!-- Adaugati in sectiunea dorita (de exemplu in dashboard) -->
        <div class="home-card search-card">
          <h2>Cauta asociatii</h2>
          <div class="search-container">
            <div class="search-input-group">
              <input type="text" id="search-input" placeholder="Nume asociatie sau acronim" class="search-input">
              <button id="search-btn" class="search-button">
                <i class="search-icon">🔍</i> Cauta
              </button>
              <button id="reset-btn" class="search-button reset-button">
                🔄 Resetează
              </button>
            </div>
            <div class="filter-row">
              <select id="city-filter" class="filter-select">
                <option value="">Toate orasele</option>
              </select>
              
              <select id="faculty-filter" class="filter-select">
                <option value="">Toate facultatile</option>
              </select>
              
              <input type="number" id="year-filter" placeholder="An infiintare" class="filter-input">
            </div>
          </div>
          <div id="search-results" class="search-results-container"></div>
        </div>

        <!-- Sectiune pentru evenimente -->
        <div class="events-section">
            <h2>Evenimente</h2>
            
            <div class="event-filters">
                <select id="event-type-filter">
                    <option value="">Toate tipurile</option>
                    <option value="caritabil">Caritabil</option>
                    <option value="gaming">Gaming</option>
                    <option value="hackathon">Hackathon</option>
                    <option value="social">Social</option>
                    <option value="sportiv">Sportiv</option>
                    <option value="educational">Educational</option>
                </select>
                
                <input type="date" id="event-start-date" placeholder="De la data">
                <input type="date" id="event-end-date" placeholder="Pana la data"> 
                <input type="text" id="event-location-filter" placeholder="Locatie">
                
                <button id="events-filter-btn">Filtreaza</button>
            </div>
            
            <div id="events-container" class="events-grid"></div>
            
          </form>
        </div>

        <!-- University Associations -->
        <div class="home-card">
          <h2>Facultatile cu cele mai active ligi studentesti</h2>
          <div class="faculties-container">
            <div class="faculty-row">
              <button onclick="showSection('etti')" class="faculty-item">ETTI UNSTPB</button>
              <button onclick="showSection('umfcd')" class="faculty-item">UMFCD Bucuresti</button>
              <button onclick="showSection('litere')" class="faculty-item">Litere si Arte ULBS</button>
              <button onclick="showSection('acs')" class="faculty-item">ACS UNSTPB</button>
            </div>
            <div class="faculty-row">
              <button onclick="showSection('hrmp')" class="faculty-item">HRMP UTC</button>
              <button onclick="showSection('chimie')" class="faculty-item">Chimie UB</button>
              <button onclick="showSection('economie')" class="faculty-item">Economie OVIDIUS</button>
              <button onclick="showSection('psihologie')" class="faculty-item">Psihologie UTBV</button>
            </div>
          </div>
        </div>

        <!-- Romania Map Section -->
        <div class="home-card">
          <div class="map-container">
            <h2 class="map-title">Pozitia acestor facultati pe orase</h2>
            <div class="romania-map-wrapper">
              <img src="images/harta.png" />
              
              <!-- Constanta Marker -->
              <div class="location-marker" style="top: 82%; left: 83%;" 
                   onmouseenter="showMarkerMenu('constanta-menu')" 
                   onmouseleave="startHideMenuTimer()">
                <div class="marker-dot">1</div>
                <div class="marker-menu" id="constanta-menu" 
                     onmouseenter="clearHideMenuTimer()" 
                     onmouseleave="startHideMenuTimer()">
                  <a onclick="showSection('economie')">Economic OVIDIUS</a>
                </div>
              </div>
              
              <!-- Bucuresti Marker -->
              <div class="location-marker" style="top: 76%; left: 62%;"
                   onmouseenter="showMarkerMenu('bucuresti-menu')" 
                   onmouseleave="startHideMenuTimer()">
                <div class="marker-dot">4</div>
                <div class="marker-menu" id="bucuresti-menu" 
                     onmouseenter="clearHideMenuTimer()" 
                     onmouseleave="startHideMenuTimer()">
                  <a onclick="showSection('umfcd')">UMFCD Bucuresti</a>
                  <a onclick="showSection('acs')">ACS UNSTPB</a>
                  <a onclick="showSection('etti')">ETTI UNSTPB</a>
                  <a onclick="showSection('chimie')">Chimie UB</a>
                </div>
              </div>
              
              <!-- Brasov Marker -->
              <div class="location-marker" style="top: 51%; left: 52%;"
                   onmouseenter="showMarkerMenu('brasov-menu')" 
                   onmouseleave="startHideMenuTimer()">
                <div class="marker-dot">1</div>
                <div class="marker-menu" id="brasov-menu" 
                     onmouseenter="clearHideMenuTimer()" 
                     onmouseleave="startHideMenuTimer()">
                  <a onclick="showSection('psihologie')">Psihologie UTBV</a>
                </div>
              </div>
              
              <!-- Sibiu Marker -->
              <div class="location-marker" style="top: 48%; left: 43%;"
                   onmouseenter="showMarkerMenu('sibiu-menu')" 
                   onmouseleave="startHideMenuTimer()">
                <div class="marker-dot">1</div>
                <div class="marker-menu" id="sibiu-menu" 
                     onmouseenter="clearHideMenuTimer()" 
                     onmouseleave="startHideMenuTimer()">
                  <a onclick="showSection('litere')">Litere si Arte ULBS</a>
                </div>
              </div>
              
              <!-- Cluj-Napoca Marker -->
              <div class="location-marker" style="top: 27%; left: 38%;"
                   onmouseenter="showMarkerMenu('cluj-menu')" 
                   onmouseleave="startHideMenuTimer()">
                <div class="marker-dot">1</div>
                <div class="marker-menu" id="cluj-menu" 
                     onmouseenter="clearHideMenuTimer()" 
                     onmouseleave="startHideMenuTimer()">
                  <a onclick="showSection('hrmp')">HRMP UTC</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Association Sections -->
    <section id="etti">
      <div class="association-content">
        <div class="association-header">
        </div>
        <div class="association-acronym" style="color: #0056ff">Liga Studentilor Electronisti</div>
        <p>Liga Studentilor Electronici, cunoscuta ca si
           LSE, este in prezent cea mai mare liga
           studenteasca din Romania.
           LSE este special destinata studentilor de la
           Facultatea de Electronica, Telecomunicatii si
           Tehnologia Informatiei.
           LSE si-a inceput activitatea in anul 1991, cu ajutorul
           implicarii studentilor de la acea vreme.</p>
      </div>
      <div class="team-section">
      <h3>Echipa LSE</h3>
      <p class="team-description">Pentru o comunitate puternica, este nevoie de o echipa dedicata in spatele scenei. Iata cei care fac magia posibila:</p>
      
      <div class="team-grid">
        <div class="lse-team-member">
          <h4>Mihai Lupu</h4>
          <p class="position">Presedinte</p>
        </div>
        <div class="lse-team-member">
          <h4>Cosmin Ichim</h4>
          <p class="position">Vice-Presedinte</p>
        </div>
        <div class="lse-team-member">
          <h4>Ana Mladin</h4>
          <p class="position">Secretar General</p>
        </div>
      </div>
    </div>
    <!-- New DEPARTAMENTE Section -->
    <div class="departments-section">
      <h3 class="lse-section-title">DEPARTAMENTE</h3>
      <div class="departments-grid">
        <div class="lse-department-card">
          <h4>Logistica</h4>
          <p>Organizarea evenimentelor si gestionarea resurselor.</p>
        </div>
        <div class="lse-department-card">
          <h4>Kultural</h4>
          <p>Activitati artistice si promovarea traditiilor studentesti.</p>
        </div>
      </div>
    </div>
    </section>

    <section id="acs">
      <div class="association-content">
        <div class="association-header">
        </div>
        <div class="association-acronym" style="color: #ff8f00">Liga Studentilor din Facultatea de Automatica si Calculatoare</div>
        <p>Liga Studentilor din Facultatea de Automatica si Calculatoare, cunoscuta ca si
           LSAC este special destinata studentilor de la
           Facultatea de Automatica si Calculatoare.
           LSAC si-a inceput activitatea in anul 1990, cu ajutorul
           implicarii studentilor de la acea vreme.</p>
      </div>
      <div class="team-section">
      <h3>Echipa ASEC</h3>
      <p class="team-description">Pentru o comunitate puternica, este nevoie de o echipa dedicata in spatele scenei. Iata cei care fac magia posibila:</p>
      
      <div class="team-grid">
        <div class="acs-team-member">
          <h4>Delia Stoian</h4>
          <p class="position">Presedinte</p>
        </div>
        <div class="acs-team-member">
          <h4>Octavian Popescu</h4>
          <p class="position">Vice-Presedinte</p>
        </div>
        <div class="acs-team-member">
          <h4>Camelia Tanase</h4>
          <p class="position">Secretar General</p>
        </div>
      </div>
    </div>
    <!-- New DEPARTAMENTE Section -->
    <div class="departments-section">
      <h3 class="acs-section-title">DEPARTAMENTE</h3>
      <div class="departments-grid">
        <div class="acs-department-card">
          <h4>Logistica</h4>
          <p>Organizarea evenimentelor si gestionarea resurselor.</p>
        </div>
        <div class="acs-department-card">
          <h4>PR</h4>
          <p>Gestionarea imaginii publice a asociației și menținerea unei comunicări eficiente cu partenerii, presa și comunitatea.</p>
        </div>
      </div>
    </div>
    </section>

    <section id="economie">
      <div class="association-content">
        <div class="association-header">
        </div>
        <div class="association-acronym" style="color: #40E0D0">Asociatia Studentilor Economisti din Constanta </div>
        <p>Asociatia Studentilor Economisti din Constanta, cunoscuta ca si
           ASEC este special destinata studentilor de la
           stiinte Economice.
           ASEC si-a inceput activitatea in anul 2010, cu ajutorul
           implicarii studentilor de la acea vreme.</p>
      </div>
      <div class="team-section">
      <h3>Echipa ASEC</h3>
      <p class="team-description">Pentru o comunitate puternica, este nevoie de o echipa dedicata in spatele scenei. Iata cei care fac magia posibila:</p>
      <div class="team-grid">
        <div class="asec-team-member">
          <h4>Mihnea Stoian</h4>
          <p class="position">Presedinte</p>
        </div>
        <div class="asec-team-member">
          <h4>Radu Bondei</h4>
          <p class="position">Vice-Presedinte</p>
        </div>
        <div class="asec-team-member">
          <h4>Cristian Costoiu</h4>
          <p class="position">Secretar General</p>
        </div>
      </div>
    </div>
    <!-- New DEPARTAMENTE Section -->
    <div class="departments-section">
      <h3 class="asec-section-title">DEPARTAMENTE</h3>
      <div class="departments-grid">
        <div class="asec-department-card">
          <h4>Proiecte</h4>
          <p>Responsabil cu inițierea, planificarea și implementarea evenimentelor și activităților organizate de asociație.</p>
        </div>
        <div class="asec-department-card">
          <h4>Business</h4>
          <p>Se ocupă cu dezvoltarea parteneriatelor, atragerea de sponsori și gestionarea resurselor financiare ale asociației.</p>
        </div>
      </div>
    </div>
    </section>

    <section id="umfcd">
      <div class="association-content">
        <div class="association-header">
        </div>
        <div class="association-acronym" style="color: #0a5c0a">Societatea Studentilor in Medicina din Bucuresti</div>
        <p>Societatea Studentilor in Medicina din Bucuresti, cunoscuta ca si
           SSMB este special destinata studentilor de la
           Medicina Carol Davila.
           SSMB si-a inceput activitatea in anul 1875, cu ajutorul
           implicarii studentilor de la acea vreme.</p>
      </div>
      <div class="team-section">
      <h3>Echipa SSMB</h3>
      <p class="team-description">Pentru o comunitate puternica, este nevoie de o echipa dedicata in spatele scenei. Iata cei care fac magia posibila:</p>
      
      <div class="team-grid">
        <div class="ssmb-team-member">
          <h4>Aida Stancu</h4>
          <p class="position">Presedinte</p>
        </div>
        <div class="ssmb-team-member">
          <h4>Cristina Stancu</h4>
          <p class="position">Vice-Presedinte</p>
        </div>
        <div class="ssmb-team-member">
          <h4>Tudor Butan</h4>
          <p class="position">Secretar General</p>
        </div>
      </div>
    </div>
    <!-- New DEPARTAMENTE Section -->
    <div class="departments-section">
      <h3 class="ssmb-section-title">DEPARTAMENTE</h3>
      <div class="departments-grid">
        <div class="ssmb-department-card">
          <h4>Sanatate publica</h4>
          <p>Promovează educația pentru sănătate și organizează activități menite să îmbunătățească starea de bine a comunității studențești.</p>
        </div>
        <div class="ssmb-department-card">
          <h4>Schimburi profesionale</h4>
          <p>Facilitează oportunități de practică și experiență internațională pentru studenți prin parteneriate și programe de mobilitate.</p>
        </div>
      </div>
    </div>
    </section>

    <section id="hrmp">
      <div class="association-content">
        <div class="association-header">
        </div>
        <div class="association-acronym" style="color: #606060">Asociatia Studentilor din Facultatea de Mecanica</div>
        <p>Asociatia Studentilor din Facultatea de Mecanica, cunoscuta ca si
           ASFM este special destinata studentilor de la
           Resurse Umane si Psihologie.
           ASFM si-a inceput activitatea in anul 2003, cu ajutorul
           implicarii studentilor de la acea vreme.</p>
      </div>
      <div class="team-section">
      <h3>Echipa ASFM</h3>
      <p class="team-description">Pentru o comunitate puternica, este nevoie de o echipa dedicata in spatele scenei. Iata cei care fac magia posibila:</p>
      
      <div class="team-grid">
        <div class="asfm-team-member">
          <h4>Ionut Gaspar</h4>
          <p class="position">Presedinte</p>
        </div>
        <div class="asfm-team-member">
          <h4>Mariana Castravete</h4>
          <p class="position">Vice-Presedinte</p>
        </div>
        <div class="asfm-team-member">
          <h4>Elisa Taburet</h4>
          <p class="position">Secretar General</p>
        </div>
      </div>
    </div>
    <!-- New DEPARTAMENTE Section -->
    <div class="departments-section">
      <h3 class="asfm-section-title">DEPARTAMENTE</h3>
      <div class="departments-grid">
        <div class="asfm-department-card">
          <h4>Financiar</h4>
          <p>Gestionează bugetul asociației, monitorizează cheltuielile și asigură transparența financiară în toate activitățile desfășurate.</p>
        </div>
        <div class="asfm-department-card">
          <h4>Inovatie</h4>
          <p>Dezvoltă idei și soluții creative pentru a îmbunătăți constant activitățile și impactul asociației.</p>
        </div>
      </div>
    </div>
    </section>

    <section id="psihologie">
      <div class="association-content">
        <div class="association-header">
        </div>
        <div class="association-acronym" style="color: #c2c203">Asociatia Studentilor Psihologi din Romania</div>
        <p>Asociatia Studentilor Psihologi din Romania, cunoscuta ca si
           ASPR este special destinata studentilor de la
           Psihologie si stiintele Educatiei.
           ASPR si-a inceput activitatea in anul 2007, cu ajutorul
           implicarii studentilor de la acea vreme.</p>
      </div>
      <div class="team-section">
      <h3>Echipa ASPR</h3>
      <p class="team-description">Pentru o comunitate puternica, este nevoie de o echipa dedicata in spatele scenei. Iata cei care fac magia posibila:</p>
      
      <div class="team-grid">
        <div class="aspr-team-member">
          <h4>Florin Dobre</h4>
          <p class="position">Presedinte</p>
        </div>
        <div class="aspr-team-member">
          <h4>Larisa Banu</h4>
          <p class="position">Vice-Presedinte</p>
        </div>
        <div class="aspr-team-member">
          <h4>Dan Marinescu</h4>
          <p class="position">Secretar General</p>
        </div>
      </div>
    </div>
    <!-- New DEPARTAMENTE Section -->
    <div class="departments-section">
      <h3 class="aspr-section-title">DEPARTAMENTE</h3>
      <div class="departments-grid">
        <div class="aspr-department-card">
          <h4>Design</h4>
          <p>Se ocupă cu realizarea materialelor vizuale și grafice care reprezintă identitatea vizuală a asociației.</p>
        </div>
        <div class="aspr-department-card">
          <h4>Educatie</h4>
          <p>Se ocupă cu organizarea de workshopuri, cursuri și activități menite să sprijine dezvoltarea academică și profesională a studenților.</p>
        </div>
      </div>
    </div>
    </section>

    <section id="litere">
      <div class="association-content">
        <div class="association-header">
        </div>
        <div class="association-acronym" style="color: #d473d4">Liga Studentilor din Sibiu</div>
        <p>Liga Studentilor din Sibiu, cunoscuta ca si
           LSS este special destinata studentilor de la
           Litere si Arte.
           LSS si-a inceput activitatea in anul 2000, cu ajutorul
           implicarii studentilor de la acea vreme.</p>
      </div>
      <div class="team-section">
      <h3>Echipa LSS</h3>
      <p class="team-description">Pentru o comunitate puternica, este nevoie de o echipa dedicata in spatele scenei. Iata cei care fac magia posibila:</p>
      
      <div class="team-grid">
        <div class="lss-team-member">
          <h4>Gabriela Ion</h4>
          <p class="position">Presedinte</p>
        </div>
        <div class="lss-team-member">
          <h4>Irina Sapunaru</h4>
          <p class="position">Vice-Presedinte</p>
        </div>
        <div class="lss-team-member">
          <h4>Raluca Minerva</h4>
          <p class="position">Secretar General</p>
        </div>
      </div>
    </div>
    <!-- New DEPARTAMENTE Section -->
    <div class="departments-section">
      <h3 class="lss-section-title">DEPARTAMENTE</h3>
      <div class="departments-grid">
        <div class="lss-department-card">
          <h4>Pictura</h4>
          <p>Promovează creativitatea și expresia artistică prin organizarea de ateliere și expoziții de artă.</p>
        </div>
        <div class="lss-department-card">
          <h4>Juridic</h4>
          <p>Asigură consultanță legală și gestionează aspectele legale ale activităților asociației.</p>
        </div>
      </div>
    </div>
    </section>

    <section id="chimie">
      <div class="association-content">
        <div class="association-header">
        </div>
        <div class="association-acronym" style="color: #e21313">Asociatia Studentilor Chimisti</div>
        <p>Asociatia Studentilor Chimisti, cunoscuta ca si
           ASC este special destinata studentilor de la
           Chimie.
           ASC si-a inceput activitatea in anul 2005, cu ajutorul
           implicarii studentilor de la acea vreme.</p>
      </div>
      <div class="team-section">
      <h3>Echipa ASC</h3>
      <p class="team-description">Pentru o comunitate puternica, este nevoie de o echipa dedicata in spatele scenei. Iata cei care fac magia posibila:</p>
      
      <div class="team-grid">
        <div class="asc-team-member">
          <h4>Mihai Stoica</h4>
          <p class="position">Presedinte</p>
        </div>
        <div class="asc-team-member">
          <h4>Stefan Mihailescu</h4>
          <p class="position">Vice-Presedinte</p>
        </div>
        <div class="asc-team-member">
          <h4>Eusebia Dancila</h4>
          <p class="position">Secretar General</p>
        </div>
      </div>
    </div>
    <!-- New DEPARTAMENTE Section -->
    <div class="departments-section">
      <h3 class="asc-section-title">DEPARTAMENTE</h3>
      <div class="departments-grid">
        <div class="asc-department-card">
          <h4>HR</h4>
          <p>Gestionează recrutarea, dezvoltarea și bunăstarea membrilor asociației.</p>
        </div>
        <div class="asc-department-card">
          <h4>Experimental</h4>
          <p>Explorează și testează idei noi și inovații pentru a dezvolta proiecte creative și eficiente în cadrul asociației.</p>
        </div>
      </div>
    </div>
    </section>

    <section id="events" style="max-width: 1200px; margin: 0 auto; font-family: Arial, sans-serif; color: #0b3d91;">
      <h2 style="text-align: center; margin-bottom: 1rem; font-weight: 700; color: #084c8d;">Sugerează un Eveniment</h2>
      <form id="formular-eveniment" method="POST" action="" style="background: #e6f0fa; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(11, 61, 145, 0.2); margin-bottom: 2rem;">
        <label for="nume" style="display: block; margin-top: 15px; font-weight: 600;">Nume eveniment:</label>
        <input type="text" name="nume" id="nume" required
          style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #5a8dd0; border-radius: 4px;">

        <label for="dataEveniment" style="display: block; margin-top: 15px; font-weight: 600;">Data eveniment:</label>
        <input type="date" name="dataEveniment" id="dataEveniment" required
          style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #5a8dd0; border-radius: 4px;">

        <label for="locatie" style="display: block; margin-top: 15px; font-weight: 600;">Locație:</label>
        <input type="text" name="locatie" id="locatie" required
          style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #5a8dd0; border-radius: 4px;">

        <label for="tipEveniment" style="display: block; margin-top: 15px; font-weight: 600;">Tip eveniment:</label>
        <select name="tipEveniment" id="tipEveniment" required
          style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #5a8dd0; border-radius: 4px; background-color: white;">
          <option value="caritabil">Caritabil</option>
          <option value="gaming">Gaming</option>
          <option value="hackathon">Hackathon</option>
          <option value="social">Social</option>
          <option value="sportiv">Sportiv</option>
          <option value="educational">Educational</option>
        </select>

        <label for="sponsorPrincipal" style="display: block; margin-top: 15px; font-weight: 600;">Sponsor principal:</label>
        <input type="text" name="sponsorPrincipal" id="sponsorPrincipal"
          style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #5a8dd0; border-radius: 4px;">

        <label for="costuriRealizare" style="display: block; margin-top: 15px; font-weight: 600;">Costuri realizare:</label>
        <input type="number" name="costuriRealizare" id="costuriRealizare" step="0.01" min="0"
          style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #5a8dd0; border-radius: 4px;">
          <button type="submit"
            style="margin-top: 20px; width: 100%; background-color: #0b3d91; color: white; padding: 12px; font-weight: 700; border: none; border-radius: 6px; cursor: pointer; transition: background-color 0.3s ease;">
            Adaugă eveniment
          </button>
      </form>

      <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <h2 style="text-align: center; margin-bottom: 1rem; font-weight: 700; color: #084c8d;">Șterge un Eveniment</h2>
        <form id="formular-stergere-eveniment" style="background: #e6f0fa; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(11, 61, 145, 0.2); margin-bottom: 2rem;">
          <label for="event_id" style="display: block; margin-top: 15px; font-weight: 600;">ID eveniment de șters:</label>
          <input type="text" id="event_id" name="event_id" required 
            style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #5a8dd0; border-radius: 4px;">
          <button type="submit"
            style="margin-top: 20px; width: 100%; background-color: #0b3d91; color: white; padding: 12px; font-weight: 700; border: none; border-radius: 6px; cursor: pointer; transition: background-color 0.3s ease;">
            Șterge evenimentul
          </button>
        </form>

        <h2 style="text-align: center; margin-bottom: 1rem; font-weight: 700; color: #084c8d;">Actualizează un Eveniment</h2>
        <form method="POST" action="api/update_eveniment.php"
          style="background: #e6f0fa; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(11, 61, 145, 0.2); margin-bottom: 3rem;">
          <label for="id" style="display: block; margin-top: 15px; font-weight: 600;">ID Eveniment:</label>
          <input type="number" name="idEveniment" id="id" required
            style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #5a8dd0; border-radius: 4px;">

          <label for="update_nume" style="display: block; margin-top: 15px; font-weight: 600;">Nume eveniment:</label>
          <input type="text" name="nume" id="update_nume"
            style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #5a8dd0; border-radius: 4px;">

          <label for="update_dataEveniment" style="display: block; margin-top: 15px; font-weight: 600;">Data eveniment:</label>
          <input type="date" name="dataEveniment" id="update_dataEveniment"
            style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #5a8dd0; border-radius: 4px;">

          <label for="update_locatie" style="display: block; margin-top: 15px; font-weight: 600;">Locație:</label>
          <input type="text" name="locatie" id="update_locatie"
            style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #5a8dd0; border-radius: 4px;">

          <label for="update_tipEveniment" style="display: block; margin-top: 15px; font-weight: 600;">Tip eveniment:</label>
          <select name="tipEveniment" id="update_tipEveniment"
            style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #5a8dd0; border-radius: 4px; background-color: white;">
            <option value="">-- selectează tipul --</option>
            <option value="caritabil">Caritabil</option>
            <option value="gaming">Gaming</option>
            <option value="hackathon">Hackathon</option>
            <option value="social">Social</option>
            <option value="sportiv">Sportiv</option>
            <option value="educational">Educational</option>
          </select>

          <label for="update_sponsorPrincipal" style="display: block; margin-top: 15px; font-weight: 600;">Sponsor principal:</label>
          <input type="text" name="sponsorPrincipal" id="update_sponsorPrincipal"
            style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #5a8dd0; border-radius: 4px;">

          <label for="update_costuriRealizare" style="display: block; margin-top: 15px; font-weight: 600;">Costuri realizare:</label>
          <input type="number" name="costuriRealizare" id="update_costuriRealizare" step="0.01" min="0"
            style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #5a8dd0; border-radius: 4px;">

          <button type="submit"
            style="margin-top: 20px; width: 100%; background-color: #0b3d91; color: white; padding: 12px; font-weight: 700; border: none; border-radius: 6px; cursor: pointer; transition: background-color 0.3s ease;">
            Actualizează evenimentul
          </button>
        <?php endif; ?>
      </form>

      <h2 style="text-align: center; margin-bottom: 1rem; font-weight: 700; color: #084c8d;">Lista Evenimentelor</h2>
      <?php include 'api/afiseaza_evenimente.php'; ?>
    </section>
    
  </main>

  <footer>
    <p>&copy; 2025 Asociatiile Studentesti</p>
  </footer>

  <script src="script.js"></script>
  </body>
</html>